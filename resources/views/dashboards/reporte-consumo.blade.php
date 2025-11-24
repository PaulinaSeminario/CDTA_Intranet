@extends('layouts.gestorbd')

@section('content')

@include('components.table-styles')

<h1 style="margin-bottom:25px;">📊 Reporte de Consumo</h1>

{{-- ===================================================
     1. SALIDAS REALES DE INSUMOS
====================================================== --}}
<h2>Consumo Real (Movimientos)</h2>

<table>
    <thead>
        <tr>
            <th>Fecha</th>
            <th>Insumo</th>
            <th>Cantidad</th>
            <th>Unidad</th>
            <th>Origen</th>
        </tr>
    </thead>

    <tbody>
        @foreach ($salidas as $s)
        <tr>
            <td>{{ $s->fecha }}</td>
            <td>{{ $s->insumo }}</td>
            <td>{{ $s->cantidad }}</td>
            <td>{{ $s->unidad }}</td>
            <td>{{ $s->origen }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

<br><hr><br>

{{-- ===================================================
     2. CONSUMO TEÓRICO (RECETAS)
====================================================== --}}
<h2>Consumo Teórico por Recetas</h2>

<table>
    <thead>
        <tr>
            <th>Producto</th>
            <th>Insumo</th>
            <th>Cantidad</th>
            <th>Merma (%)</th>
        </tr>
    </thead>

    <tbody>
        @foreach ($recetas as $r)
        <tr>
            <td>{{ $r->producto }}</td>
            <td>{{ $r->insumo }}</td>
            <td>{{ $r->cantidad }}</td>
            <td>{{ $r->merma }}%</td>
        </tr>
        @endforeach
    </tbody>
</table>

@endsection
