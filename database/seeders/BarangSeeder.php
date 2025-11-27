<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BarangSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table("barangs")->insert([
            [
                'photo' => 'axioohype.jpg',
                'namabarang' => 'Laptop Axioo Hype 5',
                'harga' => 5000000,
                'stok' => 10,
                'satuan' => 'unit',
            ],

            [
                'photo' => 'rogzephyrus.jpg',
                'namabarang' => 'Laptop ROG Zephyrus',
                'harga' => 22990000,
                'stok' => 5,
                'satuan' => 'unit',
            ],

            [
                'photo' => 'AXIOO PONGO 755.jpeg',
                'namabarang' => 'Axioo Pongo 755',
                'harga' => 15000000,
                'stok' => 20,
                'satuan' => 'unit',
            ],
        ]);
    }
}
