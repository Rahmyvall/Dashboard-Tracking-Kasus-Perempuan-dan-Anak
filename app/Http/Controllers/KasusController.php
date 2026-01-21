<?php

namespace App\Http\Controllers;

use App\Models\Kasus;
use App\Models\Wilayah;
use App\Models\JenisKekerasan;
use App\Models\StatusKasus;
use App\Models\User;
use Illuminate\Http\Request;

class KasusController extends Controller
{
    /**
     * LIST KASUS + SEARCH + PAGINATION
     */
    public function index(Request $request)
    {
        $query = Kasus::with(['wilayah', 'jenisKekerasan', 'status', 'createdBy'])
                      ->orderBy('id', 'desc');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nomor_kasus', 'like', "%{$search}%")
                  ->orWhereHas('wilayah', function($q) use ($search) {
                      $q->where('provinsi', 'like', "%{$search}%")
                        ->orWhere('kabupaten', 'like', "%{$search}%")
                        ->orWhere('kecamatan', 'like', "%{$search}%")
                        ->orWhere('desa', 'like', "%{$search}%");
                  });
            });
        }

        return view('admin.kasus.index', [
            'title' => 'Data Kasus',
            'kasus' => $query->paginate(10)->withQueryString()
        ]);
    }

    /**
     * FORM CREATE KASUS
     */
    public function create()
    {
        $wilayah = Wilayah::all();
        $jenisKekerasan = JenisKekerasan::all();
        $statusKasus = StatusKasus::all();
        $users = User::all();

        // Generate nomor kasus otomatis: KAS-001, KAS-002, dst
        $lastKasus = Kasus::orderBy('id', 'desc')->first();
        $nomorKasus = $lastKasus
            ? 'KAS-' . str_pad((int) str_replace('KAS-', '', $lastKasus->nomor_kasus) + 1, 3, '0', STR_PAD_LEFT)
            : 'KAS-001';

        return view('admin.kasus.create', [
            'title' => 'Tambah Kasus',
            'wilayah' => $wilayah,
            'jenisKekerasan' => $jenisKekerasan,
            'statusKasus' => $statusKasus,
            'users' => $users,
            'nomorKasus' => $nomorKasus,
        ]);
    }

    /**
     * SIMPAN KASUS BARU
     */
    public function store(Request $request)
    {
        $request->validate([
            'nomor_kasus'        => 'required|string|max:50|unique:kasus,nomor_kasus',
            'tanggal_lapor'      => 'required|date',
            'wilayah_id'         => 'required|exists:wilayah,id',
            'jenis_kekerasan_id' => 'required|exists:jenis_kekerasan,id',
            'status_id'          => 'required|exists:status_kasus,id',
            'deskripsi'          => 'nullable|string',
            'created_by'         => 'required|exists:users,id',
        ]);

        Kasus::create($request->all());

        return redirect()
            ->route('kasus.index')
            ->with('success', 'Data kasus berhasil ditambahkan');
    }

    /**
     * DETAIL KASUS
     */
    public function show($id)
    {
        return view('admin.kasus.show', [
            'title' => 'Detail Kasus',
            'kasus' => Kasus::with(['wilayah', 'jenisKekerasan', 'status', 'createdBy'])->findOrFail($id)
        ]);
    }

    /**
     * FORM EDIT KASUS
     */
    public function edit($id)
    {
        $kasus = Kasus::findOrFail($id);

        return view('admin.kasus.edit', [
            'title' => 'Edit Kasus',
            'kasus' => $kasus,
            'wilayah' => Wilayah::all(),
            'jenisKekerasan' => JenisKekerasan::all(),
            'statusKasus' => StatusKasus::all(),
            'users' => User::all(),
        ]);
    }

    /**
     * UPDATE KASUS
     */
    public function update(Request $request, $id)
    {
        $kasus = Kasus::findOrFail($id);

        $request->validate([
            'nomor_kasus'        => 'required|string|max:50|unique:kasus,nomor_kasus,' . $kasus->id,
            'tanggal_lapor'      => 'required|date',
            'wilayah_id'         => 'required|exists:wilayah,id',
            'jenis_kekerasan_id' => 'required|exists:jenis_kekerasan,id',
            'status_id'          => 'required|exists:status_kasus,id',
            'deskripsi'          => 'nullable|string',
            'created_by'         => 'required|exists:users,id',
        ]);

        $kasus->update($request->all());

        return redirect()
            ->route('kasus.index')
            ->with('success', 'Data kasus berhasil diperbarui');
    }

    /**
     * PRINT DATA KASUS
     */
    public function print(Request $request)
    {
        $query = Kasus::with(['wilayah', 'jenisKekerasan', 'status', 'createdBy'])
                      ->orderBy('id', 'desc');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nomor_kasus', 'like', "%{$search}%")
                  ->orWhereHas('wilayah', function($q) use ($search) {
                      $q->where('provinsi', 'like', "%{$search}%")
                        ->orWhere('kabupaten', 'like', "%{$search}%")
                        ->orWhere('kecamatan', 'like', "%{$search}%")
                        ->orWhere('desa', 'like', "%{$search}%");
                  });
            });
        }

        return view('admin.kasus.print', [
            'title' => 'Print Data Kasus',
            'kasus' => $query->get()
        ]);
    }

    /**
     * HAPUS KASUS
     */
    public function destroy($id)
    {
        Kasus::findOrFail($id)->delete();

        return redirect()
            ->route('kasus.index')
            ->with('success', 'Data kasus berhasil dihapus');
    }
}