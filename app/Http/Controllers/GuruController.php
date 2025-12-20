<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Guru;

class GuruController extends Controller
{
    public function create(Request $request)
    {
        $guru = Guru::create($request->all());
        return response()->json($guru);
    }

    public function read()
    {
        return response()->json(Guru::all());
    }

    public function readById($id)
    {
        $guru = Guru::findOrFail($id);
        return response()->json($guru);
    }

    public function update(Request $request, $id)
    {
        $guru = Guru::findOrFail($id);
        $guru->update($request->all());
        return response()->json($guru);
    }

    public function delete($id)
    {
        Guru::findOrFail($id)->delete();
        return response()->json([
            'message' => 'Data guru berhasil dihapus'
        ]);
    }
}