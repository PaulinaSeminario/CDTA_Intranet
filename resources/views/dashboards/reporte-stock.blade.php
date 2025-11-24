@extends('layouts.gestorbd')

@section('content')

@include('components.table-styles')

<h1 style="margin-bottom:25px;">📦 Reporte de Stock</h1>

<h2>Insumos</h2>
<table>
    <thead>
        <tr>
            <th>Nombre</th>
            <th>Stock</th>
            <th>Mínimo</th>
            <th>Estado</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($insumos as $i)
        <tr>
            <td>{{ $i->nombre }}</td>
            <td>{{ $i->stock_actual }}</td>
            <td>{{ $i->stock_minimo }}</td>
            <td>
                @if($i->critico)
                    <span style="color:#dc2626; font-weight:bold;">Crítico</span>
                @else
                    <span style="color:#16a34a; font-weight:bold;">OK</span>
                @endif
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

<br><hr><br>

<h2>Productos Terminados</h2>
<table>
    <thead>
        <tr>
            <th>Nombre</th>
            <th>Stock</th>
            <th>Mínimo</th>
            <th>Estado</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($productos as $p)
        <tr>
            <td>{{ $p->nombre }}</td>
            <td>{{ $p->stock_actual }}</td>
            <td>{{ $p->stock_minimo }}</td>
            <td>
                @if($p->critico)
                    <span style="color:#dc2626; font-weight:bold;">Crítico</span>
                @else
                    <span style="color:#16a34a; font-weight:bold;">OK</span>
                @endif
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

@endsection
