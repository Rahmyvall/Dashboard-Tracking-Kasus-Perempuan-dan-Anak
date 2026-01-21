<?php

namespace App\Http\Controllers;

use App\Models\Pendampingan;
use App\Models\Kasus;
use App\Models\User;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PendampinganController extends Controller
{
    /**
     * LIST DATA + STATISTIK
     */
    public function index()
    {
        $year = now()->year;

        // Label bulan 1..12
        $bulan = collect(range(1, 12))->map(fn($m) => date('M', mktime(0, 0, 0, $m, 1)))->toArray();

        // Normalisasi jenis (pakai 4 kategori fix biar chart konsisten)
        $jenisList = ['Psikologis', 'Hukum', 'Medis', 'Sosial'];

        // Ambil agregasi per bulan + jenis
        $rows = Pendampingan::selectRaw('MONTH(tanggal) as bulan, jenis_pendampingan, COUNT(*) as total')
            ->whereYear('tanggal', $year)
            ->whereIn('jenis_pendampingan', $jenisList)
            ->groupBy(DB::raw('MONTH(tanggal)'), 'jenis_pendampingan')
            ->get();

        // Bentuk array data: data['Psikologis'] = [12 angka], dst
        $data = [];
        foreach ($jenisList as $jenis) {
            $data[$jenis] = array_fill(0, 12, 0);
        }

        foreach ($rows as $r) {
            $idx = ((int)$r->bulan) - 1; // month 1-12 -> index 0-11
            if (isset($data[$r->jenis_pendampingan])) {
                $data[$r->jenis_pendampingan][$idx] = (int)$r->total;
            }
        }

        // Total per jenis untuk bar widget
        $totalPerJenis = Pendampingan::select('jenis_pendampingan', DB::raw('COUNT(*) as total'))
            ->whereYear('tanggal', $year)
            ->whereIn('jenis_pendampingan', $jenisList)
            ->groupBy('jenis_pendampingan')
            ->pluck('total', 'jenis_pendampingan');

        $totalPsikologis = (int)($totalPerJenis['Psikologis'] ?? 0);
        $totalHukum      = (int)($totalPerJenis['Hukum'] ?? 0);
        $totalMedis      = (int)($totalPerJenis['Medis'] ?? 0);
        $totalSosial     = (int)($totalPerJenis['Sosial'] ?? 0);

        $tableData = Pendampingan::with(['petugas', 'kasus'])
            ->latest('tanggal')
            ->paginate(10);

        // =========================
        // TAMBAHAN: STATISTIK WIDGET
        // =========================
        $totalPendampingan = Pendampingan::count();

        $totalPsikologis = Pendampingan::where('jenis_pendampingan', 'Psikologis')->count();
        $totalHukum      = Pendampingan::where('jenis_pendampingan', 'Hukum')->count();
        $totalMedis      = Pendampingan::where('jenis_pendampingan', 'Medis')->count();
        $totalSosial     = Pendampingan::where('jenis_pendampingan', 'Sosial')->count();

        // Growth: bulan ini vs bulan lalu (berdasarkan kolom "tanggal")
        $now = now();
        $last = now()->subMonth();

        $bulanIni = Pendampingan::whereYear('tanggal', $now->year)
            ->whereMonth('tanggal', $now->month)
            ->count();

        $bulanLalu = Pendampingan::whereYear('tanggal', $last->year)
            ->whereMonth('tanggal', $last->month)
            ->count();

        // format: +12.5% / -3.2% / 0%
        if ($bulanLalu > 0) {
            $growth = (($bulanIni - $bulanLalu) / $bulanLalu) * 100;
            $growthPendampingan = ($growth > 0 ? '+' : '') . round($growth, 1) . '%';
        } else {
            // jika bulan lalu 0, hindari division by zero
            $growthPendampingan = $bulanIni > 0 ? '+100%' : '0%';
        }

        // Data tabel (paginate) + relasi
        $tableData = Pendampingan::with(['kasus', 'petugas'])
            ->orderBy('tanggal', 'desc')
            ->paginate(10);

        return view('admin.pendampingan.index', [
            'title' => 'Data Pendampingan',
            'bulan' => $bulan,
            'data' => $data,
            'tableData' => $tableData,

            // TAMBAHAN untuk widget card
            'totalPendampingan' => $totalPendampingan,
            'totalPsikologis' => $totalPsikologis,
            'totalHukum' => $totalHukum,
            'totalMedis' => $totalMedis,
            'totalSosial' => $totalSosial,
            'growthPendampingan' => $growthPendampingan,
        ]);
    }


    /**
     * FORM CREATE
     */
    public function create()
    {
        // Kalau kamu ingin pilih kasus di form:
        $kasusList = Kasus::orderBy('created_at', 'desc')->get();

        // Kalau kamu ingin pilih petugas di form (optional):
        $petugasList = User::orderBy('name', 'asc')->get();

        return view('admin.pendampingan.create', [
            'title' => 'Tambah Pendampingan',
            'jenisPendampinganList' => $this->jenisPendampinganList(),
            'kasusList' => $kasusList,
            'petugasList' => $petugasList,
        ]);
    }

    /**
     * SIMPAN DATA
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            // Jika kasus dipilih dari form:
            'kasus_id'           => 'nullable|exists:kasus,id',

            'jenis_pendampingan' => 'required|in:Psikologis,Hukum,Medis,Sosial',

            // Jika petugas dipilih dari form (optional). Kalau tidak, otomatis pakai user login.
            'petugas_id'         => 'nullable|exists:users,id',

            'catatan'            => 'nullable|string',
            'tanggal'            => 'required|date',
        ]);

        // Jika kasus_id tidak diisi, ambil kasus terbaru (mengikuti pola controller kamu)
        if (empty($validated['kasus_id'])) {
            $latestKasus = Kasus::latest()->first();
            $validated['kasus_id'] = $latestKasus ? $latestKasus->id : null;
        }

        // Jika petugas_id tidak diisi, otomatis user login
        if (empty($validated['petugas_id'])) {
            $validated['petugas_id'] = Auth::id(); // pastikan user login
        }

        Pendampingan::create($validated);

        return redirect()
            ->route('pendampingan.index')
            ->with('success', 'Data pendampingan berhasil ditambahkan');
    }

    /**
     * DETAIL DATA
     */
    public function show(Pendampingan $pendampingan)
    {
        $pendampingan->load(['kasus', 'petugas']);

        return view('admin.pendampingan.show', [
            'title' => 'Detail Pendampingan',
            'data'  => $pendampingan,
        ]);
    }

    /**
     * FORM EDIT
     */
    public function edit(Pendampingan $pendampingan)
    {
        $pendampingan->load(['kasus', 'petugas']);

        $kasusList = Kasus::orderBy('created_at', 'desc')->get();
        $petugasList = User::orderBy('name', 'asc')->get();

        return view('admin.pendampingan.edit', [
            'title' => 'Edit Pendampingan',
            'data'  => $pendampingan,
            'jenisPendampinganList' => $this->jenisPendampinganList(),
            'kasusList' => $kasusList,
            'petugasList' => $petugasList,
        ]);
    }

    /**
     * UPDATE DATA
     */
    public function update(Request $request, Pendampingan $pendampingan)
    {
        $validated = $request->validate([
            'kasus_id'           => 'required|exists:kasus,id',
            'jenis_pendampingan' => 'required|in:Psikologis,Hukum,Medis,Sosial',
            'petugas_id'         => 'required|exists:users,id',
            'catatan'            => 'nullable|string',
            'tanggal'            => 'required|date',
        ]);

        $pendampingan->update($validated);

        return redirect()
            ->route('pendampingan.index')
            ->with('success', 'Data pendampingan berhasil diperbarui');
    }

    /**
     * DELETE DATA
     */
    public function destroy(Pendampingan $pendampingan)
    {
        $pendampingan->delete();

        return redirect()
            ->route('pendampingan.index')
            ->with('success', 'Data pendampingan berhasil dihapus');
    }

    /**
     * LIST JENIS PENDAMPINGAN (helper)
     */
    private function jenisPendampinganList(): array
    {
        return ['Psikologis', 'Hukum', 'Medis', 'Sosial'];
    }

    /**
     * PRINT SELURUH DATA PENDAMPINGAN
     */
    public function print()
    {
        $pendampinganList = Pendampingan::with(['kasus', 'petugas'])
            ->orderBy('tanggal', 'desc')
            ->get();

        return view('admin.pendampingan.print', [
            'title' => 'Print Data Pendampingan',
            'pendampinganList' => $pendampinganList,
        ]);
    }

    /**
     * PRINT DETAIL PENDAMPINGAN
     */
    public function printSingle(Pendampingan $pendampingan)
    {
        $pendampingan->load(['kasus', 'petugas']);

        return view('admin.pendampingan.print_single', [
            'title' => 'Print Detail Pendampingan',
            'pendampingan' => $pendampingan,
        ]);
    }
}
