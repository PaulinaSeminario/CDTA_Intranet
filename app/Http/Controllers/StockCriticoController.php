<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StockCriticoController extends Controller
{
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
            ->whereColumn('insumos.stock_actual', '<=', 'insumos.stock_minimo')
            ->get();

        return view('dashboards.stock-critico', compact('insumos'));
    }

    public function registrarEntrada(Request $request, $id)
    {
        $request->validate([
            'cantidad' => 'required|numeric|min:1'
        ]);

        // sumar a stock_actual
        DB::table('insumos')->where('insumo_id', $id)->increment('stock_actual', $request->cantidad);

        return back()->with('success', 'Entrada registrada correctamente.');
    }
}
