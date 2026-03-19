<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Lote;
use Illuminate\Http\Request;

class LoteController extends Controller
{
    public function index()
    {
        $lotes = Lote::all();
        return response()->json(['success' => true, 'data' => $lotes, 'message' => 'Lotes obtenidos', 'errors' => null]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'codigo' => 'required|string|unique:lotes',
            'nombre' => 'required|string',
            'proyecto' => 'required|string',
            'valor_total' => 'required|numeric|min:0',
            'estado' => 'required|in:disponible,vendido,reservado',
        ]);

        $lote = Lote::create($request->all());
        return response()->json(['success' => true, 'data' => $lote, 'message' => 'Lote creado', 'errors' => null], 201);
    }

    public function show($id)
    {
        $lote = Lote::findOrFail($id);
        return response()->json(['success' => true, 'data' => $lote, 'message' => 'Lote obtenido', 'errors' => null]);
    }

    public function update(Request $request, $id)
    {
        $lote = Lote::findOrFail($id);
        $request->validate([
            'codigo' => 'sometimes|string|unique:lotes,codigo,' . $id,
            'estado' => 'sometimes|in:disponible,vendido,reservado',
        ]);
        $lote->update($request->all());
        return response()->json(['success' => true, 'data' => $lote, 'message' => 'Lote actualizado', 'errors' => null]);
    }

    public function destroy($id)
    {
        $lote = Lote::findOrFail($id);
        $lote->delete();
        return response()->json(['success' => true, 'data' => null, 'message' => 'Lote eliminado', 'errors' => null]);
    }
}
