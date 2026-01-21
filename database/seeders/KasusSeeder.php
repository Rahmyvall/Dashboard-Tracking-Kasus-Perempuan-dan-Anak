<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class KasusSeeder extends Seeder
{
    public function run(): void
    {
        $data = [];

        for ($i = 1; $i <= 30; $i++) {
            $tahun = $i <= 15 ? 2025 : 2026;
            $bulan = rand(1, 12);
            $tanggal = Carbon::create($tahun, $bulan, rand(1, 28));

            $data[] = [
                'nomor_kasus' => 'KAS-' . $tahun . '-' . str_pad($i, 3, '0', STR_PAD_LEFT),
                'tanggal_lapor' => $tanggal->toDateString(),
                'wilayah_id' => rand(1, 5),
                'jenis_kekerasan_id' => rand(1, 4),
                'status_id' => rand(1, 3),
                'deskripsi' => 'Dummy kasus kekerasan tahun ' . $tahun,
                'created_by' => rand(1, 2),
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        DB::table('kasus')->insert($data);
    }
}
