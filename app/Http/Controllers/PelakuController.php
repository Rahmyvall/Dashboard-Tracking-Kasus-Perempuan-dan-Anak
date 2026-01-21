<?php

namespace App\Http\Controllers;

use App\Models\Pelaku;
use Illuminate\Http\Request;
use Carbon\Carbon;

class PelakuController extends Controller
{
    /**
     * LIST DATA + STATISTIK
     */
    public function index()
    {
        $year = now()->year;

        // Ambil 12 bulan terakhir
        $months = collect(range(1, 12))->map(function ($m) {
            return Carbon::create()->month($m)->translatedFormat('F');
        });

        // Statistik berdasarkan jenis kelamin
        $categories = ['Perempuan', 'Laki-laki'];
        $data = [];
        foreach ($categories as $cat) {
            $data[$cat] = [];
            for ($m = 1; $m <= 12; $m++) {
                $count = Pelaku::whereYear('created_at', $year)
                    ->whereMonth('created_at', $m)
                    ->where('jenis_kelamin', $cat)
                    ->count();
                $data[$cat][] = $count;
            }
        }

        // Ambil semua data tabel (paginate)
        $tableData = Pelaku::orderBy('created_at', 'desc')->paginate(10);

        return view('admin.pelaku.index', [
            'title' => 'Data Pelaku',
            'bulan' => $months,
            'data' => $data,
            'tableData' => $tableData,
        ]);
    }

    /**
     * FORM CREATE
     */
    public function create()
    {
        return view('admin.pelaku.create', [
            'title' => 'Tambah Pelaku',
            'jenisKelaminList' => $this->jenisKelaminList(),
        ]);
    }

    /**
     * SIMPAN DATA
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama'                  => 'required|string|max:100',
            'jenis_kelamin'         => 'required|in:Perempuan,Laki-laki',
            'umur'                  => 'required|integer|min:0',
            'hubungan_dengan_korban'=> 'required|string|max:100',
        ]);

        // Ambil kasus terbaru
        $latestKasus = \App\Models\Kasus::latest()->first();
        $validated['kasus_id'] = $latestKasus ? $latestKasus->id : null;

        Pelaku::create($validated);

        return redirect()
            ->route('pelaku.index')
            ->with('success', 'Data pelaku berhasil ditambahkan');
    }


    /**
     * DETAIL DATA
     */
    public function show(Pelaku $pelaku)
    {
        return view('admin.pelaku.show', [
            'title' => 'Detail Pelaku',
            'data' => $pelaku, // konsisten dengan Blade
        ]);
    }

    /**
     * FORM EDIT
     */
    public function edit(Pelaku $pelaku)
    {
        return view('admin.pelaku.edit', [
            'title' => 'Edit Pelaku',
            'data' => $pelaku,
            'jenisKelaminList' => $this->jenisKelaminList(),
        ]);
    }

    /**
     * UPDATE DATA
     */
    public function update(Request $request, Pelaku $pelaku)
    {
        $validated = $request->validate([
            'kasus_id' => 'required|exists:kasus,id',
            'nama' => 'required|string|max:100',
            'jenis_kelamin' => 'required|in:Perempuan,Laki-laki',
            'umur' => 'required|integer|min:0',
            'hubungan_dengan_korban' => 'required|string|max:100',
        ]);

        $pelaku->update($validated);

        return redirect()->route('pelaku.index')->with('success', 'Data pelaku berhasil diperbarui');
    }

    /**
     * DELETE DATA
     */
    public function destroy(Pelaku $pelaku)
    {
        $pelaku->delete();

        return redirect()->route('pelaku.index')->with('success', 'Data pelaku berhasil dihapus');
    }

    /**
     * LIST JENIS KELAMIN (helper)
     */
    private function jenisKelaminList(): array
    {
        return ['Perempuan', 'Laki-laki'];
    }

    /**
     * PRINT SELURUH DATA PELAKU
     */
    public function print()
    {
        $pelakuList = Pelaku::orderBy('created_at', 'desc')->get();

        return view('admin.pelaku.print', [
            'title' => 'Print Data Pelaku',
            'pelakuList' => $pelakuList,
        ]);
    }

    /**
     * PRINT DETAIL PELAKU
     */
    public function printSingle(Pelaku $pelaku)
    {
        return view('admin.pelaku.print_single', [
            'title' => 'Print Detail Pelaku',
            'pelaku' => $pelaku,
        ]);
    }
}