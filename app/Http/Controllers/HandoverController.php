<?php

namespace App\Http\Controllers;

use App\Models\Handover;
use App\Models\HandoverDetail;
use App\Models\Perlengkapan;
use App\Models\Rental;
use App\Models\RentalDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class HandoverController extends Controller
{
    // Status sewa yang boleh diserahkan (dibawa dari kode lama, cek lagi nilai aslinya)
    private const STATUS_BISA_DISERAHKAN = ['approved', 'paid', 'disetujui', 'lunas'];
    private const STATUS_SUDAH_DISERAHKAN = 'handed_over';

    public function index(Request $request)
    {
        $search = $request->input('search');

        $handovers = Handover::with(['admin', 'details.item'])
            ->when($search, function ($query, $search) {
                // rental_id bertipe angka, jadi diubah ke teks dulu agar ilike valid di PostgreSQL
                $query->whereRaw('CAST(rental_id AS TEXT) ILIKE ?', ["%{$search}%"]);
            })
            ->latest('handed_over_at')
            ->paginate(10)
            ->withQueryString();

        return view('handovers.index', compact('handovers', 'search'));
    }

    public function create(Request $request)
    {
        // Penyewaan yang layak diserahkan: sudah disetujui dan belum pernah diserahkan
        $availableRentals = Rental::with('user')
            ->whereIn('status', self::STATUS_BISA_DISERAHKAN)
            ->whereNotIn('id', Handover::select('rental_id'))
            ->orderByDesc('id')
            ->get();

        $selectedRental = null;
        $details = collect();
        $perlengkapans = collect();

        if ($request->filled('rental_id')) {
            $selectedRental = $availableRentals->firstWhere('id', (int) $request->query('rental_id'));

            if (! $selectedRental) {
                return redirect()->route('handovers.create')
                    ->with('error', 'Penyewaan tidak ditemukan, belum disetujui, atau sudah pernah diserahkan.');
            }

            // Alat otomatis diambil dari detail penyewaan yang dipilih
            $details = RentalDetail::where('rental_id', $selectedRental->id)->orderBy('id')->get();
            $perlengkapans = Perlengkapan::whereIn('id', $details->pluck('perlengkapan_id'))
                ->get()
                ->keyBy('id');
        }

        return view('handovers.create', compact(
            'availableRentals',
            'selectedRental',
            'details',
            'perlengkapans'
        ));
    }

    public function store(Request $request)
    {
        // Form tidak lagi mengirim daftar alat. Alat dan jumlah dibaca dari database.
        $validated = $request->validate([
            'rental_id'          => 'required|integer|exists:rentals,id|unique:handovers,rental_id',
            'handed_over_at'     => 'required|date',
            'identity_checked'   => 'nullable|boolean',
            'condition_notes'    => 'nullable|array',
            'condition_notes.*'  => 'nullable|string|max:500',
        ], [
            'rental_id.required' => 'Penyewaan wajib dipilih.',
            'rental_id.exists'   => 'Penyewaan tidak ditemukan.',
            'rental_id.unique'   => 'Penyewaan ini sudah pernah dilakukan serah terima.',
        ]);

        try {
            DB::transaction(function () use ($validated, $request) {
                // Kunci baris sewa agar dua admin tidak memproses sewa yang sama bersamaan
                $rental = Rental::whereKey($validated['rental_id'])->lockForUpdate()->firstOrFail();

                if (! in_array($rental->status, self::STATUS_BISA_DISERAHKAN, true)) {
                    throw new RuntimeException('Penyewaan ini belum disetujui atau statusnya tidak memungkinkan untuk diserahkan.');
                }

                if (Handover::where('rental_id', $rental->id)->exists()) {
                    throw new RuntimeException('Penyewaan ini sudah pernah dilakukan serah terima.');
                }

                $details = RentalDetail::where('rental_id', $rental->id)->orderBy('id')->get();

                if ($details->isEmpty()) {
                    throw new RuntimeException('Penyewaan ini tidak memiliki detail perlengkapan.');
                }

                // Total kebutuhan per alat (satu alat bisa muncul di beberapa baris detail)
                $kebutuhan = $details->groupBy('perlengkapan_id')
                    ->map(fn($rows) => $rows->sum('jumlah'));

                $alats = Perlengkapan::whereIn('id', $kebutuhan->keys())
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');

                // Cek semua stok dulu sebelum menulis apa pun
                foreach ($kebutuhan as $alatId => $butuh) {
                    $alat = $alats->get($alatId);

                    if (! $alat) {
                        throw new RuntimeException('Ada perlengkapan pada penyewaan ini yang sudah tidak ada di data master.');
                    }

                    if ($alat->stok_tersedia < $butuh) {
                        throw new RuntimeException(
                            "Stok tersedia untuk {$alat->nama} tidak mencukupi (sisa: {$alat->stok_tersedia}, dibutuhkan: {$butuh})."
                        );
                    }
                }

                $handover = Handover::create([
                    'rental_id'           => $rental->id,
                    'admin_id'            => Auth::id(),
                    'handed_over_at'      => $validated['handed_over_at'],
                    'identity_checked_at' => $request->boolean('identity_checked') ? now() : null,
                ]);

                foreach ($details as $detail) {
                    HandoverDetail::create([
                        'handover_id'      => $handover->id,
                        'rental_detail_id' => $detail->id,
                        'item_id'          => $detail->perlengkapan_id,
                        'quantity'         => $detail->jumlah,
                        'condition_note'   => $request->input("condition_notes.{$detail->id}"),
                    ]);
                }

                foreach ($kebutuhan as $alatId => $butuh) {
                    $alats->get($alatId)->decrement('stok_tersedia', $butuh);
                }

                $rental->status = self::STATUS_SUDAH_DISERAHKAN;
                $rental->save();
            });
        } catch (RuntimeException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        return redirect()->route('handovers.index')
            ->with('success', 'Transaksi serah terima alat berhasil dicatat dan stok telah diperbarui.');
    }

    public function show(Handover $handover)
    {
        $handover->load(['admin', 'details.item']);

        return view('handovers.show', compact('handover'));
    }
}
