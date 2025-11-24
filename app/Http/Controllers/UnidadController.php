<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UnidadController extends Controller
{
    public function index()
    {
        $unidades = DB::table('unidades_medida')->get();
        return view('dashboards.unidades', compact('unidades'));
    }

    public function create()
    {
        return view('dashboards.unidades-create');
    }

    public function store(Request $request)
    {
        DB::table('unidades_medida')->insert([
            'nombre' => $request->nombre,
            'abreviacion' => $request->abreviacion,
            'tipo' => $request->tipo,
            'estado' => 1
        ]);

        return redirect()->route('unidades.index')->with('success', 'Unidad creada correctamente');
    }

    public function edit($id)
    {
        $unidad = DB::table('unidades_medida')->where('unidad_id', $id)->first();
        return view('dashboards.unidades-edit', compact('unidad'));
    }

    public function update(Request $request, $id)
    {
        DB::table('unidades_medida')->where('unidad_id', $id)->update([
            'nombre' => $request->nombre,
            'abreviacion' => $request->abreviacion,
            'tipo' => $request->tipo,
            'estado' => $request->estado
        ]);

        return redirect()->route('unidades.index')->with('success', 'Unidad actualizada');
    }

    public function destroy($id)
    {
        DB::table('unidades_medida')->where('unidad_id', $id)->delete();
        return redirect()->route('unidades.index')->with('success', 'Unidad eliminada');
    }
}
