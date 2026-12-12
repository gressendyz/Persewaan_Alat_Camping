<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Perlengkapan;
use App\Models\Rental;
use App\Models\Payment;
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
            ->addSelect([
                'payment_id' => Payment::query()
                    ->select('payments.id')
                    ->whereColumn('payments.rental_id', 'rentals.id')
                    ->latest('payments.id')
                    ->limit(1),
            ])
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
            'kategori_id' => [
                'nullable',
                'integer',
                'exists:categories,id',
            ],
            'kategori_ids' => ['nullable', 'array'],
            'kategori_ids.*' => [
                'integer',
                'distinct',
                'exists:categories,id',
            ],
        ], $this->validationMessages());

        // Gabungkan kategori awal dan kategori tambahan
        $kategoriIds = collect($tanggal['kategori_ids'] ?? [])
            ->push($tanggal['kategori_id'] ?? null)
            ->filter()
            ->unique()
            ->values()
            ->all();

        // Ambil kategori aktif
        $categories = Category::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        // Ambil perlengkapan sesuai kategori yang dipilih
        $query = Perlengkapan::query()
            ->where('is_active', true);

        if (!empty($kategoriIds)) {
            $query->whereIn('kategori_id', $kategoriIds);
        }

        $perlengkapans = $query
            ->orderBy('nama')
            ->get();

        // Hitung ketersediaan stok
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

        return view('rentals.create', compact(
            'perlengkapans',
            'tanggal',
            'sisaPerAlat',
            'categories',
            'kategoriIds'
        ));
    }

    public function store(Request $request, RentalAvailability $availability): RedirectResponse
    {
        $validated = $request->validate([
            'tanggal_mulai' => [
                'required',
                'date_format:Y-m-d',
                'after_or_equal:today',
            ],
            'tanggal_kembali_rencana' => [
                'required',
                'date_format:Y-m-d',
                'after_or_equal:tanggal_mulai',
            ],
            'kategori_ids' => ['nullable', 'array'],
            'kategori_ids.*' => [
                'integer',
                'distinct',
                'exists:categories,id',
            ],
            'jumlah' => ['required', 'array'],
            'jumlah.*' => [
                'nullable',
                'integer',
                'min:0',
                'max:2147483647',
            ],
        ], $this->validationMessages());

        $kategoriIds = $validated['kategori_ids'] ?? [];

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
            if (filter_var($id, FILTER_VALIDATE_INT, [
                'options' => ['min_range' => 1],
            ]) === false) {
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
            $kategoriIds,
            $tanggalMulai,
            $tanggalKembali,
            $durasi
        ) {
            // Kunci perlengkapan dan batasi berdasarkan kategori
            $perlengkapans = Perlengkapan::query()
                ->where('is_active', true)
                ->when(!empty($kategoriIds), function ($query) use ($kategoriIds) {
                    $query->whereIn('kategori_id', $kategoriIds);
                })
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
                        "jumlah.$id" => 'Perlengkapan tidak sesuai kategori, sudah tidak aktif, atau tidak tersedia.',
                    ]);
                }

                // Periksa ulang ketersediaan stok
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
