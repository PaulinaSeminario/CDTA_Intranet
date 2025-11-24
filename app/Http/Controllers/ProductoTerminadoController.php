<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductoTerminadoController extends Controller
{
    // LISTAR PRODUCTOS
    public function index()
{
    $productos = DB::table('productos_terminados')
        ->leftJoin('recetas', 'recetas.producto_id', '=', 'productos_terminados.producto_id')
        ->join('unidades_medida', 'unidades_medida.unidad_id', '=', 'productos_terminados.unidad_id')
        ->select(
            'productos_terminados.*',
            'unidades_medida.nombre as unidad_nombre',
            'unidades_medida.abreviacion as unidad_abreviacion',
            'recetas.receta_id'
        )
        ->get();

    return view('dashboards.productos', compact('productos'));
}


    // FORMULARIO CREAR
    public function create()
    {
        $unidades = DB::table('unidades_medida')->where('estado', 1)->get();
        return view('dashboards.productos-create', compact('unidades'));
    }

    // GUARDAR PRODUCTO
    public function store(Request $request)
    {
        $request->validate([
            'nombre'        => 'required',
            'unidad_id'     => 'required|integer',
            'stock_actual'  => 'required|numeric',
            'stock_minimo'  => 'required|numeric',
        ]);

        DB::table('productos_terminados')->insert([
            'nombre'        => $request->nombre,
            'descripcion'   => $request->descripcion,
            'unidad_id'     => $request->unidad_id,
            'stock_actual'  => $request->stock_actual,
            'stock_minimo'  => $request->stock_minimo,
            'estado'        => $request->estado ?? 1,
        ]);

        return redirect()->route('productos.index')->with('success', 'Producto creado correctamente');
    }

    // FORMULARIO EDITAR
    public function edit($id)
    {
        $producto = DB::table('productos_terminados')->where('producto_id', $id)->first();
        $unidades = DB::table('unidades_medida')->where('estado', 1)->get();

        return view('dashboards.productos-edit', compact('producto', 'unidades'));
    }

    // ACTUALIZAR PRODUCTO
    public function update(Request $request, $id)
    {
        $request->validate([
            'nombre'        => 'required',
            'unidad_id'     => 'required|integer',
            'stock_actual'  => 'required|numeric',
            'stock_minimo'  => 'required|numeric',
        ]);

        DB::table('productos_terminados')
            ->where('producto_id', $id)
            ->update([
                'nombre'        => $request->nombre,
                'descripcion'   => $request->descripcion,
                'unidad_id'     => $request->unidad_id,
                'stock_actual'  => $request->stock_actual,
                'stock_minimo'  => $request->stock_minimo,
                'estado'        => $request->estado,
            ]);

        return redirect()->route('productos.index')->with('success', 'Producto actualizado');
    }

    // ELIMINAR PRODUCTO
    public function destroy($id)
    {
        DB::table('productos_terminados')->where('producto_id', $id)->delete();

        return redirect()->route('productos.index')->with('success', 'Producto eliminado');
    }
}
