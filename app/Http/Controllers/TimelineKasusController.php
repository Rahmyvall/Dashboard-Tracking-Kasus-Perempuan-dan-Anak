<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\TimelineKasus;
use App\Models\Kasus;
use App\Models\StatusKasus;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TimelineKasusController extends Controller
{
    /**
     * LIST TIMELINE KASUS + SEARCH + PAGINATION
     */
    public function index(Request $request)
    {
        $query = TimelineKasus::with(['kasus', 'status', 'user'])
            ->orderBy('id', 'desc');

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('id', 'like', "%{$search}%")
                  ->orWhere('keterangan', 'like', "%{$search}%")
                  ->orWhere('tanggal', 'like', "%{$search}%")
                  ->orWhere('kasus_id', 'like', "%{$search}%")
                  ->orWhere('status_id', 'like', "%{$search}%")
                  ->orWhere('user_id', 'like', "%{$search}%");
            });
        }

        if ($request->filled('kasus_id')) {
            $query->where('kasus_id', $request->kasus_id);
        }

        return view('admin.timeline_kasus.index', [
            'title'      => 'Timeline Kasus',
            'timeline'   => $query->paginate(10)->withQueryString(),
            'listKasus'  => Kasus::orderBy('id', 'desc')->get(),
            'listStatus' => StatusKasus::orderBy('id', 'desc')->get(),
        ]);
    }

    /**
     * SIMPAN TIMELINE BARU
     */
    public function store(Request $request)
    {
        $request->validate([
            'kasus_id'   => 'required|integer|exists:kasus,id',
            'status_id'  => 'required|integer|exists:status_kasus,id',
            'keterangan' => 'nullable|string',
            'tanggal'    => 'nullable|date',
        ]);

        TimelineKasus::create([
            'kasus_id'   => $request->kasus_id,
            'status_id'  => $request->status_id,
            'keterangan' => $request->keterangan,
            'tanggal'    => $request->tanggal ?? now(),
            'user_id'    => Auth::id(), // lebih "aman" buat IDE
        ]);

        return redirect()
            ->route('timeline-kasus.index')
            ->with('success', 'Timeline kasus berhasil ditambahkan');
    }

    /**
     * DETAIL TIMELINE
     */
    public function show($id)
    {
        return view('admin.timeline_kasus.show', [
            'title'    => 'Detail Timeline Kasus',
            'timeline' => TimelineKasus::with(['kasus', 'status', 'user'])->findOrFail($id),
        ]);
    }

    /**
     * FORM EDIT TIMELINE
     */
    public function edit($id)
    {
        return view('admin.timeline_kasus.edit', [
            'title'      => 'Edit Timeline Kasus',
            'timeline'   => TimelineKasus::findOrFail($id),
            'listKasus'  => Kasus::orderBy('id', 'desc')->get(),
            'listStatus' => StatusKasus::orderBy('id', 'desc')->get(),
        ]);
    }

    /**
     * UPDATE TIMELINE
     */
    public function update(Request $request, $id)
    {
        $timeline = TimelineKasus::findOrFail($id);

        $request->validate([
            'kasus_id'   => 'required|integer|exists:kasus,id',
            'status_id'  => 'required|integer|exists:status_kasus,id',
            'keterangan' => 'nullable|string',
            'tanggal'    => 'nullable|date',
        ]);

        $timeline->update([
            'kasus_id'   => $request->kasus_id,
            'status_id'  => $request->status_id,
            'keterangan' => $request->keterangan,
            'tanggal'    => $request->tanggal ?? $timeline->tanggal,
            'user_id'    => Auth::id(),
        ]);

        return redirect()
            ->route('timeline-kasus.index')
            ->with('success', 'Timeline kasus berhasil diperbarui');
    }

    /**
     * PRINT DATA TIMELINE
     */
    public function print(Request $request)
    {
        $query = TimelineKasus::with(['kasus', 'status', 'user'])
            ->orderBy('id', 'desc');
    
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
    
        if ($request->filled('kasus_id')) {
            $query->where('kasus_id', $request->kasus_id);
        }
    
        return view('admin.timeline_kasus.print', [
            'title'        => 'Print Timeline Kasus',
            'timelineList' => $query->get(), // <-- INI yang wajib ada
        ]);
    }
    

    /**
     * HAPUS TIMELINE
     */
    public function destroy($id)
    {
        TimelineKasus::findOrFail($id)->delete();

        return redirect()
            ->route('timeline-kasus.index')
            ->with('success', 'Timeline kasus berhasil dihapus');
    }
}