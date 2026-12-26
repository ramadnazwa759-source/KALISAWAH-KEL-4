<?php

namespace App\Http\Controllers\API\Kelola_landingpage\paket;

use App\Http\Controllers\Controller;
use App\Models\PaketFasilitas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class PaketFasilitasController extends Controller
{
    // Menampilkan semua hubungan paket dan fasilitas
    public function index(Request $request)
    {
        $data = PaketFasilitas::with([
            'paketWisata',
            'fasilitas'
        ])->get();

        if ($request->is('api/*')) {
            return response()->json($data, 200);
        }

        return view(
            'admin.layanan.paket_fasilitas.index',
            compact('data')
        );
    }

    // Menambahkan hubungan paket dan fasilitas
    public function store(Request $request)
    {
        $validated = $request->validate([
            'paket_wisata_id' => [
                'required',
                'integer',
                'exists:paket_wisata,id'
            ],
            'fasilitas_id' => [
                'required',
                'integer',
                Rule::exists('fasilitas', 'id')
                    ->where('tipe_fasilitas', 'paket')
            ],
            'jumlah' => 'required|integer|min:1',
            'keterangan' => 'nullable|string'
        ]);

        $data = DB::transaction(function () use ($validated) {
            return PaketFasilitas::create($validated);
        });

        if ($request->is('api/*')) {
            return response()->json([
                'message' => 'Paket fasilitas berhasil ditambahkan',
                'data' => $data
            ], 201);
        }

        return redirect()
            ->route('admin.paket-fasilitas.index')
            ->with('success', 'Paket fasilitas berhasil ditambahkan!');
    }

    // Menampilkan detail hubungan
    public function show($id)
    {
        $data = PaketFasilitas::with([
            'paketWisata',
            'fasilitas'
        ])->findOrFail($id);

        return response()->json($data, 200);
    }

    // Mengubah hubungan paket dan fasilitas
   public function update(Request $request, $id)
    {
        $paketFasilitas = PaketFasilitas::find($id);

        if (!$paketFasilitas) {
            return response()->json([
                'message' => 'Data tidak ditemukan'
            ], 404);
        }

        $validated = $request->validate([
            'paket_wisata_id' => [
                'required',
                'integer',
                'exists:paket_wisata,id'
            ],
            'fasilitas_id' => [
                'required',
                'integer',
                Rule::exists('fasilitas', 'id')
                    ->where('tipe_fasilitas', 'paket')
            ],
            'jumlah' => 'required|integer|min:1',
            'keterangan' => 'nullable|string'
        ]);

        DB::transaction(function () use ($paketFasilitas, $validated) {
            $paketFasilitas->update($validated);
        });

        if ($request->is('api/*')) {
            return response()->json([
                'message' => 'Paket fasilitas berhasil diperbarui',
                'data' => $paketFasilitas->fresh()
            ], 200);
        }

        return redirect()
            ->route('admin.paket-fasilitas.index')
            ->with('success', 'Paket fasilitas berhasil diupdate!');
    }

    // Menghapus hubungan paket dan fasilitas
    public function destroy(Request $request, $id)
    {
        $paketFasilitas = PaketFasilitas::find($id);

        if (!$paketFasilitas) {
            return response()->json([
                'message' => 'Data tidak ditemukan'
            ], 404);
        }

        $paketFasilitas->delete();

        if ($request->is('api/*')) {
            return response()->json([
                'message' => 'Paket fasilitas berhasil dihapus'
            ], 200);
        }

        return redirect()
            ->route('admin.paket-fasilitas.index')
            ->with('success', 'Paket fasilitas berhasil dihapus!');
    }
}
