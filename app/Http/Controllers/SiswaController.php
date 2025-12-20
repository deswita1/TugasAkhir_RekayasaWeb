<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Siswa;

class SiswaController extends Controller
{
    public function create(Request $request)
    {
        return response()->json(
            Siswa::create($request->all())
        );
    }

    public function read()
    {
        return response()->json(
            Siswa::all()
        );
    }

    public function update(Request $request, $id)
    {
        $siswa = Siswa::findOrFail($id);
        $siswa->update($request->all());

        return response()->json($siswa);
    }

    public function delete($id)
    {
        Siswa::findOrFail($id)->delete();
        return response()->json(['message' => 'Data berhasil dihapus']);
    }

    public function show($id)
    {
        return response()->json(
            Siswa::findOrFail($id)
        );
    }
}
