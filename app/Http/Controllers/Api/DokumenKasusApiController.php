<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\DokumenKasus;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class DokumenKasusApiController extends Controller
{
    /**
     * GET /api/dokumen-kasus
     * Query: search, page, per_page, kasus_id
     */
    public function index(Request $request)
    {
        $perPage = (int) $request->input('per_page', 10);
        $perPage = max(1, min($perPage, 100));

        $query = DokumenKasus::query()->orderByDesc('id');

        if ($request->filled('kasus_id')) {
            $query->where('kasus_id', $request->kasus_id);
        }

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('nama_file', 'like', "%{$s}%")
                  ->orWhere('path', 'like', "%{$s}%");
            });
        }

        $data = $query->paginate($perPage)->withQueryString();

        return response()->json([
            'success' => true,
            'message' => 'List dokumen kasus',
            'data'    => $data,
        ]);
    }

    /**
     * POST /api/dokumen-kasus
     * Body: kasus_id (required), file (required)
     * Optional: nama_file (if you want override original name)
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'kasus_id' => ['required', 'integer', 'exists:kasus,id'],
            'file'     => ['required', 'file', 'max:5120'], // 5MB
            'nama_file'=> ['nullable', 'string', 'max:255'],
        ]);

        $file = $request->file('file');

        // nama file yang disimpan (bisa pakai nama asli atau override)
        $originalName = $file->getClientOriginalName();
        $namaFile = $validated['nama_file'] ?? $originalName;

        // simpan file ke storage publik
        $storedPath = $file->store("dokumen_kasus/{$validated['kasus_id']}", 'public'); // contoh: dokumen_kasus/1/abc.pdf

        $dokumen = DokumenKasus::create([
            'kasus_id'    => $validated['kasus_id'],
            'nama_file'   => $namaFile,
            'path'        => $storedPath, // simpan path relatif di disk public
            'uploaded_at' => now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Dokumen berhasil dibuat',
            'data'    => $dokumen,
        ], 201);
    }

    /**
     * GET /api/dokumen-kasus/{id}
     */
    public function show($id)
    {
        $dokumen = DokumenKasus::findOrFail($id);

        return response()->json([
            'success' => true,
            'message' => 'Detail dokumen',
            'data'    => $dokumen,
        ]);
    }

    /**
     * PUT /api/dokumen-kasus/{id}
     * Body: kasus_id (required), nama_file (required), optional file (replace file)
     */
    public function update(Request $request, $id)
    {
        $dokumen = DokumenKasus::findOrFail($id);

        $validated = $request->validate([
            'kasus_id'   => ['required', 'integer', 'exists:kasus,id'],
            'nama_file'  => ['required', 'string', 'max:255'],
            'file'       => ['nullable', 'file', 'max:5120'],
        ]);

        // jika ada file baru, ganti file lama
        if ($request->hasFile('file')) {
            // hapus file lama kalau ada
            if (!empty($dokumen->path) && Storage::disk('public')->exists($dokumen->path)) {
                Storage::disk('public')->delete($dokumen->path);
            }

            $newPath = $request->file('file')->store("dokumen_kasus/{$validated['kasus_id']}", 'public');
            $dokumen->path = $newPath;
            $dokumen->uploaded_at = now();
        }

        $dokumen->kasus_id  = $validated['kasus_id'];
        $dokumen->nama_file = $validated['nama_file'];
        $dokumen->save();

        return response()->json([
            'success' => true,
            'message' => 'Dokumen berhasil diperbarui',
            'data'    => $dokumen,
        ]);
    }

    /**
     * DELETE /api/dokumen-kasus/{id}
     */
    public function destroy($id)
    {
        $dokumen = DokumenKasus::findOrFail($id);

        // hapus file fisik
        if (!empty($dokumen->path) && Storage::disk('public')->exists($dokumen->path)) {
            Storage::disk('public')->delete($dokumen->path);
        }

        $dokumen->delete();

        return response()->json([
            'success' => true,
            'message' => 'Dokumen berhasil dihapus',
        ]);
    }
}