<?php

namespace Database\Seeders;

use App\Models\Barang;
use App\Models\Diskon;
use App\Models\Supplier;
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
        // User::factory(10)->create();

        $this->call(UserSeeder::class);
        $this->call(BarangSeeder::class);
        $this->call(DiskonSeeder::class);
        $this->call(PelangganSeeder::class);

    }
}
