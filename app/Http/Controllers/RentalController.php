<?php

namespace App\Http\Controllers;

use App\Models\Perlengkapan;
use App\Models\Rental;
use Carbon\CarbonImmutable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RentalController extends Controller
{
    public function create(): View
    {
        $perlengkapans = Perlengkapan::query()
            ->where('is_active', true)
            ->orderBy('nama')
            ->get();

        return view('rentals.create', compact('perlengkapans'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'tanggal_mulai' => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
            'tanggal_kembali_rencana' => [
                'required',
                'date_format:Y-m-d',
                'after_or_equal:tanggal_mulai',
            ],
            'jumlah' => ['required', 'array'],
            'jumlah.*' => ['nullable', 'integer', 'min:0', 'max:2147483647'],
        ]);

        $pilihan = array_filter(
            $validated['jumlah'],
            fn ($jumlah) => (int) $jumlah > 0
        );

        if ($pilihan === []) {
            throw ValidationException::withMessages([
                'jumlah' => 'Pilih minimal satu perlengkapan dengan jumlah lebih dari 0.',
            ]);
        }

        foreach (array_keys($pilihan) as $id) {
            if (filter_var($id, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) === false) {
                throw ValidationException::withMessages([
                    'jumlah' => 'Pilihan perlengkapan tidak valid.',
                ]);
            }
        }

        $mulai = CarbonImmutable::parse($validated['tanggal_mulai']);
        $kembali = CarbonImmutable::parse($validated['tanggal_kembali_rencana']);
        $durasi = max(1, (int) $mulai->diffInDays($kembali));

        DB::transaction(function () use ($request, $validated, $pilihan, $durasi) {
            $perlengkapans = Perlengkapan::query()
                ->where('is_active', true)
                ->whereKey(array_keys($pilihan))
                ->get()
                ->keyBy('id');

            $details = [];
            $totalSen = 0;

            foreach ($pilihan as $id => $jumlah) {
                $perlengkapan = $perlengkapans->get($id);

                if ($perlengkapan === null) {
                    throw ValidationException::withMessages([
                        'jumlah' => 'Salah satu perlengkapan sudah tidak aktif atau tidak tersedia.',
                    ]);
                }

                if ((int) $jumlah > $perlengkapan->stok_tersedia) {
                    throw ValidationException::withMessages([
                        "jumlah.$id" => "Stok {$perlengkapan->nama} saat ini tidak mencukupi.",
                    ]);
                }

                // Tarif dari model berbentuk desimal dua digit, misalnya "50000.00".
                $tarifSen = (int) str_replace('.', '', $perlengkapan->tarif_harian);
                $totalSen += $tarifSen * (int) $jumlah * $durasi;

                if ($totalSen > 99_999_999_999_999) {
                    throw ValidationException::withMessages([
                        'jumlah' => 'Total biaya melebihi batas yang dapat disimpan.',
                    ]);
                }

                $details[] = [
                    'perlengkapan_id' => $perlengkapan->id,
                    'jumlah' => (int) $jumlah,
                    'tarif_harian' => $perlengkapan->tarif_harian,
                ];
            }

            $rental = new Rental([
                'tanggal_mulai' => $validated['tanggal_mulai'],
                'tanggal_kembali_rencana' => $validated['tanggal_kembali_rencana'],
                'total_biaya' => sprintf('%d.%02d', intdiv($totalSen, 100), $totalSen % 100),
            ]);

            $rental->user()->associate($request->user());
            $rental->save();
            $rental->details()->createMany($details);
        });

        return redirect()
            ->route('rentals.index')
            ->with('status', 'Pengajuan sewa berhasil dikirim dan menunggu persetujuan.');
    }

    public function index(Request $request): View
    {
        $rentals = Rental::query()
            ->where('user_id', $request->user()->id)
            ->orderByDesc('id')
            ->paginate(10);

        return view('rentals.index', compact('rentals'));
    }
}
