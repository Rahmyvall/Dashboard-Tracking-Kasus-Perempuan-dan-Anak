<?php

namespace App\Http\Controllers;

use App\Models\Korban;
use App\Models\Kasus;
use Carbon\Carbon;
use Illuminate\Http\Request;

class KorbanController extends Controller
{
    /**
     * ============================
     * LIST DATA KORBAN
     * ============================
     */
    public function index()
    {
        $korban = Korban::with('kasus')
            ->latest()
            ->paginate(10);
    
        // =============================
        // STATISTIK KORBAN
        // =============================
        $totalKorbanTahunIni = Korban::whereYear('created_at', date('Y'))->count();
    
        $totalKorbanBulanIni = Korban::whereYear('created_at', date('Y'))
            ->whereMonth('created_at', date('m'))
            ->count();
    
        $totalKorbanHariIni = Korban::whereDate('created_at', Carbon::today())->count();
    
        // =============================
        // DATA GRAFIK PER BULAN
        // =============================
        $labelsKorban = [];
        $dataKorban   = [];
    
        for ($bulan = 1; $bulan <= 12; $bulan++) {
            $labelsKorban[] = Carbon::create()->month($bulan)->translatedFormat('M');
    
            $dataKorban[] = Korban::whereYear('created_at', date('Y'))
                ->whereMonth('created_at', $bulan)
                ->count();
        }
    
        return view('admin.korban.index', [
            'title'                 => 'Data Korban',
            'korban'                => $korban,
            'totalKorbanTahunIni'   => $totalKorbanTahunIni,
            'totalKorbanBulanIni'   => $totalKorbanBulanIni,
            'totalKorbanHariIni'    => $totalKorbanHariIni,
            'labelsKorban'          => json_encode($labelsKorban),
            'dataKorban'            => json_encode($dataKorban),
        ]);
    }
    

    /**
     * ============================
     * FORM TAMBAH KORBAN
     * korban WAJIB pilih kasus
     * ============================
     */
    public function create()
    {
        return view('admin.korban.create', [
            'title' => 'Tambah Korban',
            'kasus' => Kasus::orderBy('nomor_kasus')->get()
        ]);
    }

    /**
     * ============================
     * SIMPAN DATA KORBAN
     * ============================
     */
    public function store(Request $request)
    {
        $request->validate([
            'kasus_id'      => 'required|exists:kasus,id',
            'nama'          => 'required|string|max:100',
            'jenis_kelamin' => 'required|in:Perempuan,Laki-laki',
            'umur'          => 'required|integer|min:0',
            'alamat'        => 'nullable|string',
        ]);

        /**
         * VALIDASI SESUAI ATURAN TABEL KORBAN
         * - Anak (<18): Laki-laki / Perempuan
         * - Dewasa (>=18): HANYA Perempuan
         */
        if ($request->umur >= 18 && $request->jenis_kelamin === 'Laki-laki') {
            return back()
                ->withErrors([
                    'jenis_kelamin' => 'Korban dewasa hanya boleh Perempuan'
                ])
                ->withInput();
        }

        // Tentukan kategori otomatis
        $kategori = $request->umur < 18 ? 'Anak' : 'Perempuan';

        Korban::create([
            'kasus_id'      => $request->kasus_id,
            'nama'          => $request->nama,
            'jenis_kelamin' => $request->jenis_kelamin,
            'umur'          => $request->umur,
            'kategori'      => $kategori,
            'alamat'        => $request->alamat,
        ]);

        return redirect()
            ->route('korban.index')
            ->with('success', 'Data korban berhasil ditambahkan');
    }

    /**
     * ============================
     * DETAIL KORBAN
     * ============================
     */
    public function show(Korban $korban)
    {
        $korban->load('kasus');

        return view('admin.korban.show', [
            'title'  => 'Detail Korban',
            'korban' => $korban
        ]);
    }

    /**
     * ============================
     * FORM EDIT KORBAN
     * ============================
     */
    public function edit(Korban $korban)
    {
        return view('admin.korban.edit', [
            'title'  => 'Edit Korban',
            'korban' => $korban
        ]);
    }

    /**
     * ============================
     * UPDATE DATA KORBAN
     * ============================
     */
    public function update(Request $request, Korban $korban)
    {
        $request->validate([
            'nama'          => 'required|string|max:100',
            'jenis_kelamin' => 'required|in:Perempuan,Laki-laki',
            'umur'          => 'required|integer|min:0',
            'alamat'        => 'nullable|string',
        ]);

        if ($request->umur >= 18 && $request->jenis_kelamin === 'Laki-laki') {
            return back()
                ->withErrors([
                    'jenis_kelamin' => 'Korban dewasa hanya boleh Perempuan'
                ])
                ->withInput();
        }

        $kategori = $request->umur < 18 ? 'Anak' : 'Perempuan';

        $korban->update([
            'nama'          => $request->nama,
            'jenis_kelamin' => $request->jenis_kelamin,
            'umur'          => $request->umur,
            'kategori'      => $kategori,
            'alamat'        => $request->alamat,
        ]);

        return redirect()
            ->route('korban.index')
            ->with('success', 'Data korban berhasil diperbarui');
    }

    /**
     * ============================
     * HAPUS DATA KORBAN
     * ============================
     */
    public function destroy(Korban $korban)
    {
        $korban->delete();

        return redirect()
            ->route('korban.index')
            ->with('success', 'Data korban berhasil dihapus');
    }
}