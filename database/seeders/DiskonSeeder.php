<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DiskonSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('diskons')->insert([
            [
                'kode' => 'VCR10',
                'nilai' => 10,
                'valid_from' => '2025-01-01',
                'valid_until' => '2025-12-31',
            ],
            [
                'kode' => 'VCR20',
                'nilai' => 20,
                'valid_from' => '2025-02-01',
                'valid_until' => '2025-08-01',
            ],
            [
                'kode' => 'FLASH15',
                'nilai' => 15,
                'valid_from' => '2025-11-01',
                'valid_until' => '2025-11-30',
            ],
            [
                'kode' => 'WELCOME5',
                'nilai' => 5,
                'valid_from' => '2025-1-20',
                'valid_until' => null,
            ],
        ]);
    }
}
