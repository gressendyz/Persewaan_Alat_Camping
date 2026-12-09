<?php

namespace App\Http\Controllers;

// Mengimpor Model PaymentMethod
use App\Models\PaymentMethod;

// Mengimpor Request untuk menerima input dari form
use Illuminate\Http\Request;

// Mengimpor Validator untuk validasi data
use Illuminate\Validation\Rule;

class PaymentMethodController extends Controller
{
    // Menampilkan seluruh data metode pembayaran
    public function index()
    {
        // Mengambil data dan menyediakan fitur pencarian
        $paymentMethods = PaymentMethod::query()
            ->when(request('search'), function ($query, $search) {
                // Mencari metode berdasarkan nama atau deskripsi
                $query->where('name', 'ILIKE', "%{$search}%")
                    ->orWhere('description', 'ILIKE', "%{$search}%");
            })
            ->latest() // Mengurutkan data dari yang terbaru
            ->paginate(10) // Menampilkan maksimal 10 data per halaman
            ->withQueryString(); // Mempertahankan kata pencarian saat pindah halaman

        // Mengirim data ke halaman index
        return view('payment-methods.index', compact('paymentMethods'));
    }

    // Menampilkan halaman form tambah metode pembayaran
    public function create()
    {
        // Membuka halaman create
        return view('payment-methods.create');
    }

    // Menyimpan metode pembayaran baru ke database
    public function store(Request $request)
    {
        // Memeriksa apakah input sudah sesuai ketentuan
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:payment_methods,name',
            'description' => 'nullable|string',
            'is_active' => 'required|boolean',
        ], [
            'name.required' => 'Nama metode pembayaran wajib diisi.',
            'name.unique' => 'Metode pembayaran tersebut sudah tersedia.',
            'is_active.required' => 'Status metode pembayaran wajib dipilih.',
        ]);

        // Menyimpan data menggunakan Model PaymentMethod
        PaymentMethod::create($validated);

        // Kembali ke halaman daftar dengan pesan sukses
        return redirect()
            ->route('payment-methods.index')
            ->with('success', 'Metode pembayaran berhasil ditambahkan.');
    }

    // Menampilkan detail satu metode pembayaran
    public function show(string $id)
    {
        // Mencari data berdasarkan ID
        $paymentMethod = PaymentMethod::findOrFail($id);

        // Menampilkan halaman detail
        return view('payment-methods.show', compact('paymentMethod'));
    }

    // Menampilkan form edit metode pembayaran
    public function edit(string $id)
    {
        // Mengambil data metode pembayaran berdasarkan ID
        $paymentMethod = PaymentMethod::findOrFail($id);

        // Mengirim data ke halaman edit
        return view('payment-methods.edit', compact('paymentMethod'));
    }

    // Memperbarui data metode pembayaran
    public function update(Request $request, string $id)
    {
        // Mencari data yang akan diperbarui
        $paymentMethod = PaymentMethod::findOrFail($id);

        // Memvalidasi input, nama boleh tetap sama dengan data miliknya
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('payment_methods', 'name')->ignore($paymentMethod->id),
            ],
            'description' => 'nullable|string',
            'is_active' => 'required|boolean',
        ], [
            'name.required' => 'Nama metode pembayaran wajib diisi.',
            'name.unique' => 'Nama metode pembayaran sudah digunakan.',
            'is_active.required' => 'Status metode pembayaran wajib dipilih.',
        ]);

        // Menyimpan perubahan ke database
        $paymentMethod->update($validated);

        // Kembali ke halaman daftar dengan pesan sukses
        return redirect()
            ->route('payment-methods.index')
            ->with('success', 'Metode pembayaran berhasil diperbarui.');
    }

    // Menghapus metode pembayaran
    public function destroy(string $id)
    {
        // Mencari data berdasarkan ID
        $paymentMethod = PaymentMethod::findOrFail($id);

        // Menghapus data dari database
        $paymentMethod->delete();

        // Kembali ke halaman daftar
        return redirect()
            ->route('payment-methods.index')
            ->with('success', 'Metode pembayaran berhasil dihapus.');
    }
}
