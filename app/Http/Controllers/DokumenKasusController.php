<?php

namespace App\Http\Controllers;

use App\Models\DokumenKasus;
use App\Models\Kasus;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DokumenKasusController extends Controller
{
    /**
     * LIST DOKUMEN KASUS + SEARCH + PAGINATION
     */
    public function index(Request $request)
    {
        $query = DokumenKasus::with('kasus')->orderBy('id', 'desc');

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('nama_file', 'like', "%{$search}%")
                  ->orWhere('path', 'like', "%{$search}%")
                  ->orWhere('kasus_id', 'like', "%{$search}%");
            });
        }

        return view('admin.dokumen_kasus.index', [
            'title'   => 'Data Dokumen Kasus',
            'dokumen' => $query->paginate(10)->withQueryString()
        ]);
    }

    /**
     * FORM CREATE DOKUMEN
     */
    public function create()
    {
        return view('admin.dokumen_kasus.create', [
            'title' => 'Tambah Dokumen Kasus',
            'kasus' => Kasus::orderBy('id', 'desc')->get()
        ]);
    }

    /**
     * SIMPAN DOKUMEN BARU
     */
    public function store(Request $request)
{
    $request->validate([
        'kasus_id'  => 'required|exists:kasus,id',
        'nama_file' => 'required|string|max:255',
        'file'      => 'required|file|max:5120',
    ]);

    $path = $request->file('file')
        ->store('dokumen_kasus/' . $request->kasus_id, 'public');

    DokumenKasus::create([
        'kasus_id'    => $request->kasus_id,
        'nama_file'   => $request->nama_file,
        'path'        => $path,
        'uploaded_at' => now(),
    ]);

    return redirect()
        ->route('dokumen-kasus.index')
        ->with('success', 'Dokumen berhasil ditambahkan');
}


    /**
     * DETAIL DOKUMEN
     */
    public function show($id)
    {
        return view('admin.dokumen_kasus.show', [
            'title'   => 'Detail Dokumen Kasus',
            'dokumen' => DokumenKasus::findOrFail($id),
        ]);
    }
    

    /**
     * FORM EDIT DOKUMEN
     */
    public function edit($id)
    {
        return view('admin.dokumen_kasus.edit', [
            'title'   => 'Edit Dokumen Kasus',
            'dokumen' => DokumenKasus::findOrFail($id),
            'kasus'   => Kasus::orderByDesc('id')->get(),
        ]);
    }
    

    /**
     * UPDATE DOKUMEN
     */
    public function update(Request $request, $id)
{
    $dokumen = DokumenKasus::findOrFail($id);

    $request->validate([
        'kasus_id'  => 'required|exists:kasus,id',
        'nama_file' => 'required|string|max:255',
        'file'      => 'nullable|file|max:5120',
    ]);

    $dokumen->kasus_id  = $request->kasus_id;
    $dokumen->nama_file = $request->nama_file;

    if ($request->hasFile('file')) {
        // hapus file lama
        if ($dokumen->path && Storage::disk('public')->exists($dokumen->path)) {
            Storage::disk('public')->delete($dokumen->path);
        }

        $dokumen->path = $request->file('file')
            ->store('dokumen_kasus/' . $request->kasus_id, 'public');

        $dokumen->uploaded_at = now();
    }

    $dokumen->save();

    return redirect()
        ->route('dokumen-kasus.index')
        ->with('success', 'Dokumen berhasil diperbarui');
}


    /**
     * PRINT DATA DOKUMEN
     */
    public function print(Request $request)
    {
        $query = DokumenKasus::with('kasus')->orderBy('id', 'desc');

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where('nama_file', 'like', "%{$search}%")
                  ->orWhere('path', 'like', "%{$search}%");
        }

        return view('admin.dokumen_kasus.print', [
            'title'   => 'Print Dokumen Kasus',
            'dokumen' => $query->get()
        ]);
    }

    /**
     * HAPUS DOKUMEN
     */
    public function destroy($id)
    {
        DokumenKasus::findOrFail($id)->delete();

        return redirect()
            ->route('dokumen-kasus.index')
            ->with('success', 'Dokumen berhasil dihapus');
    }
}