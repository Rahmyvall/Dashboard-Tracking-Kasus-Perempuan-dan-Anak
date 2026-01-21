<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTimelineKasusRequest;
use App\Http\Requests\UpdateTimelineKasusRequest;
use App\Http\Resources\TimelineKasusResource;
use App\Models\TimelineKasus;
use Illuminate\Http\Request;

class TimelineKasusController extends Controller
{
    /**
     * GET /api/timeline-kasus
     * Query:
     * - search=...
     * - kasus_id=...
     * - status_id=...
     * - user_id=...
     * - per_page=10
     * - sort=latest|oldest (by tanggal)
     * - include=kasus,status,user (optional)
     */
    public function index(Request $request)
    {
        $perPage = (int) ($request->get('per_page', 10));
        $perPage = max(1, min($perPage, 100));

        $query = TimelineKasus::query();

        // include relations
        $include = collect(explode(',', (string) $request->get('include')))
            ->map(fn ($s) => trim($s))
            ->filter()
            ->intersect(['kasus', 'status', 'user'])
            ->values()
            ->all();

        if (!empty($include)) {
            $query->with($include);
        }

        // filters
        if ($request->filled('kasus_id')) {
            $query->where('kasus_id', $request->kasus_id);
        }
        if ($request->filled('status_id')) {
            $query->where('status_id', $request->status_id);
        }
        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        // search (di kolom timeline)
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('keterangan', 'like', "%{$search}%")
                  ->orWhere('tanggal', 'like', "%{$search}%")
                  ->orWhere('kasus_id', 'like', "%{$search}%")
                  ->orWhere('status_id', 'like', "%{$search}%")
                  ->orWhere('user_id', 'like', "%{$search}%");
            });
        }

        // sort
        $sort = $request->get('sort', 'latest');
        if ($sort === 'oldest') {
            $query->orderBy('tanggal', 'asc')->orderBy('id', 'asc');
        } else {
            $query->orderBy('tanggal', 'desc')->orderBy('id', 'desc');
        }

        $data = $query->paginate($perPage)->withQueryString();

        return TimelineKasusResource::collection($data);
    }

    /**
     * POST /api/timeline-kasus
     */
    public function store(StoreTimelineKasusRequest $request)
    {
        $payload = $request->validated();

        // user_id otomatis dari auth (kalau pakai sanctum)
        $payload['user_id'] = $request->user()->id;

        // kalau tanggal kosong, biarkan now() (atau biarkan default DB)
        $payload['tanggal'] = $payload['tanggal'] ?? now();

        $timeline = TimelineKasus::create($payload);

        // load relations optional biar response lengkap
        $timeline->load(['kasus', 'status', 'user']);

        return (new TimelineKasusResource($timeline))
            ->response()
            ->setStatusCode(201);
    }

    /**
     * GET /api/timeline-kasus/{id}
     */
    public function show(Request $request, $id)
    {
        $timeline = TimelineKasus::query();

        $include = collect(explode(',', (string) $request->get('include')))
            ->map(fn ($s) => trim($s))
            ->filter()
            ->intersect(['kasus', 'status', 'user'])
            ->values()
            ->all();

        if (!empty($include)) {
            $timeline->with($include);
        }

        $timeline = $timeline->findOrFail($id);

        return new TimelineKasusResource($timeline);
    }

    /**
     * PUT/PATCH /api/timeline-kasus/{id}
     */
    public function update(UpdateTimelineKasusRequest $request, $id)
    {
        $timeline = TimelineKasus::findOrFail($id);

        $payload = $request->validated();

        // Optional: catat user yang update (kalau kamu mau)
        $payload['user_id'] = $request->user()->id;

        $timeline->update($payload);
        $timeline->load(['kasus', 'status', 'user']);

        return new TimelineKasusResource($timeline);
    }

    /**
     * DELETE /api/timeline-kasus/{id}
     */
    public function destroy(Request $request, $id)
    {
        $timeline = TimelineKasus::findOrFail($id);
        $timeline->delete();

        return response()->json([
            'message' => 'Timeline kasus berhasil dihapus',
        ]);
    }
}