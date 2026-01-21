<?php

namespace App\Http\Controllers;

use App\Models\Wilayah;
use Illuminate\Http\Request;

class WilayahController extends Controller
{
    /**
     * LIST WILAYAH + SEARCH + PAGINATION
     */
    public function index(Request $request)
    {
        $query = Wilayah::orderBy('id', 'desc');

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('provinsi', 'like', "%{$search}%")
                  ->orWhere('kabupaten', 'like', "%{$search}%")
                  ->orWhere('kecamatan', 'like', "%{$search}%")
                  ->orWhere('desa', 'like', "%{$search}%");
            });
        }

        return view('admin.wilayah.index', [
            'title'   => 'Data Wilayah',
            'wilayah' => $query->paginate(10)->withQueryString()
        ]);
    }

    /**
     * FORM CREATE WILAYAH
     */
    public function create()
    {
        return view('admin.wilayah.create', [
            'title' => 'Tambah Wilayah'
        ]);
    }

    /**
     * SIMPAN WILAYAH BARU
     */
    public function store(Request $request)
    {
        $request->validate([
            'provinsi'  => 'required|string|max:100',
            'kabupaten' => 'required|string|max:100',
            'kecamatan' => 'required|string|max:100',
            'desa'      => 'required|string|max:100',
        ]);

        Wilayah::create($request->all());

        return redirect()
            ->route('wilayah.index')
            ->with('success', 'Data wilayah berhasil ditambahkan');
    }

    /**
     * DETAIL WILAYAH
     */
    public function show($id)
    {
        return view('admin.wilayah.show', [
            'title'   => 'Detail Wilayah',
            'wilayah' => Wilayah::findOrFail($id)
        ]);
    }

    /**
     * FORM EDIT WILAYAH
     */
    public function edit($id)
    {
        return view('admin.wilayah.edit', [
            'title'   => 'Edit Wilayah',
            'wilayah' => Wilayah::findOrFail($id)
        ]);
    }

    /**
     * UPDATE WILAYAH
     */
    public function update(Request $request, $id)
    {
        $wilayah = Wilayah::findOrFail($id);

        $request->validate([
            'provinsi'  => 'required|string|max:100',
            'kabupaten' => 'required|string|max:100',
            'kecamatan' => 'required|string|max:100',
            'desa'      => 'required|string|max:100',
        ]);

        $wilayah->update($request->all());

        return redirect()
            ->route('wilayah.index')
            ->with('success', 'Data wilayah berhasil diperbarui');
    }

    /**
     * PRINT DATA WILAYAH
     */
    public function print(Request $request)
    {
        $query = Wilayah::orderBy('id', 'desc');

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('provinsi', 'like', "%{$search}%")
                  ->orWhere('kabupaten', 'like', "%{$search}%")
                  ->orWhere('kecamatan', 'like', "%{$search}%")
                  ->orWhere('desa', 'like', "%{$search}%");
            });
        }

        return view('admin.wilayah.print', [
            'title'   => 'Print Data Wilayah',
            'wilayah' => $query->get()
        ]);
    }

    /**
     * HAPUS WILAYAH
     */
    public function destroy($id)
    {
        Wilayah::findOrFail($id)->delete();

        return redirect()
            ->route('wilayah.index')
            ->with('success', 'Data wilayah berhasil dihapus');
    }
}