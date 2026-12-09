<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Perlengkapan;
use App\Models\Rental;
use App\Models\RentalReturn;
use App\Models\User;
use App\Services\RentalReturnService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class RentalReturnServiceTest extends TestCase
{
    use RefreshDatabase;

    // Menyiapkan sewa: 2 tenda, batas kembali 5 Desember, stok tersedia 6 dari 8
    private function buatSewa(string $status = 'handed_over'): array
    {
        $admin = User::factory()->create();
        $penyewa = User::factory()->create();

        $kategori = Category::create([
            'name' => 'Tenda',
            'description' => 'Kategori uji',
            'is_active' => true,
        ]);

        $alat = Perlengkapan::create([
            'kategori_id' => $kategori->id,
            'kode' => 'TND-UJI',
            'nama' => 'Tenda Uji',
            'stok_total' => 8,
            'stok_tersedia' => 6,
            'tarif_harian' => 50000,
            'is_active' => true,
        ]);

        $rental = new Rental([
            'tanggal_mulai' => '2026-12-01',
            'tanggal_kembali_rencana' => '2026-12-05',
            'total_biaya' => 400000,
        ]);
        $rental->user()->associate($penyewa);
        $rental->status = $status;
        $rental->save();

        $detail = $rental->details()->create([
            'perlengkapan_id' => $alat->id,
            'jumlah' => 2,
            'tarif_harian' => 50000,
        ]);

        return [$admin, $rental, $alat, $detail];
    }

    // Telat 4 hari: denda telat = 4 x 50.000 x 2 = 400.000
    // Dikembalikan 1 baik + 1 rusak: hanya yang baik menambah stok tersedia
    public function test_pengembalian_telat_dan_ada_yang_rusak(): void
    {
        [$admin, $rental, $alat, $detail] = $this->buatSewa();

        $hasil = app(RentalReturnService::class)->process(
            $rental->id,
            $admin->id,
            '2026-12-09',
            [$detail->id => ['baik' => 1, 'rusak' => 1, 'hilang' => 0]],
            100000
        );

        $this->assertSame(4, $hasil->days_late);
        $this->assertEquals(400000, (float) $hasil->late_fee);
        $this->assertEquals(500000, (float) $hasil->total_fee);

        $alat->refresh();
        $this->assertSame(7, $alat->stok_tersedia); // 6 + 1 baik
        $this->assertSame(8, $alat->stok_total);    // rusak tidak hilang

        $this->assertSame('selesai', $rental->fresh()->status);
        $this->assertDatabaseCount('rental_return_details', 1);
    }

    // Alat hilang mengurangi stok total
    public function test_alat_hilang_mengurangi_stok_total(): void
    {
        [$admin, $rental, $alat, $detail] = $this->buatSewa();

        app(RentalReturnService::class)->process(
            $rental->id,
            $admin->id,
            '2026-12-05',
            [$detail->id => ['baik' => 1, 'rusak' => 0, 'hilang' => 1]]
        );

        $alat->refresh();
        $this->assertSame(7, $alat->stok_tersedia);
        $this->assertSame(7, $alat->stok_total);
    }

    // Jumlah baik + rusak + hilang tidak sama dengan jumlah disewa: ditolak, tidak ada yang berubah
    public function test_jumlah_tidak_cocok_ditolak(): void
    {
        [$admin, $rental, $alat, $detail] = $this->buatSewa();

        try {
            app(RentalReturnService::class)->process(
                $rental->id,
                $admin->id,
                '2026-12-05',
                [$detail->id => ['baik' => 1, 'rusak' => 0, 'hilang' => 0]]
            );
            $this->fail('Seharusnya ditolak.');
        } catch (ValidationException $e) {
            $this->assertSame(0, RentalReturn::count());
            $this->assertSame(6, $alat->fresh()->stok_tersedia);
            $this->assertSame('handed_over', $rental->fresh()->status);
        }
    }

    // Sewa yang belum diserahkan tidak bisa dikembalikan
    public function test_sewa_belum_diserahkan_ditolak(): void
    {
        [$admin, $rental, $alat, $detail] = $this->buatSewa('disetujui');

        $this->expectException(ValidationException::class);

        app(RentalReturnService::class)->process(
            $rental->id,
            $admin->id,
            '2026-12-05',
            [$detail->id => ['baik' => 2, 'rusak' => 0, 'hilang' => 0]]
        );
    }

    // Sewa yang sama tidak bisa dikembalikan dua kali
    public function test_tidak_bisa_dikembalikan_dua_kali(): void
    {
        [$admin, $rental, $alat, $detail] = $this->buatSewa();
        $items = [$detail->id => ['baik' => 2, 'rusak' => 0, 'hilang' => 0]];

        app(RentalReturnService::class)->process($rental->id, $admin->id, '2026-12-05', $items);

        $this->expectException(ValidationException::class);

        app(RentalReturnService::class)->process($rental->id, $admin->id, '2026-12-05', $items);
    }
}
