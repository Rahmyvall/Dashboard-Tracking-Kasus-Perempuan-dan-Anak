<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\StatusKasus;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StatusKasusController extends Controller
{
    /**
     * GET /api/status-kasus
     * Ambil semua status kasus (urut berdasarkan urutan)
     */
    public function index()
    {
        $statusKasus = StatusKasus::orderBy('urutan', 'asc')->get();

        return response()->json([
            'success' => true,
            'message' => 'Daftar status kasus',
            'data' => $statusKasus
        ], 200);
    }

    /**
     * POST /api/status-kasus
     * Simpan status kasus baru
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama'   => 'required|string|max:50',
            'urutan' => 'required|integer|unique:status_kasus,urutan',
        ]);

        $statusKasus = StatusKasus::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Status kasus berhasil ditambahkan',
            'data' => $statusKasus
        ], 201);
    }

    /**
     * GET /api/status-kasus/{id}
     * Detail status kasus
     */
    public function show($id)
    {
        $statusKasus = StatusKasus::find($id);

        if (!$statusKasus) {
            return response()->json([
                'success' => false,
                'message' => 'Status kasus tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Detail status kasus',
            'data' => $statusKasus
        ], 200);
    }

    /**
     * PUT /api/status-kasus/{id}
     * Update status kasus
     */
    public function update(Request $request, $id)
    {
        $statusKasus = StatusKasus::find($id);

        if (!$statusKasus) {
            return response()->json([
                'success' => false,
                'message' => 'Status kasus tidak ditemukan'
            ], 404);
        }

        $validated = $request->validate([
            'nama'   => 'required|string|max:50',
            'urutan' => [
                'required',
                'integer',
                Rule::unique('status_kasus', 'urutan')->ignore($statusKasus->id),
            ],
        ]);

        $statusKasus->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Status kasus berhasil diperbarui',
            'data' => $statusKasus
        ], 200);
    }

    /**
     * DELETE /api/status-kasus/{id}
     * Hapus status kasus
     */
    public function destroy($id)
    {
        $statusKasus = StatusKasus::find($id);

        if (!$statusKasus) {
            return response()->json([
                'success' => false,
                'message' => 'Status kasus tidak ditemukan'
            ], 404);
        }

        $statusKasus->delete();

        return response()->json([
            'success' => true,
            'message' => 'Status kasus berhasil dihapus'
        ], 200);
    }
}