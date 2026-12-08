<?php

namespace App\Http\Controllers;

use App\Models\Perlengkapan;
use App\Models\Rental;
use App\Models\RentalReturn;
use App\Services\HitungDenda;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RentalReturnController extends Controller
{
    public function index(): View
    {
        $returns = RentalReturn::query()
            ->with(['rental.user', 'admin'])
            ->latest('tanggal_kembali')
            ->paginate(10);

        return view('returns.index', compact('returns'));
    }

    public function create(Request $request): View
    {
        $activeRentals = Rental::query()
            ->with(['user', 'details.perlengkapan'])
            ->where('status', 'handed_over')
            ->whereDoesntHave('rentalReturn')
            ->orderByDesc('id')
            ->get();

        $selectedRental = null;
        if ($request->filled('rental_id')) {
            $selectedRental = $activeRentals->firstWhere('id', (int) $request->input('rental_id'));
        }

        return view('returns.create', compact('activeRentals', 'selectedRental'));
    }

    public function store(Request $request, HitungDenda $hitungDenda): RedirectResponse
    {
        $validated = $request->validate([
            'rental_id' => [
                'required',
                'integer',
                'exists:rentals,id',
                Rule::unique('rental_returns', 'rental_id'),
            ],
            'tanggal_kembali' => ['required', 'date'],
            'kondisi_barang' => [
                'required',
                'string',
                Rule::in(['baik', 'rusak_ringan', 'rusak_berat', 'hilang']),
            ],
            'denda_tambahan' => ['nullable', 'numeric', 'min:0', 'max:999999999'],
            'catatan' => ['nullable', 'string', 'max:1000'],
        ], [
            'rental_id.unique' => 'Transaksi penyewaan ini sudah pernah diproses pengembaliannya.',
        ]);

        DB::transaction(function () use ($validated, $hitungDenda) {
            $rental = Rental::query()
                ->with('details')
                ->lockForUpdate()
                ->findOrFail($validated['rental_id']);

            if ($rental->status !== 'handed_over') {
                throw ValidationException::withMessages([
                    'rental_id' => 'Pengembalian hanya bisa diproses untuk penyewaan yang sudah diserahkan.',
                ]);
            }

            $batasKembali = $rental->tanggal_kembali_rencana->toDateString();
            $tanggalKembali = Carbon::parse($validated['tanggal_kembali'])->toDateString();
            $hariTelat = $hitungDenda->hariTerlambat($batasKembali, $tanggalKembali);

            $totalDendaTelat = 0;
            foreach ($rental->details as $detail) {
                $tarifHarianInt = (int) round((float) $detail->tarif_harian);
                $totalDendaTelat += $hitungDenda->dendaTerlambat(
                    $hariTelat,
                    $tarifHarianInt,
                    (int) $detail->jumlah
                );

                $alat = Perlengkapan::query()
                    ->lockForUpdate()
                    ->findOrFail($detail->perlengkapan_id);

                // Kembalikan stok_tersedia jika barang tidak hilang
                if ($validated['kondisi_barang'] !== 'hilang') {
                    $alat->increment('stok_tersedia', (int) $detail->jumlah);
                }
            }

            $dendaTambahan = (float) ($validated['denda_tambahan'] ?? 0);
            $totalDenda = round($totalDendaTelat + $dendaTambahan, 2);

            RentalReturn::create([
                'rental_id' => $rental->id,
                'admin_id' => Auth::id(),
                'tanggal_kembali' => $tanggalKembali,
                'kondisi_barang' => $validated['kondisi_barang'],
                'denda' => $totalDenda,
                'catatan' => $validated['catatan'] ?? null,
            ]);

            $rental->update([
                'status' => 'dikembalikan',
            ]);
        });

        return redirect()
            ->route('admin.returns.index')
            ->with('status', 'Pengembalian alat berhasil dicatat, stok diperbarui, dan status sewa diubah menjadi dikembalikan.');
    }

    public function show(RentalReturn $rentalReturn): View
    {
        $rentalReturn->load(['rental.user', 'rental.details.perlengkapan', 'admin']);

        return view('returns.show', compact('rentalReturn'));
    }
}
