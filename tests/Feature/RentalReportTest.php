<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Perlengkapan;
use App\Models\Rental;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RentalReportTest extends TestCase
{
    use RefreshDatabase;

    private function buatUser(string $namaRole): User
    {
        $role = Role::firstOrCreate(['name' => $namaRole]);
        $user = User::factory()->create();
        $user->role()->associate($role);
        $user->save();

        return $user;
    }

    private function buatAlat(Category $kategori, string $kode, string $nama): Perlengkapan
    {
        return Perlengkapan::create([
            'kategori_id' => $kategori->id,
            'kode' => $kode,
            'nama' => $nama,
            'stok_total' => 20,
            'stok_tersedia' => 20,
            'tarif_harian' => 10000,
            'is_active' => true,
        ]);
    }

    private function buatSewa(User $penyewa, string $status, string $mulai, array $isi): void
    {
        $rental = new Rental([
            'tanggal_mulai' => $mulai,
            'tanggal_kembali_rencana' => date('Y-m-d', strtotime($mulai . ' +3 days')),
            'total_biaya' => 100000,
        ]);
        $rental->user()->associate($penyewa);
        $rental->status = $status;
        $rental->save();

        foreach ($isi as [$alat, $jumlah]) {
            $rental->details()->create([
                'perlengkapan_id' => $alat->id,
                'jumlah' => $jumlah,
                'tarif_harian' => 10000,
            ]);
        }
    }

    // Data uji:
    // Sewa 1 (berjalan, 1 Des)  : tenda 2, sleeping bag 5
    // Sewa 2 (selesai, 6 Des)   : tenda 1
    // Sewa 3 (ditolak, 2 Des)   : tenda 10  -> tidak boleh dihitung
    private function siapkanData(): void
    {
        $penyewa = $this->buatUser('penyewa');
        $kategori = Category::create(['name' => 'Umum', 'description' => 'Uji', 'is_active' => true]);
        $tenda = $this->buatAlat($kategori, 'TND-UJI', 'Tenda Uji');
        $sleepingBag = $this->buatAlat($kategori, 'SLP-UJI', 'Sleeping Bag Uji');

        $this->buatSewa($penyewa, 'handed_over', '2026-12-01', [[$tenda, 2], [$sleepingBag, 5]]);
        $this->buatSewa($penyewa, 'selesai', '2026-12-06', [[$tenda, 1]]);
        $this->buatSewa($penyewa, 'ditolak', '2026-12-02', [[$tenda, 10]]);
    }

    // Urutan dari yang terbanyak, dan sewa yang ditolak tidak ikut dihitung
    public function test_laporan_menghitung_dan_mengurutkan_dengan_benar(): void
    {
        $this->siapkanData();
        $admin = $this->buatUser('admin');

        $response = $this->actingAs($admin)->get(route('admin.reports.top-equipment'));

        $response->assertOk();
        $laporan = $response->viewData('laporan');

        $this->assertCount(2, $laporan);

        $this->assertSame('Sleeping Bag Uji', $laporan[0]->nama);
        $this->assertEquals(1, $laporan[0]->kali_disewa);
        $this->assertEquals(5, $laporan[0]->total_unit);

        // Tenda: 2 + 1 = 3 unit dalam 2 sewa (10 unit dari sewa ditolak tidak dihitung)
        $this->assertSame('Tenda Uji', $laporan[1]->nama);
        $this->assertEquals(2, $laporan[1]->kali_disewa);
        $this->assertEquals(3, $laporan[1]->total_unit);
    }

    // Filter tanggal: hanya sewa yang mulai pada atau setelah 5 Desember
    public function test_filter_tanggal_membatasi_data(): void
    {
        $this->siapkanData();
        $admin = $this->buatUser('admin');

        $response = $this->actingAs($admin)
            ->get(route('admin.reports.top-equipment', ['dari' => '2026-12-05']));

        $laporan = $response->viewData('laporan');

        $this->assertCount(1, $laporan);
        $this->assertSame('Tenda Uji', $laporan[0]->nama);
        $this->assertEquals(1, $laporan[0]->total_unit);
    }

    public function test_rentang_tanggal_terbalik_ditolak(): void
    {
        $admin = $this->buatUser('admin');

        $this->actingAs($admin)
            ->get(route('admin.reports.top-equipment', ['dari' => '2026-12-10', 'sampai' => '2026-12-01']))
            ->assertSessionHasErrors('sampai');
    }

    public function test_penyewa_tidak_boleh_membuka_laporan(): void
    {
        $penyewa = $this->buatUser('penyewa');

        $this->actingAs($penyewa)
            ->get(route('admin.reports.top-equipment'))
            ->assertForbidden();
    }

    public function test_guest_diarahkan_ke_login(): void
    {
        $this->get(route('admin.reports.top-equipment'))
            ->assertRedirect(route('login'));
    }
}
