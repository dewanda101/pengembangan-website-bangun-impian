<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Layanan;
use Illuminate\Http\Request;

class LayananController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $layanans = Layanan::latest()->paginate(10);
        return view('admin.layanan.index', compact('layanans'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $colors = [
            'var(--primary)' => 'Biru (Default)',
            'var(--accent)' => 'Orange (Accent)',
            '#9b59b6' => 'Purple',
            '#27ae60' => 'Green',
            '#f39c12' => 'Gold',
            '#16a085' => 'Teal',
        ];
        return view('admin.layanan.create', compact('colors'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'fitur_1' => 'required|string',
            'fitur_2' => 'required|string',
            'fitur_3' => 'required|string',
            'icon_color' => 'nullable|string|max:255',
            'harga_dasar' => 'nullable|numeric|min:0',
            'satuan' => 'nullable|string|max:30',
        ]);

        if (empty($validated['icon_color'])) {
            $validated['icon_color'] = 'var(--primary)';
        }

        Layanan::create($validated);

        return redirect()->route('admin.layanan.index')->with('success', 'Layanan berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(Layanan $layanan)
    {
        return view('admin.layanan.show', compact('layanan'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Layanan $layanan)
    {
        $colors = [
            'var(--primary)' => 'Biru (Default)',
            'var(--accent)' => 'Orange (Accent)',
            '#9b59b6' => 'Purple',
            '#27ae60' => 'Green',
            '#f39c12' => 'Gold',
            '#16a085' => 'Teal',
        ];
        return view('admin.layanan.edit', compact('layanan', 'colors'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Layanan $layanan)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'fitur_1' => 'required|string',
            'fitur_2' => 'required|string',
            'fitur_3' => 'required|string',
            'icon_color' => 'required|string|max:255',
            'harga_dasar' => 'nullable|numeric|min:0',
            'satuan' => 'nullable|string|max:30',
        ]);

        $layanan->update($validated);

        return redirect()->route('admin.layanan.index')->with('success', 'Layanan berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Layanan $layanan)
    {
        $layanan->delete();
        return redirect()->route('admin.layanan.index')->with('success', 'Layanan berhasil dihapus');
    }
}
