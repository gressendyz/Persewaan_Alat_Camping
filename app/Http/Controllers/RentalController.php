<?php

namespace App\Http\Controllers;

use App\Models\Perlengkapan;
use App\Models\Rental;
use App\Services\RentalAvailability;
use Carbon\CarbonImmutable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RentalController extends Controller
{
    public function index(Request $request): View
    {
        $rentals = Rental::query()
            ->where('user_id', $request->user()->id)
            ->orderByDesc('id')
            ->paginate(10);

        return view('rentals.index', compact('rentals'));
    }

    public function create(Request $request, RentalAvailability $availability): View
    {
        $tanggal = $request->validate([
            'tanggal_mulai' => [
                'required_with:tanggal_kembali_rencana',
                'nullable',
                'date_format:Y-m-d',
                'after_or_equal:today',
            ],
            'tanggal_kembali_rencana' => [
                'required_with:tanggal_mulai',
                'nullable',
                'date_format:Y-m-d',
                'after_or_equal:tanggal_mulai',
            ],
        ], $this->validationMessages());

        $perlengkapans = Perlengkapan::query()
            ->where('is_active', true)
            ->orderBy('nama')
            ->get();

        $sisaPerAlat = [];

        if (isset($tanggal['tanggal_mulai'], $tanggal['tanggal_kembali_rencana'])) {
            foreach ($perlengkapans as $alat) {
                $sisaPerAlat[$alat->id] = $availability->available(
                    $alat,
                    $tanggal['tanggal_mulai'],
                    $tanggal['tanggal_kembali_rencana']
                );
            }
        }

        return view('rentals.create', compact('perlengkapans', 'tanggal', 'sisaPerAlat'));
    }

    public function store(Request $request, RentalAvailability $availability): RedirectResponse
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
        ], $this->validationMessages());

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

        $tanggalMulai = $validated['tanggal_mulai'];
        $tanggalKembali = $validated['tanggal_kembali_rencana'];

        $mulai = CarbonImmutable::parse($tanggalMulai);
        $kembali = CarbonImmutable::parse($tanggalKembali);

        $durasi = max(1, (int) $mulai->diffInDays($kembali));

        $rental = DB::transaction(function () use (
            $request,
            $availability,
            $pilihan,
            $tanggalMulai,
            $tanggalKembali,
            $durasi
        ) {
            // Mengunci data perlengkapan agar tidak dipesan bersamaan melebihi stok
            $perlengkapans = Perlengkapan::query()
                ->where('is_active', true)
                ->whereKey(array_keys($pilihan))
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $details = [];
            $totalSen = 0;

            foreach ($pilihan as $id => $jumlah) {
                $alat = $perlengkapans->get($id);
                $jumlah = (int) $jumlah;

                if ($alat === null) {
                    throw ValidationException::withMessages([
                        "jumlah.$id" => 'Perlengkapan sudah tidak aktif atau tidak tersedia.',
                    ]);
                }

                // Memeriksa ulang stok setelah data perlengkapan dikunci
                $sisa = $availability->available(
                    $alat,
                    $tanggalMulai,
                    $tanggalKembali
                );

                if ($jumlah > $sisa) {
                    throw ValidationException::withMessages([
                        "jumlah.$id" => "{$alat->nama} hanya tersedia {$sisa} unit pada tanggal pilihan.",
                    ]);
                }

                // Tarif model berbentuk desimal dua digit
                $tarifSen = (int) str_replace('.', '', $alat->tarif_harian);
                $totalSen += $tarifSen * $jumlah * $durasi;

                if ($totalSen > 99_999_999_999_999) {
                    throw ValidationException::withMessages([
                        'jumlah' => 'Total biaya melebihi batas yang dapat disimpan.',
                    ]);
                }

                $details[] = [
                    'perlengkapan_id' => $alat->id,
                    'jumlah' => $jumlah,
                    'tarif_harian' => $alat->tarif_harian,
                ];
            }

            $rental = new Rental([
                'tanggal_mulai' => $tanggalMulai,
                'tanggal_kembali_rencana' => $tanggalKembali,
                'total_biaya' => sprintf(
                    '%d.%02d',
                    intdiv($totalSen, 100),
                    $totalSen % 100
                ),
            ]);

            $rental->user()->associate($request->user());

            // Menentukan status awal dan batas waktu pembayaran
            $rental->status = 'menunggu_pembayaran';
            $rental->expires_at = now()->addMinutes(5);

            $rental->save();
            $rental->details()->createMany($details);

            return $rental;
        });

        return redirect()
            ->route('payments.customer.create', $rental)
            ->with('status', 'Pesanan berhasil dibuat. Silakan lanjutkan pembayaran.');
    }

    private function validationMessages(): array
{
    return [
        'tanggal_mulai.required' => 'Tanggal mulai wajib diisi.',
        'tanggal_mulai.required_with' => 'Tanggal mulai wajib diisi.',
        'tanggal_mulai.date_format' => 'Tanggal mulai tidak valid.',
        'tanggal_mulai.after_or_equal' => 'Tanggal mulai sewa harus hari ini atau setelahnya.',

        'tanggal_kembali_rencana.required' => 'Tanggal kembali wajib diisi.',
        'tanggal_kembali_rencana.required_with' => 'Tanggal kembali wajib diisi.',
        'tanggal_kembali_rencana.date_format' => 'Tanggal kembali tidak valid.',
        'tanggal_kembali_rencana.after_or_equal' => 'Tanggal kembali harus sama dengan atau setelah tanggal mulai sewa.',

        'jumlah.required' => 'Pilih minimal satu perlengkapan.',
        'jumlah.array' => 'Pilihan perlengkapan tidak valid.',
        'jumlah.*.integer' => 'Jumlah sewa harus berupa bilangan bulat.',
        'jumlah.*.min' => 'Jumlah sewa tidak boleh kurang dari 0.',
        'jumlah.*.max' => 'Jumlah sewa melebihi batas yang diizinkan.',
    ];
}
}
