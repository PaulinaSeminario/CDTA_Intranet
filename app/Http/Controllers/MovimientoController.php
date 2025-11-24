<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MovimientoController extends Controller
{
    public function create()
    {
        // Para poder llenar selects
        $insumos = DB::table('insumos')->where('estado', 1)->get();
        $productos = DB::table('productos_terminados')->where('estado', 1)->get();
        $unidades = DB::table('unidades_medida')->where('estado', 1)->get();
        $proveedores = DB::table('proveedores')->where('estado', 1)->get();

        return view('dashboards.movimientos', compact('insumos', 'productos', 'unidades', 'proveedores'));
    }

    public function historial()
{
    $movimientos = DB::table('movimientos_inventario')
        ->leftJoin('insumos', function ($join) {
            $join->on('insumos.insumo_id', '=', 'movimientos_inventario.item_id')
                 ->where('movimientos_inventario.item_tipo', 'insumo');
        })
        ->leftJoin('productos_terminados', function ($join) {
            $join->on('productos_terminados.producto_id', '=', 'movimientos_inventario.item_id')
                 ->where('movimientos_inventario.item_tipo', 'producto');
        })
        ->leftJoin('unidades_medida', 'unidades_medida.unidad_id', '=', 'movimientos_inventario.unidad_id')
        ->select(
            'movimientos_inventario.*',
            'insumos.nombre as insumo_nombre',
            'productos_terminados.nombre as producto_nombre',
            'unidades_medida.abreviacion as unidad_abrev'
        )
        ->orderBy('fecha', 'desc')
        ->get();

    return view('dashboards.historial', compact('movimientos'));
}




    public function store(Request $request)
    {
        $request->validate([
            'tipo'      => 'required|in:entrada,salida',
            'item_tipo' => 'required|in:insumo,producto',
            'item_id'   => 'required|integer',
            'cantidad'  => 'required|numeric|min:0.01',
            'unidad_id' => 'required|integer',
            'origen'    => 'required',
        ]);

        // Insertar en movimientos_inventario
        DB::table('movimientos_inventario')->insert([
            'fecha'       => $request->fecha ?? now(),
            'tipo'        => $request->tipo,
            'origen'      => $request->origen,
            'item_tipo'   => $request->item_tipo,
            'item_id'     => $request->item_id,
            'cantidad'    => $request->cantidad,
            'unidad_id'   => $request->unidad_id,
            'descripcion' => $request->descripcion,
            'estado'      => 1,
            'proveedor_id'=> $request->proveedor_id,
        ]);

        
        

        // 🔜 Lógica futura de actualización de stock:
        // - Si item_tipo = 'insumo' → actualizar tabla insumos
        // - Si item_tipo = 'producto' → actualizar tabla productos_terminados
        // - tipo = 'entrada' suma, 'salida' resta
        //
        // Lo dejamos pendiente porque dijiste que luego verán triggers / lógica.

        return redirect()
            ->route('movimientos.registrar')
            ->with('success', 'Movimiento registrado correctamente.');
    }
}
