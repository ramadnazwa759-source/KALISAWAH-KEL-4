<?php

namespace App\Http\Controllers\API\Kelola_fasilitas;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\KategoriFasilitas;

class KategoriFasilitasController extends Controller
{
    public function index(Request $request)
    {
        $data = KategoriFasilitas::all();

        if ($request->is('api/*')) {
            return response()->json($data, 200);
        }

        return view('admin.kelola_fasilitas.kategori', compact('data'));
    }

    public function show($id)
    {
        $data = KategoriFasilitas::find($id);

        if (!$data) {
            return response()->json([
                'message' => 'Data tidak ditemukan'
            ], 404);
        }

        return response()->json($data, 200);
    }

    // Tambah kategori
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_kategori' => 'required|string|max:255'
        ]);

        $data = KategoriFasilitas::create($validated);

        if ($request->is('api/*')) {
            return response()->json([
                'message' => 'Kategori berhasil ditambahkan',
                'data' => $data
            ], 201);
        }

        return redirect()
            ->route('admin.kategori-fasilitas.index')
            ->with('success', 'Kategori berhasil ditambahkan');
    }

    // Update kategori
    public function update(Request $request, $id)
    {
        $data = KategoriFasilitas::find($id);

        if (!$data) {
            return response()->json([
                'message' => 'Data tidak ditemukan'
            ], 404);
        }

        $validated = $request->validate([
            'nama_kategori' => 'required|string|max:255'
        ]);

        $data->update($validated);

        if ($request->is('api/*')) {
            return response()->json([
                'message' => 'Kategori berhasil diperbarui',
                'data' => $data
            ], 200);
        }

        return redirect()
            ->route('admin.kategori-fasilitas.index')
            ->with('success', 'Kategori berhasil diperbarui');
    }

    // Hapus kategori
    public function destroy(Request $request, $id)
    {
        $data = KategoriFasilitas::find($id);

        if (!$data) {
            return response()->json([
                'message' => 'Data tidak ditemukan'
            ], 404);
        }

        $data->delete();

        if ($request->is('api/*')) {
            return response()->json([
                'message' => 'Kategori berhasil dihapus'
            ], 200);
        }

        return redirect()
            ->route('admin.kategori-fasilitas.index')
            ->with('success', 'Kategori berhasil dihapus');
    }
}
