<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Perlengkapan;
use App\Models\Rental;
use App\Models\Payment;
use App\Models\Handover;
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
        }

        return view('dashboard', $data);
    }
}
