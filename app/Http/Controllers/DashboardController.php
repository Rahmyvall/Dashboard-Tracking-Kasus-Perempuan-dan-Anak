<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use App\Models\JenisKekerasan;
use App\Models\Kasus;
use App\Models\Korban;
use App\Models\Pelaku;
use App\Models\Pendampingan;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // =========================================================
        // USER & ROLE
        // =========================================================
        $usersCount = User::count();
        $totalRoles = Role::count();

        // =========================================================
        // PELAKU (TODAY/YESTERDAY/WEEK + LINE 7 HARI)
        // =========================================================
        $pelakuToday = Pelaku::whereDate('created_at', Carbon::today())->count();
        $pelakuYesterday = Pelaku::whereDate('created_at', Carbon::yesterday())->count();

        $pelakuThisWeek = Pelaku::whereBetween('created_at', [
            Carbon::now()->startOfWeek(),
            Carbon::now()->endOfWeek(),
        ])->count();

        $pelakuLastWeek = Pelaku::whereBetween('created_at', [
            Carbon::now()->subWeek()->startOfWeek(),
            Carbon::now()->subWeek()->endOfWeek(),
        ])->count();

        $pelakuLineLabels = [];
        $pelakuLineData = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $pelakuLineLabels[] = $date->format('d M');
            $pelakuLineData[] = Pelaku::whereDate('created_at', $date)->count();
        }

        // =========================================================
        // KASUS (berdasarkan tabel kasus)
        // =========================================================
        $today = Carbon::today();
        $now   = Carbon::now();

        $totalKasus = Kasus::count();
        $kasusHariIni = Kasus::whereDate('tanggal_lapor', $today)->count();

        $kasusBulanIni = Kasus::whereYear('tanggal_lapor', $now->year)
            ->whereMonth('tanggal_lapor', $now->month)
            ->count();

        $kasusTahunIni = Kasus::whereYear('tanggal_lapor', $now->year)->count();

        $wilayahTerlibatKasus = Kasus::distinct('wilayah_id')->count('wilayah_id');

        // pastikan kolom status_kasus: nama (kalau berbeda, ganti di sini)
        $byStatus = Kasus::query()
            ->join('status_kasus', 'status_kasus.id', '=', 'kasus.status_id')
            ->select('status_kasus.nama as status_nama', DB::raw('COUNT(*) as total'))
            ->groupBy('status_kasus.nama')
            ->pluck('total', 'status_nama')
            ->toArray();

        // pastikan kolom jenis_kekerasan: nama (kalau berbeda, ganti di sini)
        $jenisTerbanyak = Kasus::query()
            ->join('jenis_kekerasan', 'jenis_kekerasan.id', '=', 'kasus.jenis_kekerasan_id')
            ->select('jenis_kekerasan.nama as jenis_nama', DB::raw('COUNT(*) as total'))
            ->groupBy('jenis_kekerasan.nama')
            ->orderByDesc('total')
            ->first();

        $jenisTerbanyakNama  = $jenisTerbanyak->jenis_nama ?? null;
        $jenisTerbanyakTotal = $jenisTerbanyak->total ?? 0;

        // Tren 12 bulan terakhir
        $start = $now->copy()->subMonths(11)->startOfMonth();
        $end   = $now->copy()->endOfMonth();

        $rows = Kasus::query()
            ->whereBetween('tanggal_lapor', [$start, $end])
            ->selectRaw("DATE_FORMAT(tanggal_lapor, '%Y-%m') as ym, COUNT(*) as total")
            ->groupBy('ym')
            ->orderBy('ym')
            ->pluck('total', 'ym')
            ->toArray();

        $categories = [];
        $seriesData = [];
        $cursor = $start->copy();
        while ($cursor <= $end) {
            $key = $cursor->format('Y-m');
            $categories[] = $cursor->format('M Y');
            $seriesData[] = (int) ($rows[$key] ?? 0);
            $cursor->addMonth();
        }

        $chartKasusPerBulan = [
            'categories' => $categories,
            'series' => [
                ['name' => 'Kasus', 'data' => $seriesData],
            ],
        ];

        // =========================================================
        // JENIS KEKERASAN (Top 6 + Percent dari Total Kasus)
        // =========================================================
        $jenisKekerasanStats = JenisKekerasan::withCount('kasus')
            ->orderByDesc('kasus_count')
            ->limit(6)
            ->get()
            ->map(function ($row) use ($totalKasus) {
                $percent = $totalKasus > 0
                    ? round(($row->kasus_count / $totalKasus) * 100)
                    : 0;

                return [
                    'nama'     => $row->nama,
                    'kategori' => $row->kategori,
                    'jumlah'   => $row->kasus_count,
                    'percent'  => $percent,
                ];
            })
            ->toArray();

        // =========================================================
        // KORBAN
        // =========================================================
        $totalKorban     = Korban::count();
        $korbanAnak      = Korban::where('kategori', 'Anak')->count();
        $korbanPerempuan = Korban::where('kategori', 'Perempuan')->count();

        $korbanPerBulan = Korban::select(
            DB::raw('MONTH(created_at) as bulan'),
            DB::raw('COUNT(*) as total')
        )
            ->whereYear('created_at', now()->year)
            ->groupBy('bulan')
            ->orderBy('bulan')
            ->get();

        $labelsKorban = [];
        $dataKorban   = [];
        for ($i = 1; $i <= 12; $i++) {
            $labelsKorban[] = Carbon::createFromDate(null, $i, 1)->translatedFormat('F');
            $dataKorban[]   = (int) ($korbanPerBulan->firstWhere('bulan', $i)->total ?? 0);
        }

        $korbanTerbaru = Korban::with('kasus')
            ->latest()
            ->limit(5)
            ->get();

        // =========================================================
        // PELAKU (TOTAL + PER GENDER + PER HARI)
        // =========================================================
        $totalPelaku = Pelaku::count();

        $pelakuPerGender = Pelaku::select('jenis_kelamin', DB::raw('COUNT(*) as total'))
            ->groupBy('jenis_kelamin')
            ->pluck('total', 'jenis_kelamin');

        $daysInMonth = Carbon::now()->daysInMonth;
        $days = range(1, $daysInMonth);

        $pelakuPerHari = [
            'Perempuan' => [],
            'Laki-laki' => [],
        ];

        foreach ($days as $day) {
            foreach (['Perempuan', 'Laki-laki'] as $gender) {
                $pelakuPerHari[$gender][] = Pelaku::whereYear('created_at', now()->year)
                    ->whereMonth('created_at', now()->month)
                    ->whereDay('created_at', $day)
                    ->where('jenis_kelamin', $gender)
                    ->count();
            }
        }

        // =========================================================
        // WILAYAH (Top 3) + CHART LINE per Bulan (tahun ini)
        // =========================================================
        $wilayahStats = DB::table('wilayah')
            ->select('provinsi', 'kabupaten', DB::raw('count(*) as total'))
            ->groupBy('provinsi', 'kabupaten')
            ->orderByDesc('total')
            ->limit(3)
            ->get();

        $wilayahPerBulan = DB::table('wilayah')
            ->select(DB::raw('MONTH(created_at) as bulan'), DB::raw('COUNT(*) as total'))
            ->whereYear('created_at', now()->year)
            ->groupBy('bulan')
            ->orderBy('bulan')
            ->get();

        $labelsWilayah = [];
        $dataWilayah   = [];
        for ($i = 1; $i <= 12; $i++) {
            $labelsWilayah[] = Carbon::createFromDate(null, $i, 1)->translatedFormat('F');
            $dataWilayah[]   = (int) ($wilayahPerBulan->firstWhere('bulan', $i)->total ?? 0);
        }

        $chartWilayah = [
            'labels' => $labelsWilayah,
            'data'   => $dataWilayah,
        ];

        // =========================================================
        // PENDAMPINGAN
        // =========================================================
        $totalPendampingan = Pendampingan::count();

        $pendampinganHariIni = Pendampingan::whereDate('tanggal', now()->toDateString())->count();

        $pendampinganBulanIni = Pendampingan::whereYear('tanggal', now()->year)
            ->whereMonth('tanggal', now()->month)
            ->count();

        $pendampinganTahunIni = Pendampingan::whereYear('tanggal', now()->year)->count();

        $kasusTerlibat = Pendampingan::distinct('kasus_id')->count('kasus_id');
        $petugasTerlibat = Pendampingan::distinct('petugas_id')->count('petugas_id');

        $byJenis = Pendampingan::select('jenis_pendampingan', DB::raw('COUNT(*) as total'))
            ->groupBy('jenis_pendampingan')
            ->pluck('total', 'jenis_pendampingan')
            ->toArray();

        $pendampinganPerBulan = Pendampingan::select(
            DB::raw('MONTH(tanggal) as bulan'),
            DB::raw('COUNT(*) as total')
        )
            ->whereYear('tanggal', now()->year)
            ->groupBy('bulan')
            ->orderBy('bulan')
            ->get();

        $labelsPendampingan = [];
        $dataPendampingan   = [];
        for ($i = 1; $i <= 12; $i++) {
            $labelsPendampingan[] = Carbon::createFromDate(null, $i, 1)->translatedFormat('F');
            $dataPendampingan[]   = (int) ($pendampinganPerBulan->firstWhere('bulan', $i)->total ?? 0);
        }

        $chartPendampingan = [
            'labels' => $labelsPendampingan,
            'data'   => $dataPendampingan,
        ];

        // =========================================================
        // VIEW (✅ FIX: kirim variabel kasus dengan key => value)
        // =========================================================
        return view('dashboard', [
            'title' => 'Dashboard',

            // user & role
            'usersCount' => $usersCount,
            'totalRoles' => $totalRoles,

            // korban
            'totalKorban'     => $totalKorban,
            'korbanAnak'      => $korbanAnak,
            'korbanPerempuan' => $korbanPerempuan,

            // pelaku lainnya
            'totalPelaku'     => $totalPelaku,
            'pelakuPerGender' => $pelakuPerGender,
            'days'            => $days,
            'pelakuPerHari'   => $pelakuPerHari,

            // jenis kekerasan widget
            'jenisKekerasanStats' => $jenisKekerasanStats,

            // wilayah widget + chartline
            'wilayahStats' => $wilayahStats,
            'chartWilayah' => $chartWilayah,

            // pendampingan
            'totalPendampingan'    => $totalPendampingan,
            'pendampinganHariIni'  => $pendampinganHariIni,
            'pendampinganBulanIni' => $pendampinganBulanIni,
            'pendampinganTahunIni' => $pendampinganTahunIni,
            'kasusTerlibat'        => $kasusTerlibat,
            'petugasTerlibat'      => $petugasTerlibat,
            'byJenis'              => $byJenis,
            'chartPendampingan'    => $chartPendampingan,

            // pelaku quick stats
            'pelakuToday'      => $pelakuToday,
            'pelakuYesterday'  => $pelakuYesterday,
            'pelakuThisWeek'   => $pelakuThisWeek,
            'pelakuLastWeek'   => $pelakuLastWeek,
            'pelakuLineLabels' => $pelakuLineLabels,
            'pelakuLineData'   => $pelakuLineData,

            // ✅ kasus (FIX UTAMA)
            'totalKasus'          => $totalKasus,
            'kasusHariIni'        => $kasusHariIni,
            'kasusBulanIni'       => $kasusBulanIni,
            'kasusTahunIni'       => $kasusTahunIni,
            'wilayahTerlibatKasus' => $wilayahTerlibatKasus,
            'byStatus'            => $byStatus,
            'jenisTerbanyakNama'  => $jenisTerbanyakNama,
            'jenisTerbanyakTotal' => $jenisTerbanyakTotal,
            'chartKasusPerBulan'  => $chartKasusPerBulan,
        ]);
    }
}
