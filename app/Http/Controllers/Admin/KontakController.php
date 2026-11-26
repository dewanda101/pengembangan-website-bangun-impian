<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kontak;
use Illuminate\Http\Request;

class KontakController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $kontaks = Kontak::latest()->paginate(10);
        return view('admin.kontak.index', compact('kontaks'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.kontak.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'telepon' => 'required|string|max:20',
            'jenis_proyek' => 'required|string|max:255',
            'pesan' => 'required|string',
        ]);

        Kontak::create($validated);

        if ($request->routeIs('admin.kontak.store') || ($request->user() && $request->user()->is_admin)) {
            return redirect()->route('admin.kontak.index')->with('success', 'Kontak berhasil ditambahkan');
        }

        // Redirect user to thank you page
        return redirect()->route('kontak.terima-kasih');
    }

    /**
     * Display the specified resource.
     */
    public function show(Kontak $kontak)
    {
        return view('admin.kontak.show', compact('kontak'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Kontak $kontak)
    {
        return view('admin.kontak.edit', compact('kontak'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Kontak $kontak)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'telepon' => 'required|string|max:20',
            'jenis_proyek' => 'required|string|max:255',
            'pesan' => 'required|string',
            'status' => 'required|string',
        ]);

        $kontak->update($validated);

        return redirect()->route('admin.kontak.index')->with('success', 'Pesan kontak berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Kontak $kontak)
    {
        $kontak->delete();
        return redirect()->route('admin.kontak.index')->with('success', 'Pesan kontak berhasil dihapus');
    }

    /**
     * Export contacts data to CSV.
     */
    public function exportCsv()
    {
        $kontaks = Kontak::latest()->get();
        $fileName = 'kontak-bangunimpian-' . date('Y-m-d-His') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$fileName}\"",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        $columns = ['ID', 'Nama', 'Email', 'Telepon', 'Jenis Proyek', 'Status', 'Pesan', 'Tanggal Masuk'];

        $callback = function () use ($kontaks, $columns) {
            $file = fopen('php://output', 'w');
            // Write UTF-8 BOM for Microsoft Excel compatibility
            fputs($file, "\xEF\xBB\xBF");
            fputcsv($file, $columns);

            foreach ($kontaks as $k) {
                fputcsv($file, [
                    $k->id,
                    $k->nama,
                    $k->email,
                    $k->telepon,
                    $k->jenis_proyek,
                    $k->status,
                    $k->pesan,
                    $k->created_at->format('Y-m-d H:i:s'),
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
