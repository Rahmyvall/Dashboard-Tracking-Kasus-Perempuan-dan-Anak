<?php

namespace App\Http\Controllers;

use App\Models\JenisKekerasan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;


class JenisKekerasanController extends Controller
{
    /**
     * LIST DATA + SEARCH + STATISTIK
     */
    public function index()
    {
        $year = now()->year;
    
        // ambil 12 bulan terakhir
        $months = collect(range(1, 12))->map(function($m){
            return \Carbon\Carbon::create()->month($m)->translatedFormat('F');
        });
    
        // inisialisasi array untuk tiap kategori
        $categories = ['Perempuan', 'Anak', 'Perempuan & Anak'];
        $data = [];
        foreach ($categories as $cat) {
            $data[$cat] = [];
            for ($m=1; $m<=12; $m++) {
                $count = \App\Models\JenisKekerasan::whereYear('created_at', $year)
                    ->whereMonth('created_at', $m)
                    ->where('kategori', $cat)
                    ->count();
                $data[$cat][] = $count;
            }
        }
    
        // Ambil semua data tabel (atau gunakan paginate)
        $tableData = \App\Models\JenisKekerasan::orderBy('created_at', 'desc')->paginate(10);
    
        return view('admin.jenis_kekerasan.index', [
            'title'     => 'Statistik Jenis Kekerasan Bulanan',
            'bulan'     => $months,
            'data'      => $data,
            'tableData' => $tableData,
        ]);
    }
    

    /**
     * FORM CREATE
     */
    public function create()
    {
        return view('admin.jenis_kekerasan.create', [
            'title'        => 'Tambah Jenis Kekerasan',
            'kategoriList' => $this->kategoriList()
        ]);
    }

    /**
     * SIMPAN DATA
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama'     => 'required|string|max:100',
            'kategori' => 'required|in:Perempuan,Anak,Perempuan & Anak',
        ]);

        JenisKekerasan::create($validated);

        return redirect()
            ->route('jenis-kekerasan.index')
            ->with('success', 'Data berhasil ditambahkan');
    }

    /**
     * FORM EDIT
     */
    public function edit(JenisKekerasan $jenisKekerasan)
    {
        return view('admin.jenis_kekerasan.edit', [
            'title'        => 'Edit Jenis Kekerasan',
            'data'         => $jenisKekerasan,
            'kategoriList' => $this->kategoriList()
        ]);
    }

    /**
     * UPDATE DATA
     */
    public function update(Request $request, JenisKekerasan $jenisKekerasan)
    {
        $validated = $request->validate([
            'nama'     => 'required|string|max:100',
            'kategori' => 'required|in:Perempuan,Anak,Perempuan & Anak',
        ]);

        $jenisKekerasan->update($validated);

        return redirect()
            ->route('jenis-kekerasan.index')
            ->with('success', 'Data berhasil diperbarui');
    }

    /**
     * DELETE DATA
     */
    public function destroy(JenisKekerasan $jenisKekerasan)
    {
        $jenisKekerasan->delete();

        return redirect()
            ->route('jenis-kekerasan.index')
            ->with('success', 'Data berhasil dihapus');
    }

    /**
     * LIST KATEGORI (helper)
     */
    private function kategoriList(): array
    {
        return [
            'Perempuan',
            'Anak',
            'Perempuan & Anak'
        ];
    }
}