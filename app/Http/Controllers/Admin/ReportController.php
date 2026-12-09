<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ReportController extends Controller
{
    // Laporan: alat yang paling sering disewa
    public function topEquipment(Request $request): View
    {
        $filter = $request->validate([
            'dari' => ['nullable', 'date_format:Y-m-d'],
            'sampai' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:dari'],
        ]);

        $dari = $filter['dari'] ?? null;
        $sampai = $filter['sampai'] ?? null;

        $laporan = DB::table('rental_details')
            ->join('rentals', 'rentals.id', '=', 'rental_details.rental_id')
            ->join('perlengkapans', 'perlengkapans.id', '=', 'rental_details.perlengkapan_id')
            ->join('categories', 'categories.id', '=', 'perlengkapans.kategori_id')
            // Hanya sewa yang benar-benar berjalan atau sudah selesai
            ->whereIn('rentals.status', ['handed_over', 'selesai'])
            ->when($dari, fn($query) => $query->where('rentals.tanggal_mulai', '>=', $dari))
            ->when($sampai, fn($query) => $query->where('rentals.tanggal_mulai', '<=', $sampai))
            ->groupBy(
                'perlengkapans.id',
                'perlengkapans.kode',
                'perlengkapans.nama',
                'categories.name'
            )
            ->select(
                'perlengkapans.kode',
                'perlengkapans.nama',
                'categories.name as kategori',
                DB::raw('COUNT(DISTINCT rentals.id) as kali_disewa'),
                DB::raw('SUM(rental_details.jumlah) as total_unit')
            )
            ->orderByDesc('total_unit')
            ->orderBy('perlengkapans.nama')
            ->get();

        return view('admin.reports.top-equipment', compact('laporan', 'dari', 'sampai'));
    }
}
