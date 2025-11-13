<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\mahasiswas;
use App\Http\Resources\MahasiswaResource;

class MahasiswaController extends Controller
{
    //GET /API/mahasiswa
    public function index()
    {
        $mahasiswas = mahasiswas::all();
        return new MahasiswaResource(true, 'List Data Mahasiswa', $mahasiswas);
    }

    // POST /api/mahasiswa
    public function store(Request $request)
    {
        $validated = $request->validate([
        'npm' => 'required|string|unique:mahasiswas,npm',
        'nama' => 'required|string',
        'tanggal_lahir' => 'required|date',
        ]);

        $mahasiswas = mahasiswas::create($validated);

        return new MahasiswaResource(true, 'Berhasil Ditambahkan', $mahasiswas);
    }

    // GET /api/mahasiswa/{id}
    public function show($id)
    {
        $mahasiswas = mahasiswas::find($id);
        if (!$mahasiswas) {
            return new MahasiswaResource(false, 'Mahasiswa Tidak Ditemukan', $mahasiswas);
        }

        return new MahasiswaResource(true, 'Mahasiswa Ditemukan', $mahasiswas);
    }

    // PUT /api/students/{id}
    public function update(Request $request, $id)
    {
        $mahasiswas = mahasiswas::find($id);
        if (!$mahasiswas) {
            return new MahasiswaResource(false, 'Mahasiswa Tidak Ditemukan', $mahasiswas);
        }

        $validated = $request->validate([
            'npm' => 'sometimes|required|string|unique:mahasiswas,npm,' . $id,
            'nama' => 'sometimes|required|string',
            'tanggal_lahir' => 'sometimes|required|date',
        ]);

        $mahasiswas->update($validated);

        return new MahasiswaResource(true, 'Berhasil Diperbaharui', $mahasiswas);
    }

    // DELETE /api/mahasiswa/{id}
    public function destroy($id){
        $mahasiswas = mahasiswas::find($id);
        if (!$mahasiswas) {
            return new MahasiswaResource(false, 'Mahasiswa Tidak Ditemukan', $mahasiswas);
        }

        $mahasiswas->delete();

        return new MahasiswaResource(true, 'Mahasiswa Dihapus', $mahasiswas);
    }

}
