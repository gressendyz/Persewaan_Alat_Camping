<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class RoleAndDemoUserSeeder extends Seeder
{
    public function run(): void
    {
        $admin = Role::firstOrCreate(['name' => 'admin']);
        $penyewa = Role::firstOrCreate(['name' => 'penyewa']);
        $petugas = Role::firstOrCreate(['name' => 'petugas']);

        if (!app()->environment('local')) {
            return;
        }

        $this->createDemoUser('Admin Demo', 'admin@example.test', $admin);
        $this->createDemoUser('Penyewa Demo', 'penyewa@example.test', $penyewa);
        $this->createDemoUser('Petugas Demo', 'petugas@example.test', $petugas);
    }

    private function createDemoUser(string $name, string $email, Role $role): void
    {
        $user = User::firstOrNew(['email' => $email]);

        if ($user->exists) {
            return;
        }

        $user->name = $name;
        $user->password = Hash::make('CampingDemo123!');
        $user->role()->associate($role);
        $user->save();
    }
}
