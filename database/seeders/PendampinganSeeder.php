<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PendampinganSeeder extends Seeder
{
    public function run(): void
    {
        $jenis = ['Psikologis', 'Hukum', 'Medis', 'Sosial'];
        $data = [];

        for ($i = 1; $i <= 60; $i++) {
            $tanggal = Carbon::create(
                rand(2025, 2026),
                rand(1, 12),
                rand(1, 28)
            );

            $data[] = [
                'kasus_id' => rand(1, 30), // RELASI ke kasus
                'tanggal' => $tanggal->toDateString(),
                'jenis_pendampingan' => $jenis[array_rand($jenis)],
                'petugas_id' => rand(1, 5),
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        DB::table('pendampingan')->insert($data);
    }
}
