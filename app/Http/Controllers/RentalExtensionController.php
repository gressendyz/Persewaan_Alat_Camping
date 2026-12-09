<?php

namespace App\Http\Controllers;

use App\Models\PaymentMethod;
use App\Models\Rental;
use App\Models\RentalExtension;
use App\Services\RentalExtensionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RentalExtensionController extends Controller
{
    // Riwayat perpanjangan milik penyewa yang sedang login
    public function index(Request $request): View
    {
        $extensions = RentalExtension::query()
            ->with(['rental', 'paymentMethod'])
            ->where('user_id', $request->user()->id)
            ->latest('id')
            ->paginate(10);

        return view('rental-extensions.index', compact('extensions'));
    }

    // Form pengajuan: penyewa memilih sewanya yang sedang berjalan
    public function create(Request $request): View
    {
        $rentals = Rental::query()
            ->where('user_id', $request->user()->id)
            ->where('status', 'handed_over')
            ->orderBy('id')
            ->get();

        $selected = $request->filled('rental_id')
            ? $rentals->firstWhere('id', $request->integer('rental_id'))
            : null;

        $selected?->load('details.perlengkapan');

        $paymentMethods = PaymentMethod::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('rental-extensions.create', compact('rentals', 'selected', 'paymentMethods'));
    }

    // Simpan pengajuan
    public function store(Request $request, RentalExtensionService $service): RedirectResponse
    {
        $validated = $request->validate([
            'rental_id' => ['required', 'integer', 'exists:rentals,id'],
            'new_end_date' => ['required', 'date_format:Y-m-d'],
            'payment_method_id' => ['required', 'integer', 'exists:payment_methods,id'],
        ], [
            'new_end_date.required' => 'Tanggal kembali baru wajib diisi.',
            'new_end_date.date_format' => 'Format tanggal tidak valid.',
            'payment_method_id.required' => 'Metode pembayaran wajib dipilih.',
        ]);

        // Aturan bisnis diperiksa di service; pelanggaran menjadi pesan kesalahan di form
        $service->request(
            (int) $validated['rental_id'],
            $request->user()->id,
            $validated['new_end_date'],
            (int) $validated['payment_method_id']
        );

        return redirect()
            ->route('rental-extensions.index')
            ->with('status', 'Pengajuan perpanjangan berhasil dikirim dan menunggu persetujuan.');
    }
}
