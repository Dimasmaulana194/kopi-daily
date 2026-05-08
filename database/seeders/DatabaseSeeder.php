<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            AdminUserSeeder::class,
        ]);

        \App\Models\Category::insert([
            ['name' => 'Kopi', 'slug' => 'kopi', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Non Kopi', 'slug' => 'non-kopi', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Makanan', 'slug' => 'makanan', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Snack', 'slug' => 'snack', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
