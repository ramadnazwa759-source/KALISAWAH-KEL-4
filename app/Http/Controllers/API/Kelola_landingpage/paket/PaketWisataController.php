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
        $data = PaketWisata::all();

        // Ambil data kategori untuk dropdown modal
        $categories = KategoriPaket::all();

        // Jika diakses melalui API, tampilkan JSON
        if ($request->is('api/*')) {
            return response()->json($data, 200);
        }

        // Jika diakses melalui web, tampilkan HTML
        return view('admin.layanan.PaketWisata.index', compact('data', 'categories'));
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
        $request->validate([
            'kategori_paket_id' => 'required|exists:kategori_paket,id',
            'nama_paket' => 'required|string',
            'deskripsi' => 'required|string',
            'harga' => 'required|numeric',
            'kapasitas' => 'required|integer',
            'durasi' => 'required|string',
            'status' => 'required|string',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = $request->all();

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('paket_wisata', 'public');
        }

        $paket = PaketWisata::create($data);

        return redirect()->route('admin.paket-wisata.index')->with('success', 'Paket berhasil ditambah');

    }

    // PUT
    public function update(Request $request, $id)
    {
        $paket = PaketWisata::find($id);

        if (!$paket) {
            return response()->json(['message' => 'Data tidak ditemukan'], 404);
        }

        $request->validate([
            'kategori_paket_id' => 'required|exists:kategori_paket,id',
            'nama_paket' => 'required|string',
            'deskripsi' => 'required|string',
            'harga' => 'required|numeric',
            'kapasitas' => 'required|integer',
            'durasi' => 'required|string',
            'status' => 'required|string',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = $request->all();

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('paket_wisata', 'public');
        }

        $paket->update($data);

        return redirect()->route('admin.paket-wisata.index')->with('success', 'Paket berhasil diedit');
    }

    // DELETE
    public function destroy($id)
    {
        $paket = PaketWisata::find($id);

        if (!$paket) {
            return response()->json(['message' => 'Data tidak ditemukan'], 404);
        }

        $paket->delete();

        return redirect()->route('admin.paket-wisata.index')->with('success', 'Paket berhasil dihapus');

    }
}
