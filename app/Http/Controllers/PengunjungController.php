<?php

namespace App\Http\Controllers;

use App\Http\Requests\PengunjungRequest;
use App\Models\Pengunjung;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PengunjungController extends Controller
{
    /**
     * Menampilkan daftar seluruh data pengunjung (READ).
     */
    public function index(Request $request): View
    {
        $query = Pengunjung::query();

        // Search / Filter
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama_pengunjung', 'like', "%{$search}%")
                    ->orWhere('instansi_asal', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $pengunjungs = $query->latest()->paginate(10)->withQueryString();

        $stats = [
            'total'   => Pengunjung::count(),
            'hadir'   => Pengunjung::where('status', 'hadir')->count(),
            'batal'   => Pengunjung::where('status', 'batal')->count(),
            'pending' => Pengunjung::where('status', 'pending')->count(),
        ];

        return view('pengunjung.index', compact('pengunjungs', 'stats'));
    }

    /**
     * Menampilkan form untuk menambah data baru (CREATE - Form).
     */
    public function create(): View
    {
        return view('pengunjung.create');
    }

    /**
     * Menyimpan data pengunjung baru ke database (CREATE - Store).
     */
    public function store(PengunjungRequest $request): RedirectResponse
    {
        Pengunjung::create($request->validated());

        return redirect()
            ->route('pengunjung.index')
            ->with('success', 'Data pengunjung berhasil ditambahkan! 🎉');
    }

    /**
     * Menampilkan detail satu data pengunjung (READ - Detail).
     */
    public function show(Pengunjung $pengunjung): View
    {
        return view('pengunjung.show', compact('pengunjung'));
    }

    /**
     * Menampilkan form edit data pengunjung (UPDATE - Form).
     */
    public function edit(Pengunjung $pengunjung): View
    {
        return view('pengunjung.edit', compact('pengunjung'));
    }

    /**
     * Memperbarui data pengunjung di database (UPDATE - Save).
     */
    public function update(PengunjungRequest $request, Pengunjung $pengunjung): RedirectResponse
    {
        $pengunjung->update($request->validated());

        return redirect()
            ->route('pengunjung.index')
            ->with('success', 'Data pengunjung berhasil diperbarui! ✏️');
    }

    /**
     * Menghapus data pengunjung dari database (DELETE).
     */
    public function destroy(Pengunjung $pengunjung): RedirectResponse
    {
        $pengunjung->delete();

        return redirect()
            ->route('pengunjung.index')
            ->with('success', 'Data pengunjung berhasil dihapus! 🗑️');
    }
}