<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CategoriaController extends Controller
{
    public function index()
    {
        $categorias = DB::table('categorias')->get();
        return view('dashboards.categorias', compact('categorias'));
    }

    public function create()
    {
        return view('dashboards.categorias-create');
    }

    public function store(Request $request)
    {
        DB::table('categorias')->insert([
            'nombre' => $request->nombre,
            'tipo' => $request->tipo,
            'descripcion' => $request->descripcion,
            'estado' => 1
        ]);

        return redirect()->route('categorias.index')->with('success', 'Categoría agregada');
    }

    public function edit($id)
    {
        $categoria = DB::table('categorias')->where('categoria_id', $id)->first();
        return view('dashboards.categorias-edit', compact('categoria'));
    }

    public function update(Request $request, $id)
    {
        DB::table('categorias')->where('categoria_id', $id)->update([
            'nombre' => $request->nombre,
            'tipo' => $request->tipo,
            'descripcion' => $request->descripcion,
            'estado' => $request->estado
        ]);

        return redirect()->route('categorias.index')->with('success', 'Categoría actualizada');
    }

    public function destroy($id)
    {
        DB::table('categorias')->where('categoria_id', $id)->delete();

        return redirect()->route('categorias.index')->with('success', 'Categoría eliminada');
    }
}
