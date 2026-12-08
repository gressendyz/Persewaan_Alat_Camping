<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Rental;
use App\Models\Perlengkapan;
use App\Services\RentalAvailability;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Carbon\CarbonImmutable;

class RentalReviewController extends Controller
{
    public function index(): View
    {
        $rentals = Rental::query()
            ->with(['user', 'details.perlengkapan'])
            ->where('status', 'menunggu')
            ->orderBy('id')
            ->paginate(10);

        return view('admin.rentals.index', compact('rentals'));
    }

    public function updateDecision(Request $request, Rental $rental): RedirectResponse
    {
        $validated = $request->validate([
            'keputusan' => ['required', 'string', 'in:disetujui,ditolak'],
        ]);

        $keputusan = $validated['keputusan'];

        DB::transaction(function () use ($rental, $keputusan) {
            $pengajuan = Rental::query()
                ->whereKey($rental->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($pengajuan->status !== 'menunggu') {
                throw ValidationException::withMessages([
                    'keputusan' => 'Pengajuan ini sudah ditinjau.',
                ]);
            }

            if ($keputusan === 'disetujui') {
                $this->pastikanPerlengkapanTersedia($pengajuan);
            }

            $pengajuan->status = $keputusan;
            $pengajuan->save();
        });

        return redirect()
            ->route('admin.rentals.index')
            ->with('status', 'Pengajuan berhasil ' . $keputusan . '.');
    }

    private function pastikanPerlengkapanTersedia(Rental $pengajuan): void
    {
        $mulai = $pengajuan->tanggal_mulai->toDateString();
        $kembali = $pengajuan->tanggal_kembali_rencana->toDateString();
        $details = $pengajuan->details()->get();

        if ($details->isEmpty() || $mulai < today()->toDateString()) {
            throw ValidationException::withMessages([
                'keputusan' => 'Pengajuan kosong atau tanggal mulainya sudah lewat.',
            ]);
        }

        $perlengkapans = Perlengkapan::query()
            ->whereKey($details->pluck('perlengkapan_id')->all())
            ->orderBy('id')
            ->lockForUpdate()
            ->get()
            ->keyBy('id');

        foreach ($details as $detail) {
            $alat = $perlengkapans->get($detail->perlengkapan_id);

            if ($alat === null || !$alat->is_active) {
                throw ValidationException::withMessages([
                    'keputusan' => 'Salah satu perlengkapan sudah tidak aktif atau tidak tersedia.',
                ]);
            }

            $sisa = app(RentalAvailability::class)->available($alat, $mulai, $kembali);

            if ((int) $detail->jumlah > $sisa) {
                throw ValidationException::withMessages([
                    'keputusan' => "Stok {$alat->nama} tidak cukup pada rentang tanggal sewa.",
                ]);
            }

            $perubahanPerTanggal = [$mulai => 0];

            foreach ($reservasi as $sewa) {
                $awal = max($mulai, $sewa->tanggal_mulai->toDateString());
                $akhir = min($kembali, $sewa->tanggal_kembali_rencana->toDateString());
                $setelahAkhir = CarbonImmutable::parse($akhir)->addDay()->toDateString();

                $perubahanPerTanggal[$awal] =
                    ($perubahanPerTanggal[$awal] ?? 0) + (int) $sewa->jumlah;

                $perubahanPerTanggal[$setelahAkhir] =
                    ($perubahanPerTanggal[$setelahAkhir] ?? 0) - (int) $sewa->jumlah;
            }

            ksort($perubahanPerTanggal);

            $terpesan = 0;

            foreach ($perubahanPerTanggal as $tanggal => $perubahan) {
                if ($tanggal > $kembali) {
                    break;
                }

                $terpesan += $perubahan;

                if ($terpesan + (int) $detail->jumlah > (int) $alat->stok_tersedia) {
                    throw ValidationException::withMessages([
                        'keputusan' => "Stok {$alat->nama} tidak cukup pada {$tanggal}.",
                    ]);
                }
            }
        }
    }
}
