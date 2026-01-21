<?php

namespace App\Http\Controllers;

use App\Models\StatusKasus;
use Illuminate\Http\Request;

class StatusKasusController extends Controller
{
    /**
     * LIST STATUS KASUS + SEARCH + PAGINATION
     */
    public function index(Request $request)
    {
        $query = StatusKasus::orderBy('urutan', 'asc');

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('urutan', 'like', "%{$search}%");
            });
        }

        return view('admin.status-kasus.index', [
            'title'        => 'Data Status Kasus',
            'status_kasus' => $query->paginate(10)->withQueryString()
        ]);
    }

    /**
     * FORM CREATE STATUS KASUS
     */
    public function create()
    {
        return view('admin.status-kasus.create', [
            'title' => 'Tambah Status Kasus'
        ]);
    }

    /**
     * SIMPAN STATUS KASUS BARU
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama'   => 'required|string|max:50',
            // urutan bisa dikosongkan karena sudah otomatis di model
            'urutan' => 'nullable|integer|unique:status_kasus,urutan',
        ]);

        StatusKasus::create($request->only('nama', 'urutan'));

        return redirect()
            ->route('status-kasus.index')
            ->with('success', 'Status kasus berhasil ditambahkan');
    }

    /**
     * DETAIL STATUS KASUS
     */
    public function show($id)
    {
        return view('admin.status-kasus.show', [
            'title'        => 'Detail Status Kasus',
            'status_kasus' => StatusKasus::findOrFail($id)
        ]);
    }

    /**
     * FORM EDIT STATUS KASUS
     */
    public function edit($id)
    {
        return view('admin.status-kasus.edit', [
            'title'        => 'Edit Status Kasus',
            'status_kasus' => StatusKasus::findOrFail($id)
        ]);
    }

    /**
     * UPDATE STATUS KASUS
     */
    public function update(Request $request, $id)
    {
        $statusKasus = StatusKasus::findOrFail($id);

        $request->validate([
            'nama'   => 'required|string|max:50',
            'urutan' => 'nullable|integer|unique:status_kasus,urutan,' . $statusKasus->id,
        ]);

        $statusKasus->update($request->only('nama', 'urutan'));

        return redirect()
            ->route('status-kasus.index')
            ->with('success', 'Status kasus berhasil diperbarui');
    }

    /**
     * PRINT DATA STATUS KASUS
     */
    public function print(Request $request)
    {
        $query = StatusKasus::orderBy('urutan', 'asc');

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('urutan', 'like', "%{$search}%");
            });
        }

        return view('admin.status-kasus.print', [
            'title'        => 'Print Data Status Kasus',
            'status_kasus' => $query->get()
        ]);
    }

    /**
     * HAPUS STATUS KASUS
     */
    public function destroy($id)
    {
        $statusKasus = StatusKasus::findOrFail($id);
        $statusKasus->delete();

        return redirect()
            ->route('status-kasus.index')
            ->with('success', 'Status kasus berhasil dihapus');
    }
}