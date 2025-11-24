<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RecetaController extends Controller
{
    public function index()
    {
        $recetas = DB::table('recetas')
            ->join('productos_terminados', 'recetas.producto_id', '=', 'productos_terminados.producto_id')
            ->select('recetas.*', 'productos_terminados.nombre as producto')
            ->get();

        return view('dashboards.recetas', compact('recetas'));
    }

    public function edit($id)
    {
        $receta = DB::table('recetas')
            ->join('productos_terminados', 'recetas.producto_id', '=', 'productos_terminados.producto_id')
            ->where('recetas.receta_id', $id)
            ->select('recetas.*', 'productos_terminados.nombre as producto')
            ->first();

        $ingredientes = DB::table('receta_detalle')
            ->join('insumos', 'receta_detalle.insumo_id', '=', 'insumos.insumo_id')
            ->where('receta_detalle.receta_id', $id)
            ->select('receta_detalle.*', 'insumos.nombre as insumo')
            ->get();

        $insumos = DB::table('insumos')->where('estado', 1)->get();

        return view('dashboards.recetas-edit', compact('receta', 'ingredientes', 'insumos'));
    }

    public function addIngredient(Request $request, $id)
    {
        DB::table('receta_detalle')->insert([
            'receta_id' => $id,
            'insumo_id' => $request->insumo_id,
            'cantidad' => $request->cantidad,
            'merma' => $request->merma,
            'estado' => 1,
        ]);

        return back()->with('success', 'Ingrediente agregado correctamente');
    }

    public function updateIngredient(Request $request, $detalle_id)
    {
        DB::table('receta_detalle')->where('detalle_id', $detalle_id)->update([
            'cantidad' => $request->cantidad,
            'merma' => $request->merma,
        ]);

        return back()->with('success', 'Ingrediente actualizado');
    }

    public function deleteIngredient($detalle_id)
    {
        DB::table('receta_detalle')->where('detalle_id', $detalle_id)->delete();

        return back()->with('success', 'Ingrediente eliminado');
    }

    public function createFromProduct($producto_id)
{
    // Verificar si ya tiene receta asociada
    $existe = DB::table('recetas')->where('producto_id', $producto_id)->first();

    if ($existe) {
        return redirect()->route('recetas.edit', $existe->receta_id);
    }

    // Crear receta vacía
    $receta_id = DB::table('recetas')->insertGetId([
        'producto_id' => $producto_id,
        'descripcion' => 'Receta generada automáticamente',
        'estado' => 1
    ]);

    // Redirigir directamente a edición
    return redirect()->route('recetas.edit', $receta_id)
        ->with('success', 'Receta creada correctamente. Ahora puede agregar ingredientes.');
}


}
