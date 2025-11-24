<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class ReporteController extends Controller
{

    public function consumo()
{
    // ★ 1. SALIDAS REALES (movimientos de salida de insumos)
    $salidas = DB::table('movimientos_inventario as m')
        ->join('insumos as i', 'i.insumo_id', '=', 'm.item_id')
        ->join('unidades_medida as u', 'u.unidad_id', '=', 'm.unidad_id')
        ->select(
            'm.fecha',
            'i.nombre as insumo',
            'm.cantidad',
            'u.abreviacion as unidad',
            'm.origen'
        )
        ->where('m.item_tipo', 'insumo')
        ->where('m.tipo', 'salida')
        ->orderBy('m.fecha', 'DESC')
        ->get();

    // ★ 2. CONSUMO POR RECETAS (producción teórica)
    $recetas = DB::table('receta_detalle as rd')
        ->join('recetas as r', 'r.receta_id', '=', 'rd.receta_id')
        ->join('productos_terminados as pt', 'pt.producto_id', '=', 'r.producto_id')
        ->join('insumos as i', 'i.insumo_id', '=', 'rd.insumo_id')
        ->select(
            'pt.nombre as producto',
            'rd.insumo_id',
            'i.nombre as insumo',
            'rd.cantidad',
            'rd.merma'
        )
        ->get();

    return view('dashboards.reporte-consumo', compact('salidas', 'recetas'));
}


    public function stock()
    {
        // INSUMOS
        $insumos = DB::table('insumos')
            ->select(
                'insumo_id',
                'nombre',
                'stock_actual',
                'stock_minimo',
                DB::raw('(stock_actual <= stock_minimo) as critico')
            )
            ->where('estado', 1)
            ->get();

        // PRODUCTOS TERMINADOS
        $productos = DB::table('productos_terminados')
            ->select(
                'producto_id',
                'nombre',
                'stock_actual',
                'stock_minimo',
                DB::raw('(stock_actual <= stock_minimo) as critico')
            )
            ->where('estado', 1)
            ->get();

        return view('dashboards.reporte-stock', compact('insumos','productos'));
    }
}
