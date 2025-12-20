<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kelas;

class KelasController extends Controller
{
    public function create(Request $request)
    {
        $kelas = Kelas::create($request->all());
        return response()->json($kelas);
    }

    public function read()
    {
        return response()->json(Kelas::all());
    }

    public function readById($id)
    {
        return response()->json(
            Kelas::findOrFail($id)
        );
    }

    public function update(Request $request, $id)
    {
        $kelas = Kelas::findOrFail($id);
        $kelas->update($request->all());

        return response()->json($kelas);
    }

    public function delete($id)
    {
        Kelas::findOrFail($id)->delete();

        return response()->json([
            'message' => 'Data kelas berhasil dihapus'
        ]);
    }
}
