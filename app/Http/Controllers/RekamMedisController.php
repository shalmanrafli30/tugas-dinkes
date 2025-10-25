<?php

namespace App\Http\Controllers;

use App\Models\RekamMedis;
use Illuminate\Http\Request;

class RekamMedisController extends Controller
{
    // Tampilkan semua data
    public function index()
    {
        return response()->json(RekamMedis::all());
    }

    // Tampilkan satu data
    public function show($id)
    {
        $rekam = RekamMedis::find($id);
        if (!$rekam) {
            return response()->json(['message' => 'Data tidak ditemukan'], 404);
        }
        return response()->json($rekam);
    }

    // Cari data berdasarkan NIK
    public function findByNIK($nik)
    {
        $rekam = RekamMedis::where('NIK', $nik)->first();
        if (!$rekam) {
            return response()->json(['message' => 'Data tidak ditemukan'], 404);
        }
        return response()->json($rekam);
    }

    // Tambah data baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'NIK' => 'required',
            'nama' => 'required',
            'golongan_darah' => 'required',
            'no_telp' => 'required',
            'alamat' => 'required',
            'diagnosa' => 'required',
        ]);

        $rekam = RekamMedis::create($validated);
        return response()->json($rekam, 201);
    }

    // Update data
    public function update(Request $request, $id)
    {
        $rekam = RekamMedis::find($id);
        if (!$rekam) {
            return response()->json(['message' => 'Data tidak ditemukan'], 404);
        }

        $rekam->update($request->all());
        return response()->json($rekam);
    }

    // Hapus data
    public function destroy($id)
    {
        $rekam = RekamMedis::find($id);
        if (!$rekam) {
            return response()->json(['message' => 'Data tidak ditemukan'], 404);
        }

        $rekam->delete();
        return response()->json(['message' => 'Data berhasil dihapus']);
    }
}
