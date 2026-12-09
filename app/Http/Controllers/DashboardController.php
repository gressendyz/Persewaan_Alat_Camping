<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Perlengkapan;
use App\Models\Rental;
use App\Models\Payment;
use App\Models\Handover;
use App\Models\RentalReturn;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $data = [];

        if ($user && $user->role?->name === 'admin') {
            $data = [
                'totalKategori' => Category::count(),
                'totalPerlengkapan' => Perlengkapan::count(),
                'totalPengajuan' => Rental::count(),
                'pembayaranMenunggu' => Payment::whereIn('status', [
                    'menunggu_pembayaran',
                    'menunggu_verifikasi',
                ])->count(),
                'totalSerahTerima' => Handover::count(),
            ];
        } elseif ($user && $user->role?->name === 'petugas') {
            $kondisi = (new RentalReturn())->details()->getRelated()
                ->newQuery()
                ->selectRaw('
                    COALESCE(SUM(qty_good), 0) AS total_baik,
                    COALESCE(SUM(qty_damaged), 0) AS total_rusak,
                    COALESCE(SUM(qty_lost), 0) AS total_hilang
                ')
                ->first();

            $data = [
                'totalBelumKembali' => Rental::query()
                    ->where('status', 'handed_over')
                    ->withSum('details as jumlah_unit', 'jumlah')
                    ->get()
                    ->sum('jumlah_unit'),
                'totalKembaliBaik' => (int) $kondisi->total_baik,
                'totalKembaliRusak' => (int) $kondisi->total_rusak,
                'totalHilang' => (int) $kondisi->total_hilang,
            ];
        }

        return view('dashboard', $data);
    }
}
