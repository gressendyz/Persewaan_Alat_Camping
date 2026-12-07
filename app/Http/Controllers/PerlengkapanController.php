<?php

namespace App\Http\Controllers;

use App\Models\Perlengkapan;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Database\QueryException;

class PerlengkapanController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $perlengkapans = Perlengkapan::with('category')
            ->when($search, function ($query, $search) {
                $query->where('nama', 'ilike', "%{$search}%")
                    ->orWhere('kode', 'ilike', "%{$search}%");
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('perlengkapan.index', compact('perlengkapans', 'search'));
    }

    public function create()
    {
        $categories = Category::where('is_active', true)->get();
        return view('perlengkapan.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kategori_id'   => 'required|exists:kategori_alats,id',
            'kode'          => 'required|string|max:30|unique:perlengkapans,kode',
            'nama'          => 'required|string|max:150',
            'deskripsi'     => 'nullable|string',
            'stok_total'    => 'required|integer|min:0',
            'tarif_harian'  => 'required|numeric|min:0',
        ], [
            'kategori_id.required' => 'Kategori alat wajib dipilih.',
            'kode.unique'          => 'Kode alat sudah terdaftar, gunakan kode lain.',
            'stok_total.min'       => 'Stok tidak boleh kurang dari 0.',
            'tarif_harian.min'     => 'Tarif harian tidak boleh negatif.',
        ]);

        // Saat baru dibuat, stok tersedia sama dengan stok total
        $validated['stok_tersedia'] = $validated['stok_total'];
        $validated['is_active'] = $request->has('is_active');

        Perlengkapan::create($validated);

        return redirect()->route('perlengkapan.index')
            ->with('success', 'Data perlengkapan berhasil ditambahkan.');
    }

    public function edit(Perlengkapan $perlengkapan)
    {
        $categories = Category::where('is_active', true)->get();
        return view('perlengkapan.edit', compact('perlengkapan', 'categories'));
    }

    public function update(Request $request, Perlengkapan $perlengkapan)
    {
        $validated = $request->validate([
            'kategori_id'   => 'required|exists:kategori_alats,id',
            'kode'          => 'required|string|max:30|unique:perlengkapans,kode,' . $perlengkapan->id,
            'nama'          => 'required|string|max:150',
            'deskripsi'     => 'nullable|string',
            'stok_total'    => 'required|integer|min:0',
            'stok_tersedia' => 'required|integer|min:0|lte:stok_total',
            'tarif_harian'  => 'required|numeric|min:0',
        ], [
            'stok_tersedia.lte' => 'Stok tersedia tidak boleh melebihi stok total.',
        ]);

        $validated['is_active'] = $request->has('is_active');

        $perlengkapan->update($validated);

        return redirect()->route('perlengkapan.index')
            ->with('success', 'Data perlengkapan berhasil diperbarui.');
    }

    public function destroy(Perlengkapan $perlengkapan)
    {
        try {
            $perlengkapan->delete();
            return redirect()->route('perlengkapan.index')
                ->with('success', 'Data perlengkapan berhasil dihapus.');
        } catch (QueryException $e) {
            return redirect()->route('perlengkapan.index')
                ->with('error', 'Perlengkapan tidak dapat dihapus karena sudah digunakan dalam transaksi penyewaan.');
        }
    }
}
