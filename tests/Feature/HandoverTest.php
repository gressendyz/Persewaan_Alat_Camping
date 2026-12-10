<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Perlengkapan;
use App\Models\Rental;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HandoverTest extends TestCase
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

    private function buatAlat(string $kode, string $nama, int $stok = 10): Perlengkapan
    {
        $kategori = Category::firstOrCreate(
            ['name' => 'Tenda'],
            ['description' => 'Uji', 'is_active' => true]
        );

        return Perlengkapan::create([
            'kategori_id' => $kategori->id,
            'kode' => $kode,
            'nama' => $nama,
            'stok_total' => $stok,
            'stok_tersedia' => $stok,
            'tarif_harian' => 50000,
            'is_active' => true,
        ]);
    }

    /** @param array $baris daftar [Perlengkapan, jumlah] */
    private function buatSewa(string $status, array $baris): Rental
    {
        $rental = new Rental([
            'tanggal_mulai' => '2026-12-01',
            'tanggal_kembali_rencana' => '2026-12-04',
            'total_biaya' => 150000,
        ]);
        $rental->user()->associate($this->buatUser('penyewa'));
        $rental->status = $status;
        $rental->save();

        foreach ($baris as [$alat, $jumlah]) {
            $rental->details()->create([
                'perlengkapan_id' => $alat->id,
                'jumlah' => $jumlah,
                'tarif_harian' => 50000,
            ]);
        }

        return $rental;
    }

    private function payload(Rental $rental, array $tambahan = []): array
    {
        return array_merge([
            'rental_id' => $rental->id,
            'handed_over_at' => now()->format('Y-m-d\TH:i'),
            'identity_checked' => 1,
        ], $tambahan);
    }

    // ---------- Akses ----------

    public function test_guest_diarahkan_ke_login(): void
    {
        $this->get(route('handovers.create'))->assertRedirect(route('login'));
    }

    public function test_penyewa_mendapat_403(): void
    {
        $this->actingAs($this->buatUser('penyewa'))
            ->get(route('handovers.create'))
            ->assertForbidden();
    }

    // ---------- Form otomatis ----------

    public function test_form_hanya_menampilkan_alat_dari_penyewaan_yang_dipilih(): void
    {
        $admin = $this->buatUser('admin');
        $tenda = $this->buatAlat('TND-1', 'Tenda Dome Uji');
        $this->buatAlat('KMP-1', 'Kompor Uji'); // tidak ada di sewa
        $rental = $this->buatSewa('disetujui', [[$tenda, 2]]);

        $this->actingAs($admin)
            ->get(route('handovers.create', ['rental_id' => $rental->id]))
            ->assertOk()
            ->assertSee('Tenda Dome Uji')
            ->assertDontSee('Kompor Uji');
    }

    public function test_penyewaan_yang_belum_disetujui_tidak_bisa_dipilih(): void
    {
        $admin = $this->buatUser('admin');
        $rental = $this->buatSewa('diajukan', [[$this->buatAlat('TND-1', 'Tenda Uji'), 1]]);

        $this->actingAs($admin)
            ->get(route('handovers.create', ['rental_id' => $rental->id]))
            ->assertRedirect(route('handovers.create'))
            ->assertSessionHas('error');
    }

    // ---------- Simpan ----------

    public function test_serah_terima_mengurangi_stok_dan_mengubah_status(): void
    {
        $admin = $this->buatUser('admin');
        $tenda = $this->buatAlat('TND-1', 'Tenda Uji', 10);
        $rental = $this->buatSewa('disetujui', [[$tenda, 3]]);
        $detail = $rental->details()->first();

        $this->actingAs($admin)
            ->post(route('handovers.store'), $this->payload($rental, [
                'condition_notes' => [$detail->id => 'Baik'],
            ]))
            ->assertRedirect(route('handovers.index'))
            ->assertSessionHas('success');

        $this->assertSame(7, $tenda->fresh()->stok_tersedia);
        $this->assertSame('handed_over', $rental->fresh()->status);
        $this->assertDatabaseHas('handovers', ['rental_id' => $rental->id, 'admin_id' => $admin->id]);
        $this->assertDatabaseHas('handover_details', [
            'rental_detail_id' => $detail->id,
            'item_id' => $tenda->id,
            'quantity' => 3,
            'condition_note' => 'Baik',
        ]);
    }

    public function test_alat_yang_dikirim_manual_dari_form_diabaikan(): void
    {
        $admin = $this->buatUser('admin');
        $tenda = $this->buatAlat('TND-1', 'Tenda Uji', 10);
        $kompor = $this->buatAlat('KMP-1', 'Kompor Uji', 10);
        $rental = $this->buatSewa('disetujui', [[$tenda, 2]]);

        $this->actingAs($admin)->post(route('handovers.store'), $this->payload($rental, [
            'items' => [['item_id' => $kompor->id, 'quantity' => 5]],
        ]));

        $this->assertSame(10, $kompor->fresh()->stok_tersedia); // tidak tersentuh
        $this->assertSame(8, $tenda->fresh()->stok_tersedia);
        $this->assertDatabaseMissing('handover_details', ['item_id' => $kompor->id]);
    }

    public function test_stok_tidak_cukup_membatalkan_semuanya(): void
    {
        $admin = $this->buatUser('admin');
        $kompor = $this->buatAlat('KMP-1', 'Kompor Uji', 10);
        $tenda = $this->buatAlat('TND-1', 'Tenda Uji', 1); // stok kurang
        $rental = $this->buatSewa('disetujui', [[$kompor, 2], [$tenda, 3]]);

        $this->actingAs($admin)
            ->post(route('handovers.store'), $this->payload($rental))
            ->assertSessionHas('error');

        $this->assertSame(10, $kompor->fresh()->stok_tersedia);
        $this->assertSame(1, $tenda->fresh()->stok_tersedia);
        $this->assertDatabaseCount('handovers', 0);
        $this->assertDatabaseCount('handover_details', 0);
        $this->assertSame('disetujui', $rental->fresh()->status);
    }

    public function test_penyewaan_belum_disetujui_ditolak(): void
    {
        $admin = $this->buatUser('admin');
        $tenda = $this->buatAlat('TND-1', 'Tenda Uji', 10);
        $rental = $this->buatSewa('diajukan', [[$tenda, 1]]);

        $this->actingAs($admin)
            ->post(route('handovers.store'), $this->payload($rental))
            ->assertSessionHas('error');

        $this->assertDatabaseCount('handovers', 0);
        $this->assertSame(10, $tenda->fresh()->stok_tersedia);
    }

    public function test_penyewaan_tidak_bisa_diserahkan_dua_kali(): void
    {
        $admin = $this->buatUser('admin');
        $tenda = $this->buatAlat('TND-1', 'Tenda Uji', 10);
        $rental = $this->buatSewa('disetujui', [[$tenda, 3]]);

        $this->actingAs($admin)->post(route('handovers.store'), $this->payload($rental));
        $this->actingAs($admin)
            ->post(route('handovers.store'), $this->payload($rental))
            ->assertSessionHasErrors('rental_id');

        $this->assertSame(7, $tenda->fresh()->stok_tersedia); // hanya berkurang sekali
        $this->assertDatabaseCount('handovers', 1);
    }
}
