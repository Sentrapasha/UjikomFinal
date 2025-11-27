<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PelangganSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table("pelanggans")->insert([
            [
                'namapelanggan' => 'Zakirul',
                'email' => 'zaku@gmail.com',
                'telepon' => '083456790',
            ],

            [
                'namapelanggan' => 'Zakir',
                'email' => 'zakir@gmail.com',
                'telepon' => '089456788',
            ],

            [
                'namapelanggan' => 'Zakiru',
                'email' => 'zakeru@gmail.com',
                'telepon' => '084186780',
            ],

            [
                'namapelanggan' => 'Zakil',
                'email' => 'zakul@gmail.com',
                'telepon' => '084732890',
            ],
        ]);
    }
}
