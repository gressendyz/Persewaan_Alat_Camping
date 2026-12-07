<?php

namespace App\Http\Controllers;

use App\Models\Handover;
use App\Models\HandoverDetail;
use App\Models\Perlengkapan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class HandoverController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $handovers = Handover::with(['admin', 'details.item'])
            ->when($search, function ($query, $search) {
                $query->where('rental_id', 'ilike', "%{$search}%");
            })
            ->latest('handed_over_at')
            ->paginate(10)
            ->withQueryString();

        return view('handovers.index', compact('handovers', 'search'));
    }

    public function create(Request $request)
    {
        $perlengkapans = Perlengkapan::where('is_active', true)
            ->where('stok_tersedia', '>', 0)
            ->orderBy('nama')
            ->get();

        // Jika tabel rentals (T1) sudah ada di database, ambil penyewaan yang belum diserahkan
        $availableRentals = collect();
        if (Schema::hasTable('rentals')) {
            $handedOverRentalIds = Handover::pluck('rental_id');
            $availableRentals = DB::table('rentals')
                ->whereNotIn('id', $handedOverRentalIds)
                ->whereIn('status', ['approved', 'paid', 'disetujui', 'lunas'])
                ->get();
        }

        return view('handovers.create', compact('perlengkapans', 'availableRentals'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'rental_id'                 => 'required|integer|min:1|unique:handovers,rental_id',
            'handed_over_at'            => 'required|date',
            'identity_checked'          => 'nullable|boolean',
            'items'                     => 'required|array|min:1',
            'items.*.rental_detail_id'  => 'required|integer|min:1|distinct|unique:handover_details,rental_detail_id',
            'items.*.item_id'           => 'required|exists:perlengkapans,id',
            'items.*.quantity'          => 'required|integer|min:1',
            'items.*.condition_note'    => 'nullable|string|max:500',
        ], [
            'rental_id.unique'                  => 'Penyewaan ini sudah pernah dilakukan serah terima.',
            'items.required'                    => 'Minimal harus ada 1 alat yang diserahkan.',
            'items.*.rental_detail_id.unique'   => 'Detail penyewaan ini sudah pernah diserahkan.',
            'items.*.item_id.required'          => 'Alat wajib dipilih.',
            'items.*.quantity.min'              => 'Jumlah alat minimal 1.',
        ]);

        try {
            DB::transaction(function () use ($validated, $request) {
                // Validasi stok tersedia untuk tiap alat sebelum transaksi disimpan
                foreach ($validated['items'] as $row) {
                    $alat = Perlengkapan::lockForUpdate()->findOrFail($row['item_id']);
                    if ($alat->stok_tersedia < $row['quantity']) {
                        throw new \Exception("Stok tersedia untuk {$alat->nama} tidak mencukupi (sisa: {$alat->stok_tersedia}).");
                    }
                }

                // 1. Simpan header transaksi serah terima (handovers)
                $handover = Handover::create([
                    'rental_id'           => $validated['rental_id'],
                    'admin_id'            => Auth::id(),
                    'handed_over_at'      => $validated['handed_over_at'],
                    'identity_checked_at' => $request->boolean('identity_checked') ? now() : null,
                ]);

                // 2. Simpan detail alat & kurangi stok_tersedia di perlengkapans
                foreach ($validated['items'] as $row) {
                    HandoverDetail::create([
                        'handover_id'      => $handover->id,
                        'rental_detail_id' => $row['rental_detail_id'],
                        'item_id'          => $row['item_id'],
                        'quantity'         => $row['quantity'],
                        'condition_note'   => $row['condition_note'] ?? null,
                    ]);

                    Perlengkapan::where('id', $row['item_id'])
                        ->decrement('stok_tersedia', $row['quantity']);
                }

                // 3. Jika tabel rentals (T1) sudah ada, update status penyewaan menjadi sedang dipinjam/diserahkan
                if (Schema::hasTable('rentals')) {
                    DB::table('rentals')
                        ->where('id', $validated['rental_id'])
                        ->update(['status' => 'handed_over', 'updated_at' => now()]);
                }
            });

            return redirect()->route('handovers.index')
                ->with('success', 'Transaksi serah terima alat berhasil dicatat dan stok telah diperbarui.');
        } catch (\Exception $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function show(Handover $handover)
    {
        $handover->load(['admin', 'details.item']);
        return view('handovers.show', compact('handover'));
    }
}
