<?php

namespace App\Http\Controllers;

use App\Models\Rental;
use App\Models\RentalReturn;
use App\Services\RentalReturnService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RentalReturnController extends Controller
{
    // Daftar pengembalian
    public function index(): View
    {
        $returns = RentalReturn::query()
            ->with(['rental.user', 'admin'])
            ->latest('returned_at')
            ->latest('id')
            ->paginate(10);

        return view('rental-returns.index', compact('returns'));
    }

    // Form pengembalian: admin memilih sewa dulu, lalu daftar alatnya muncul
    public function create(Request $request): View
    {
        $activeRentals = Rental::query()
            ->with('user')
            ->where('status', 'handed_over')
            ->orderBy('id')
            ->get();

        $selected = null;

        if ($request->filled('rental_id')) {
            $selected = Rental::query()
                ->with(['user', 'details.perlengkapan'])
                ->where('status', 'handed_over')
                ->find($request->integer('rental_id'));
        }

        return view('rental-returns.create', compact('activeRentals', 'selected'));
    }

    // Simpan pengembalian
    public function store(Request $request, RentalReturnService $service): RedirectResponse
    {
        $validated = $request->validate([
            'rental_id' => ['required', 'integer', 'exists:rentals,id'],
            'returned_at' => ['required', 'date_format:Y-m-d'],
            'items' => ['required', 'array'],
            'items.*.baik' => ['required', 'integer', 'min:0'],
            'items.*.rusak' => ['required', 'integer', 'min:0'],
            'items.*.hilang' => ['required', 'integer', 'min:0'],
            'items.*.note' => ['nullable', 'string', 'max:255'],
            'damage_fee' => ['nullable', 'numeric', 'min:0', 'max:999999999999'],
            'note' => ['nullable', 'string', 'max:1000'],
        ], [
            'returned_at.required' => 'Tanggal dikembalikan wajib diisi.',
            'returned_at.date_format' => 'Format tanggal tidak valid.',
            'items.required' => 'Data alat wajib diisi.',
            'items.*.baik.required' => 'Jumlah baik wajib diisi.',
            'items.*.rusak.required' => 'Jumlah rusak wajib diisi.',
            'items.*.hilang.required' => 'Jumlah hilang wajib diisi.',
            'damage_fee.numeric' => 'Denda rusak/hilang harus berupa angka.',
        ]);

        // Kalau aturan bisnis dilanggar, service melempar ValidationException
        // dan Laravel otomatis mengembalikan admin ke form dengan pesan kesalahan.
        $pengembalian = $service->process(
            (int) $validated['rental_id'],
            $request->user()->id,
            $validated['returned_at'],
            $validated['items'],
            (float) ($validated['damage_fee'] ?? 0),
            $validated['note'] ?? null
        );

        return redirect()
            ->route('rental-returns.show', $pengembalian)
            ->with('status', 'Pengembalian berhasil dicatat dan stok diperbarui.');
    }

    // Detail satu pengembalian
    public function show(RentalReturn $rentalReturn): View
    {
        $rentalReturn->load(['rental.user', 'admin', 'details.perlengkapan']);

        return view('rental-returns.show', compact('rentalReturn'));
    }
}
