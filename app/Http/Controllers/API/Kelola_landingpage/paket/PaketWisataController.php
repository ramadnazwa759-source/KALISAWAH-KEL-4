<?php

namespace App\Http\Controllers\API\Kelola_landingpage\paket;

use App\Http\Controllers\Controller;
use App\Models\PaketWisata;
use Illuminate\Http\Request;
use App\Models\KategoriPaket; // untuk ambil data kategori di dropdown modal

class PaketWisataController extends Controller
{

   public function index(Request $request)
{
    $query = PaketWisata::query();

    // Pencarian berdasarkan nama paket
    if ($request->filled('search')) {
        $query->where(
            'nama_paket',
            'like',
            '%' . $request->search . '%'
        );
    }

    // Filter berdasarkan kategori
    if ($request->filled('kategori') && $request->kategori !== 'all') {
        $query->where('kategori_paket_id', $request->kategori);
    }

    $data = $query->get();

    $categories = KategoriPaket::all();

    if ($request->is('api/*')) {
        return response()->json($data, 200);
    }

    return view(
        'admin.layanan.PaketWisata.index',
        compact('data', 'categories')
    );
}

    public function show($id)
    {
        $paket = PaketWisata::find($id);

        if (!$paket) {
            return response()->json(['message' => 'Data tidak ditemukan'], 404);
        }

        return response()->json($paket, 200);
    }

    // POST
   public function store(Request $request)
{
    $validated = $request->validate([
        'kategori_paket_id' => 'required|exists:kategori_paket,id',
        'nama_paket' => 'required|string',
        'deskripsi' => 'required|string',
        'durasi' => 'required|string',
        'harga' => 'required|numeric|min:0',
        'kapasitas' => 'required|integer|min:1',
        'status' => 'required',
    ]);

    $data = $validated;

    if ($request->hasFile('gambar')) {
        $data['gambar'] = $request->file('gambar')
            ->store('paket_wisata', 'public');
    }

    $paket = PaketWisata::create($data);

    if ($request->is('api/*')) {
        return response()->json([
            'message' => 'Paket berhasil ditambahkan',
            'data' => $paket
        ], 201);
    }

    return redirect()->route('admin.paket-wisata.index')
        ->with('success', 'Paket berhasil ditambah');
}

    // PUT
    public function update(Request $request, $id)
{
    $paket = PaketWisata::find($id);

    if (!$paket) {
        return response()->json([
            'message' => 'Data tidak ditemukan'
        ], 404);
    }

    $validated = $request->validate([
        'kategori_paket_id' => 'required|exists:kategori_paket,id',
        'nama_paket' => 'required|string',
        'deskripsi' => 'required|string',
        'durasi' => 'required|string',
        'harga' => 'required|numeric|min:0',
        'kapasitas' => 'required|integer|min:1',
        'status' => 'required',
    ]);

    $data = $validated;

    if ($request->hasFile('gambar')) {
        $data['gambar'] = $request->file('gambar')
            ->store('paket_wisata', 'public');
    }

    $paket->update($data);

    if ($request->is('api/*')) {
        return response()->json([
            'message' => 'Paket berhasil diperbarui',
            'data' => $paket
        ], 200);
    }

    return redirect()->route('admin.paket-wisata.index')
        ->with('success', 'Paket berhasil diedit');
}

   // DELETE
    public function destroy(Request $request, $id)
    {
        $paket = PaketWisata::find($id);

        if (!$paket) {
            if ($request->is('api/*')) {
                return response()->json([
                    'message' => 'Data tidak ditemukan'
                ], 404);
            }

            return redirect()->route('admin.paket-wisata.index')
                ->with('error', 'Data tidak ditemukan');
        }

        $paket->delete();

        if ($request->is('api/*')) {
            return response()->json([
                'message' => 'Paket berhasil dihapus'
            ], 200);
        }

        return redirect()->route('admin.paket-wisata.index')
            ->with('success', 'Paket berhasil dihapus');
    }
}
