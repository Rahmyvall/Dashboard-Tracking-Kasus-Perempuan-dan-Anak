<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePendampinganRequest;
use App\Http\Requests\UpdatePendampinganRequest;
use App\Http\Resources\PendampinganResource;
use App\Models\Pendampingan;
use Illuminate\Http\Request;

class PendampinganController extends Controller
{
    /**
     * GET /api/pendampingan
     * Query opsional:
     * - page, per_page
     * - kasus_id
     * - petugas_id
     * - jenis_pendampingan
     * - tanggal_from (YYYY-MM-DD)
     * - tanggal_to (YYYY-MM-DD)
     * - q (search catatan)
     */
    public function index(Request $request)
    {
        $perPage = (int) $request->query('per_page', 10);
        $perPage = $perPage > 100 ? 100 : $perPage;

        $query = Pendampingan::query()->with(['kasus', 'petugas']);

        if ($request->filled('kasus_id')) {
            $query->where('kasus_id', $request->kasus_id);
        }

        if ($request->filled('petugas_id')) {
            $query->where('petugas_id', $request->petugas_id);
        }

        if ($request->filled('jenis_pendampingan')) {
            $query->where('jenis_pendampingan', $request->jenis_pendampingan);
        }

        if ($request->filled('tanggal_from')) {
            $query->whereDate('tanggal', '>=', $request->tanggal_from);
        }

        if ($request->filled('tanggal_to')) {
            $query->whereDate('tanggal', '<=', $request->tanggal_to);
        }

        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($sub) use ($q) {
                $sub->where('catatan', 'like', "%{$q}%");
            });
        }

        $data = $query->orderBy('tanggal', 'desc')->paginate($perPage);

        return PendampinganResource::collection($data);
    }

    /**
     * POST /api/pendampingan
     */
    public function store(StorePendampinganRequest $request)
    {
        $pendampingan = Pendampingan::create($request->validated());
        $pendampingan->load(['kasus', 'petugas']);

        return (new PendampinganResource($pendampingan))
            ->response()
            ->setStatusCode(201);
    }

    /**
     * GET /api/pendampingan/{id}
     */
    public function show(Pendampingan $pendampingan)
    {
        $pendampingan->load(['kasus', 'petugas']);
        return new PendampinganResource($pendampingan);
    }

    /**
     * PUT/PATCH /api/pendampingan/{id}
     */
    public function update(UpdatePendampinganRequest $request, Pendampingan $pendampingan)
    {
        $pendampingan->update($request->validated());
        $pendampingan->load(['kasus', 'petugas']);

        return new PendampinganResource($pendampingan);
    }

    /**
     * DELETE /api/pendampingan/{id}
     */
    public function destroy(Pendampingan $pendampingan)
    {
        $pendampingan->delete();

        return response()->json([
            'message' => 'Data pendampingan berhasil dihapus'
        ], 200);
    }

    /**
     * GET /api/pendampingan-meta/jenis
     */
    public function jenisList()
    {
        return response()->json([
            'data' => ['Psikologis', 'Hukum', 'Medis', 'Sosial']
        ]);
    }
}