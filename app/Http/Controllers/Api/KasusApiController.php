<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\KasusResource;
use App\Models\Kasus;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class KasusApiController extends Controller
{
    /**
     * List semua kasus dengan pagination
     */
    public function index(Request $request)
    {
        $query = Kasus::with(['wilayah', 'jenisKekerasan', 'status', 'createdBy'])
                      ->orderBy('id', 'desc');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('nomor_kasus', 'like', "%{$search}%")
                  ->orWhereHas('wilayah', function($q) use ($search) {
                      $q->where('provinsi', 'like', "%{$search}%")
                        ->orWhere('kabupaten', 'like', "%{$search}%")
                        ->orWhere('kecamatan', 'like', "%{$search}%")
                        ->orWhere('desa', 'like', "%{$search}%");
                  });
        }

        return KasusResource::collection($query->paginate(10));
    }

    /**
     * Detail kasus
     */
    public function show($id)
    {
        $kasus = Kasus::with(['wilayah', 'jenisKekerasan', 'status', 'createdBy'])->findOrFail($id);
        return new KasusResource($kasus);
    }

    /**
     * Simpan kasus baru
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nomor_kasus' => 'required|string|max:50|unique:kasus,nomor_kasus',
            'tanggal_lapor' => 'required|date',
            'wilayah_id' => 'required|exists:wilayah,id',
            'jenis_kekerasan_id' => 'required|exists:jenis_kekerasan,id',
            'status_id' => 'required|exists:status_kasus,id',
            'deskripsi' => 'nullable|string',
            'created_by' => 'required|exists:users,id',
        ]);

        $kasus = Kasus::create($validated);

        return new KasusResource($kasus);
    }

    /**
     * Update kasus
     */
    public function update(Request $request, $id)
    {
        $kasus = Kasus::findOrFail($id);

        $validated = $request->validate([
            'nomor_kasus' => [
                'required','string','max:50',
                Rule::unique('kasus')->ignore($kasus->id)
            ],
            'tanggal_lapor' => 'required|date',
            'wilayah_id' => 'required|exists:wilayah,id',
            'jenis_kekerasan_id' => 'required|exists:jenis_kekerasan,id',
            'status_id' => 'required|exists:status_kasus,id',
            'deskripsi' => 'nullable|string',
            'created_by' => 'required|exists:users,id',
        ]);

        $kasus->update($validated);

        return new KasusResource($kasus);
    }

    /**
     * Hapus kasus
     */
    public function destroy($id)
    {
        $kasus = Kasus::findOrFail($id);
        $kasus->delete();

        return response()->json([
            'message' => 'Kasus berhasil dihapus'
        ]);
    }
}