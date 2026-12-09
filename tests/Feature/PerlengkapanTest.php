<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Perlengkapan;
use App\Models\Rental;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PerlengkapanTest extends TestCase
{
    use RefreshDatabase;

    // Membuat user dengan role tertentu
    private function buatUser(string $namaRole): User
    {
        $role = Role::firstOrCreate(['name' => $namaRole]);
        $user = User::factory()->create();
        $user->role()->associate($role);
        $user->save();

        return $user;
    }

    private function buatKategori(): Category
    {
        return Category::create(['name' => 'Tenda', 'description' => 'Uji', 'is_active' => true]);
    }

    private function buatAlat(Category $kategori, string $kode = 'TND-UJI', string $nama = 'Tenda Uji'): Perlengkapan
    {
        return Perlengkapan::create([
            'kategori_id' => $kategori->id,
            'kode' => $kode,
            'nama' => $nama,
            'stok_total' => 10,
            'stok_tersedia' => 10,
            'tarif_harian' => 50000,
            'is_active' => true,
        ]);
    }

    // Data valid untuk form tambah atau ubah
    private function dataValid(Category $kategori, array $ubah = []): array
    {
        return array_merge([
            'kategori_id' => $kategori->id,
            'kode' => 'TND-BARU',
            'nama' => 'Tenda Baru',
            'deskripsi' => 'Tenda untuk uji',
            'stok_total' => 8,
            'tarif_harian' => 40000,
        ], $ubah);
    }

    // ---------- Akses per role ----------

    public function test_guest_diarahkan_ke_login(): void
    {
        $this->get(route('perlengkapan.index'))
            ->assertRedirect(route('login'));
    }

    public function test_penyewa_tidak_boleh_membuka_halaman_perlengkapan(): void
    {
        $penyewa = $this->buatUser('penyewa');

        $this->actingAs($penyewa)
            ->get(route('perlengkapan.index'))
            ->assertForbidden();
    }

    public function test_petugas_tidak_boleh_membuka_halaman_perlengkapan(): void
    {
        $petugas = $this->buatUser('petugas');

        $this->actingAs($petugas)
            ->get(route('perlengkapan.index'))
            ->assertForbidden();
    }

    public function test_admin_boleh_membuka_halaman_perlengkapan(): void
    {
        $admin = $this->buatUser('admin');

        $this->actingAs($admin)
            ->get(route('perlengkapan.index'))
            ->assertOk();
    }

    // ---------- Tambah ----------

    public function test_admin_bisa_menambah_perlengkapan(): void
    {
        $admin = $this->buatUser('admin');
        $kategori = $this->buatKategori();

        $this->actingAs($admin)
            ->post(route('perlengkapan.store'), $this->dataValid($kategori))
            ->assertRedirect(route('perlengkapan.index'));

        // Stok tersedia otomatis sama dengan stok total
        $this->assertDatabaseHas('perlengkapans', [
            'kode' => 'TND-BARU',
            'stok_total' => 8,
            'stok_tersedia' => 8,
        ]);
    }

    public function test_penyewa_tidak_bisa_menambah_perlengkapan(): void
    {
        $penyewa = $this->buatUser('penyewa');
        $kategori = $this->buatKategori();

        $this->actingAs($penyewa)
            ->post(route('perlengkapan.store'), $this->dataValid($kategori))
            ->assertForbidden();

        $this->assertDatabaseMissing('perlengkapans', ['kode' => 'TND-BARU']);
    }

    // ---------- Validasi ----------

    public function test_kode_kosong_ditolak(): void
    {
        $admin = $this->buatUser('admin');
        $kategori = $this->buatKategori();

        $this->actingAs($admin)
            ->post(route('perlengkapan.store'), $this->dataValid($kategori, ['kode' => '']))
            ->assertSessionHasErrors('kode');
    }

    public function test_stok_negatif_ditolak(): void
    {
        $admin = $this->buatUser('admin');
        $kategori = $this->buatKategori();

        $this->actingAs($admin)
            ->post(route('perlengkapan.store'), $this->dataValid($kategori, ['stok_total' => -1]))
            ->assertSessionHasErrors('stok_total');
    }

    public function test_kode_duplikat_ditolak(): void
    {
        $admin = $this->buatUser('admin');
        $kategori = $this->buatKategori();
        $this->buatAlat($kategori, 'TND-BARU');

        $this->actingAs($admin)
            ->post(route('perlengkapan.store'), $this->dataValid($kategori))
            ->assertSessionHasErrors('kode');
    }

    // ---------- Ubah ----------

    public function test_admin_bisa_mengubah_perlengkapan(): void
    {
        $admin = $this->buatUser('admin');
        $kategori = $this->buatKategori();
        $alat = $this->buatAlat($kategori);

        $this->actingAs($admin)
            ->put(route('perlengkapan.update', $alat), $this->dataValid($kategori, [
                'kode' => 'TND-UJI',
                'nama' => 'Tenda Diubah',
                'stok_total' => 12,
                'stok_tersedia' => 9,
            ]))
            ->assertRedirect(route('perlengkapan.index'));

        $this->assertDatabaseHas('perlengkapans', [
            'id' => $alat->id,
            'nama' => 'Tenda Diubah',
            'stok_total' => 12,
            'stok_tersedia' => 9,
        ]);
    }

    public function test_stok_tersedia_tidak_boleh_melebihi_stok_total(): void
    {
        $admin = $this->buatUser('admin');
        $kategori = $this->buatKategori();
        $alat = $this->buatAlat($kategori);

        $this->actingAs($admin)
            ->put(route('perlengkapan.update', $alat), $this->dataValid($kategori, [
                'kode' => 'TND-UJI',
                'stok_total' => 5,
                'stok_tersedia' => 9,
            ]))
            ->assertSessionHasErrors('stok_tersedia');
    }

    // ---------- Hapus ----------

    public function test_perlengkapan_yang_belum_dipakai_bisa_dihapus(): void
    {
        $admin = $this->buatUser('admin');
        $alat = $this->buatAlat($this->buatKategori());

        $this->actingAs($admin)
            ->delete(route('perlengkapan.destroy', $alat))
            ->assertRedirect(route('perlengkapan.index'));

        $this->assertDatabaseMissing('perlengkapans', ['id' => $alat->id]);
    }

    public function test_perlengkapan_yang_sudah_dipakai_tidak_bisa_dihapus(): void
    {
        $admin = $this->buatUser('admin');
        $penyewa = $this->buatUser('penyewa');
        $alat = $this->buatAlat($this->buatKategori());

        // Buat sewa yang memakai alat ini
        $rental = new Rental([
            'tanggal_mulai' => '2026-12-01',
            'tanggal_kembali_rencana' => '2026-12-04',
            'total_biaya' => 150000,
        ]);
        $rental->user()->associate($penyewa);
        $rental->status = 'diajukan';
        $rental->save();
        $rental->details()->create([
            'perlengkapan_id' => $alat->id,
            'jumlah' => 1,
            'tarif_harian' => 50000,
        ]);

        // Harus muncul pesan error, bukan error 500
        $this->actingAs($admin)
            ->delete(route('perlengkapan.destroy', $alat))
            ->assertRedirect(route('perlengkapan.index'))
            ->assertSessionHas('error');
    }

    // ---------- Pencarian ----------

    public function test_pencarian_mencari_berdasarkan_nama_dan_kode(): void
    {
        $admin = $this->buatUser('admin');
        $kategori = $this->buatKategori();
        $this->buatAlat($kategori, 'TND-001', 'Tenda Dome');
        $this->buatAlat($kategori, 'KMP-001', 'Kompor Portable');

        // Cari dengan nama, huruf besar kecil tidak masalah
        $response = $this->actingAs($admin)
            ->get(route('perlengkapan.index', ['search' => 'KOMPOR']));

        $hasil = $response->viewData('perlengkapans');
        $this->assertCount(1, $hasil);
        $this->assertSame('Kompor Portable', $hasil->first()->nama);

        // Cari dengan kode
        $response = $this->actingAs($admin)
            ->get(route('perlengkapan.index', ['search' => 'TND']));

        $this->assertCount(1, $response->viewData('perlengkapans'));
    }
}
