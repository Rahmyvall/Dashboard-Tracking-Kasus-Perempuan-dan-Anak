<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Pelaku;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class PelakuController extends Controller
{
    /**
     * List semua pelaku (pagination 10)
     */
    public function index()
    {
        $pelaku = Pelaku::orderBy('created_at', 'desc')->paginate(10);
        return response()->json($pelaku, Response::HTTP_OK);
    }

    /**
     * Simpan pelaku baru
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'kasus_id'               => 'required|exists:kasus,id',
            'nama'                   => 'required|string|max:100',
            'jenis_kelamin'          => 'required|in:Perempuan,Laki-laki',
            'umur'                   => 'required|integer|min:0',
            'hubungan_dengan_korban' => 'required|string|max:100',
        ]);

        $pelaku = Pelaku::create($validated);

        return response()->json([
            'message' => 'Pelaku berhasil ditambahkan',
            'data' => $pelaku
        ], Response::HTTP_CREATED);
    }

    /**
     * Tampilkan detail pelaku
     */
    public function show(Pelaku $pelaku)
    {
        return response()->json($pelaku, Response::HTTP_OK);
    }

    /**
     * Update pelaku
     */
    public function update(Request $request, Pelaku $pelaku)
    {
        $validated = $request->validate([
            'kasus_id'               => 'required|exists:kasus,id',
            'nama'                   => 'required|string|max:100',
            'jenis_kelamin'          => 'required|in:Perempuan,Laki-laki',
            'umur'                   => 'required|integer|min:0',
            'hubungan_dengan_korban' => 'required|string|max:100',
        ]);

        $pelaku->update($validated);

        return response()->json([
            'message' => 'Pelaku berhasil diperbarui',
            'data' => $pelaku
        ], Response::HTTP_OK);
    }

    /**
     * Hapus pelaku
     */
    public function destroy(Pelaku $pelaku)
    {
        $pelaku->delete();

        return response()->json([
            'message' => 'Pelaku berhasil dihapus'
        ], Response::HTTP_OK);
    }
}