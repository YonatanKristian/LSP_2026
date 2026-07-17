<?php

namespace App\Http\Controllers;

use App\Models\Lokasi;
use App\Http\Requests\LokasiFormRequest;
use Illuminate\Http\Request;

class LokasiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Lokasi::withCount('events');

        // Search by name, city, or province
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama_lokasi', 'like', "%{$search}%")
                  ->orWhere('kota', 'like', "%{$search}%")
                  ->orWhere('provinsi', 'like', "%{$search}%")
                  ->orWhere('alamat', 'like', "%{$search}%");
            });
        }

        // Filter by city
        if ($request->filled('kota')) {
            $query->where('kota', $request->kota);
        }

        // Sorting
        $sort = $request->get('sort', 'asc');
        $lokasis = $query
            ->orderBy('nama_lokasi', $sort)
            ->paginate(10)
            ->withQueryString();

        // Get unique cities for filter
        $cities = Lokasi::select('kota')->distinct()->orderBy('kota')->pluck('kota');

        return view('pages.admin.lokasis.index', compact('lokasis', 'cities'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pages.admin.lokasis.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(LokasiFormRequest $request)
    {
        Lokasi::create($request->validated());

        return redirect()
            ->route('admin.lokasis.index')
            ->with('success', 'Lokasi berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Lokasi $lokasi)
    {
        $lokasi->load('events.kategori');
        $isUsed = $lokasi->isUsed();

        return view('pages.admin.lokasis.show', compact('lokasi', 'isUsed'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Lokasi $lokasi)
    {
        $isUsed = $lokasi->isUsed();
        return view('pages.admin.lokasis.edit', compact('lokasi', 'isUsed'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(LokasiFormRequest $request, Lokasi $lokasi)
    {
        $lokasi->update($request->validated());

        return redirect()
            ->route('admin.lokasis.index')
            ->with('success', 'Lokasi berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Lokasi $lokasi)
    {
        if ($lokasi->isUsed()) {
            return back()->with('error', 'Lokasi tidak dapat dihapus karena masih digunakan oleh event.');
        }

        $lokasi->delete();

        return redirect()
            ->route('admin.lokasis.index')
            ->with('success', 'Lokasi berhasil dihapus.');
    }

    /**
     * Bulk destroy selected locations.
     */
    public function bulkDestroy(Request $request)
    {
        $ids = $request->input('ids', []);

        if (empty($ids)) {
            return back()->with('error', 'Tidak ada lokasi yang dipilih.');
        }

        $lokasis  = Lokasi::whereIn('id', $ids)->get();
        $skipped  = 0;
        $deleted  = 0;

        foreach ($lokasis as $lokasi) {
            if ($lokasi->isUsed()) {
                $skipped++;
                continue;
            }

            $lokasi->delete();
            $deleted++;
        }

        if ($deleted === 0) {
            return back()->with('error', 'Semua lokasi yang dipilih masih digunakan oleh event dan tidak dapat dihapus.');
        }

        $message = "{$deleted} lokasi berhasil dihapus.";
        if ($skipped > 0) {
            $message .= " {$skipped} lokasi dilewati karena masih digunakan oleh event.";
        }

        return redirect()
            ->route('admin.lokasis.index')
            ->with('success', $message);
    }
}
