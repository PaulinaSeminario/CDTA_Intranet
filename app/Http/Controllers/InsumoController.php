<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InsumoController extends Controller
{
    // LISTAR
    public function index()
    {
        $insumos = DB::table('insumos')
            ->join('categorias', 'categorias.categoria_id', '=', 'insumos.categoria_id')
            ->join('unidades_medida', 'unidades_medida.unidad_id', '=', 'insumos.unidad_id')
            ->select(
                'insumos.*',
                'categorias.nombre as categoria_nombre',
                'unidades_medida.nombre as unidad_nombre'
            )
            ->get();

        return view('dashboards.insumos', compact('insumos'));
    }

    // FORMULARIO CREAR
    public function create()
    {
        $categorias = DB::table('categorias')->where('estado', 1)->get();
        $unidades = DB::table('unidades_medida')->where('estado', 1)->get();

        return view('dashboards.insumos-create', compact('categorias', 'unidades'));
    }

    // GUARDAR
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required',
            'categoria_id' => 'required|integer',
            'unidad_id' => 'required|integer',
            'stock_actual' => 'required|numeric',
            'stock_minimo' => 'required|numeric',
        ]);

        DB::table('insumos')->insert([
            'nombre'        => $request->nombre,
            'categoria_id'  => $request->categoria_id,
            'unidad_id'     => $request->unidad_id,
            'stock_actual'  => $request->stock_actual,
            'stock_minimo' => $request->stock_minimo,
            'estado'        => $request->estado ?? 1,
        ]);

        return redirect()->route('insumos.index')->with('success', 'Insumo creado correctamente');
    }

    // FORMULARIO EDITAR
    public function edit($id)
    {
        $insumo = DB::table('insumos')->where('insumo_id', $id)->first();

        $categorias = DB::table('categorias')->where('estado', 1)->get();
        $unidades = DB::table('unidades_medida')->where('estado', 1)->get();

        return view('dashboards.insumos-edit', compact('insumo', 'categorias', 'unidades'));
    }

    // ACTUALIZAR
    public function update(Request $request, $id)
    {
        $request->validate([
            'nombre'        => 'required',
            'categoria_id'  => 'required|integer',
            'unidad_id'     => 'required|integer',
            'stock_actual'  => 'required|numeric',
            'stock_minimo' => 'required|numeric',
        ]);

        DB::table('insumos')->where('insumo_id', $id)->update([
            'nombre'        => $request->nombre,
            'categoria_id'  => $request->categoria_id,
            'unidad_id'     => $request->unidad_id,
            'stock_actual'  => $request->stock_actual,
            'stock_minimo' => $request->stock_minimo,
            'estado'        => $request->estado,
        ]);

        return redirect()->route('insumos.index')->with('success', 'Insumo actualizado correctamente');
    }

    // ELIMINAR
    public function destroy($id)
    {
        DB::table('insumos')->where('insumo_id', $id)->delete();

        return redirect()->route('insumos.index')->with('success', 'Insumo eliminado');
    }
}
