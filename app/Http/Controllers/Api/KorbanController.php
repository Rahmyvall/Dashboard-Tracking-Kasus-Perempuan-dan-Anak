<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Korban;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class KorbanController extends Controller
{
    /**
     * GET /api/korban
     */
    public function index()
    {
        $korban = Korban::with('kasus')
            ->latest()
            ->paginate(10);

        return response()->json([
            'success' => true,
            'message' => 'Daftar korban',
            'data'    => $korban
        ]);
    }

    /**
     * POST /api/korban
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'kasus_id'       => 'required|exists:kasus,id',
            'nama'           => 'required|string|max:100',
            'jenis_kelamin'  => ['required', Rule::in(['Perempuan','Laki-laki'])],
            'umur'           => 'required|integer|min:0',
            'kategori'       => ['required', Rule::in(['Perempuan','Anak'])],
            'alamat'         => 'nullable|string'
        ]);

        $korban = Korban::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Korban berhasil ditambahkan',
            'data'    => $korban
        ], 201);
    }

    /**
     * GET /api/korban/{id}
     */
    public function show($id)
    {
        $korban = Korban::with('kasus')->find($id);

        if (!$korban) {
            return response()->json([
                'success' => false,
                'message' => 'Korban tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data'    => $korban
        ]);
    }

    /**
     * PUT /api/korban/{id}
     */
    public function update(Request $request, $id)
    {
        $korban = Korban::find($id);

        if (!$korban) {
            return response()->json([
                'success' => false,
                'message' => 'Korban tidak ditemukan'
            ], 404);
        }

        $validated = $request->validate([
            'kasus_id'       => 'required|exists:kasus,id',
            'nama'           => 'required|string|max:100',
            'jenis_kelamin'  => ['required', Rule::in(['Perempuan','Laki-laki'])],
            'umur'           => 'required|integer|min:0',
            'kategori'       => ['required', Rule::in(['Perempuan','Anak'])],
            'alamat'         => 'nullable|string'
        ]);

        $korban->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Data korban berhasil diperbarui',
            'data'    => $korban
        ]);
    }

    /**
     * DELETE /api/korban/{id}
     */
    public function destroy($id)
    {
        $korban = Korban::find($id);

        if (!$korban) {
            return response()->json([
                'success' => false,
                'message' => 'Korban tidak ditemukan'
            ], 404);
        }

        $korban->delete();

        return response()->json([
            'success' => true,
            'message' => 'Korban berhasil dihapus'
        ]);
    }
}