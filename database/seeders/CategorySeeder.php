<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Tenda' => 'Tenda camping berbagai kapasitas.',
            'Perlengkapan Tidur' => 'Matras dan sleeping bag.',
            'Alat Masak' => 'Kompor portabel dan peralatan masak.',
            'Penerangan' => 'Senter, headlamp, dan lampu camping.',
        ];

        foreach ($categories as $name => $description) {
            Category::firstOrCreate(
                ['name' => $name],
                ['description' => $description, 'is_active' => true]
            );
        }
    }
}
