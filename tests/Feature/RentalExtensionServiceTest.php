<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\PaymentMethod;
use App\Models\Perlengkapan;
use App\Models\Rental;
use App\Models\User;
use App\Services\RentalExtensionService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class RentalExtensionServiceTest extends TestCase
{
    use RefreshDatabase;

    // Alat: stok total 8, tersedia 6 (2 sedang disewa), tarif 50.000 per hari
    private function buatAlat(): Perlengkapan
    {
        $kategori = Category::create([
            'name' => 'Tenda',
            'description' => 'Kategori uji',
            'is_active' => true,
        ]);

        return Perlengkapan::create([
            'kategori_id' => $kategori->id,
            'kode' => 'TND-UJI',
            'nama' => 'Tenda Uji',
            'stok_total' => 8,
            'stok_tersedia' => 6,
            'tarif_harian' => 50000,
            'is_active' => true,
        ]);
    }

    private function buatSewa(
        User $penyewa,
        Perlengkapan $alat,
        string $status,
        string $mulai,
        string $kembali,
        int $jumlah
    ): Rental {
        $rental = new Rental([
            'tanggal_mulai' => $mulai,
            'tanggal_kembali_rencana' => $kembali,
            'total_biaya' => 400000,
        ]);
        $rental->user()->associate($penyewa);
        $rental->status = $status;
        $rental->save();

        $rental->details()->create([
            'perlengkapan_id' => $alat->id,
            'jumlah' => $jumlah,
            'tarif_harian' => 50000,
        ]);

        return $rental;
    }

    // Menyiapkan sewa berjalan: 2 tenda, 1-10 Desember
    private function siapkan(): array
    {
        $admin = User::factory()->create();
        $penyewa = User::factory()->create();
        $alat = $this->buatAlat();
        $metode = PaymentMethod::create(['name' => 'Transfer Bank', 'is_active' => true]);
        $rental = $this->buatSewa($penyewa, $alat, 'handed_over', '2026-12-01', '2026-12-10', 2);

        return [$admin, $penyewa, $alat, $metode, $rental];
    }

    // Perpanjang 10 -> 12 Desember: 2 hari x 50.000 x 2 unit = 200.000
    public function test_pengajuan_menghitung_hari_dan_biaya(): void
    {
        [$admin, $penyewa, $alat, $metode, $rental] = $this->siapkan();

        $pengajuan = app(RentalExtensionService::class)
            ->request($rental->id, $penyewa->id, '2026-12-12', $metode->id);

        $this->assertSame('diajukan', $pengajuan->status);
        $this->assertSame(2, $pengajuan->extra_days);
        $this->assertEquals(200000, (float) $pengajuan->extra_fee);
        $this->assertSame($penyewa->id, $pengajuan->user_id);
        $this->assertNull($pengajuan->processed_by);
    }

    public function test_bukan_pemilik_sewa_ditolak(): void
    {
        [$admin, $penyewa, $alat, $metode, $rental] = $this->siapkan();
        $orangLain = User::factory()->create();

        $this->expectException(ValidationException::class);

        app(RentalExtensionService::class)
            ->request($rental->id, $orangLain->id, '2026-12-12', $metode->id);
    }

    public function test_perpanjangan_lebih_dari_tujuh_hari_ditolak(): void
    {
        [$admin, $penyewa, $alat, $metode, $rental] = $this->siapkan();

        $this->expectException(ValidationException::class);

        // 10 -> 18 Desember = 8 hari
        app(RentalExtensionService::class)
            ->request($rental->id, $penyewa->id, '2026-12-18', $metode->id);
    }

    public function test_tanggal_baru_tidak_lebih_lama_ditolak(): void
    {
        [$admin, $penyewa, $alat, $metode, $rental] = $this->siapkan();

        $this->expectException(ValidationException::class);

        app(RentalExtensionService::class)
            ->request($rental->id, $penyewa->id, '2026-12-10', $metode->id);
    }

    public function test_pengajuan_ganda_ditolak(): void
    {
        [$admin, $penyewa, $alat, $metode, $rental] = $this->siapkan();
        $service = app(RentalExtensionService::class);

        $service->request($rental->id, $penyewa->id, '2026-12-12', $metode->id);

        $this->expectException(ValidationException::class);

        $service->request($rental->id, $penyewa->id, '2026-12-13', $metode->id);
    }

    // Admin menyetujui: tanggal kembali dan total biaya sewa ikut berubah
    public function test_persetujuan_mengubah_sewa(): void
    {
        [$admin, $penyewa, $alat, $metode, $rental] = $this->siapkan();
        $service = app(RentalExtensionService::class);

        $pengajuan = $service->request($rental->id, $penyewa->id, '2026-12-12', $metode->id);
        $hasil = $service->decide($pengajuan->id, $admin->id, 'disetujui');

        $this->assertSame('disetujui', $hasil->status);
        $this->assertSame($admin->id, $hasil->processed_by);
        $this->assertNotNull($hasil->processed_at);

        $rental->refresh();
        $this->assertSame('2026-12-12', $rental->tanggal_kembali_rencana->toDateString());
        $this->assertEquals(600000, (float) $rental->total_biaya); // 400.000 + 200.000
    }

    // Admin menolak: sewa tidak berubah
    public function test_penolakan_tidak_mengubah_sewa(): void
    {
        [$admin, $penyewa, $alat, $metode, $rental] = $this->siapkan();
        $service = app(RentalExtensionService::class);

        $pengajuan = $service->request($rental->id, $penyewa->id, '2026-12-12', $metode->id);
        $hasil = $service->decide($pengajuan->id, $admin->id, 'ditolak');

        $this->assertSame('ditolak', $hasil->status);

        $rental->refresh();
        $this->assertSame('2026-12-10', $rental->tanggal_kembali_rencana->toDateString());
        $this->assertEquals(400000, (float) $rental->total_biaya);
    }

    public function test_pengajuan_tidak_bisa_diproses_dua_kali(): void
    {
        [$admin, $penyewa, $alat, $metode, $rental] = $this->siapkan();
        $service = app(RentalExtensionService::class);

        $pengajuan = $service->request($rental->id, $penyewa->id, '2026-12-12', $metode->id);
        $service->decide($pengajuan->id, $admin->id, 'disetujui');

        $this->expectException(ValidationException::class);

        $service->decide($pengajuan->id, $admin->id, 'ditolak');
    }

    // Pesanan lain butuh 7 unit pada tanggal tambahan, stok gudang cuma 6: ditolak
    public function test_bentrok_dengan_pesanan_lain_ditolak(): void
    {
        [$admin, $penyewa, $alat, $metode, $rental] = $this->siapkan();
        $penyewaLain = User::factory()->create();
        $this->buatSewa($penyewaLain, $alat, 'disetujui', '2026-12-11', '2026-12-14', 7);

        $service = app(RentalExtensionService::class);
        $pengajuan = $service->request($rental->id, $penyewa->id, '2026-12-12', $metode->id);

        try {
            $service->decide($pengajuan->id, $admin->id, 'disetujui');
            $this->fail('Seharusnya ditolak karena bentrok.');
        } catch (ValidationException $e) {
            // Tidak ada yang berubah
            $this->assertSame('diajukan', $pengajuan->fresh()->status);
            $this->assertSame('2026-12-10', $rental->fresh()->tanggal_kembali_rencana->toDateString());
        }
    }
}
