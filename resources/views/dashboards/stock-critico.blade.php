@extends('layouts.gestorbd')

@section('content')

<style>
    table {
        width: 100%;
        border-collapse: collapse;
        background: white;
        border-radius: 8px;
        overflow: hidden;
        margin-top: 20px;
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }
    th, td {
        padding: 12px;
        border-bottom: 1px solid #ddd;
        text-align: left;
    }
    th {
        background: #dc2626;
        color: white;
    }
    tr:hover { background: #fcecec; }

    .btn {
        padding: 7px 12px;
        border-radius: 6px;
        color: white;
        text-decoration: none;
        font-size: 0.85rem;
    }
    .btn-add { background: #2563eb; }
    .btn-alert { background: #dc2626; }
    .btn-entry { background: #16a34a; }
</style>

<h1 style="margin-top:0;">Stock Crítico</h1>

<p style="font-size: 1.1rem; color:#555;">
    Estos insumos tienen stock igual o por debajo del mínimo.
</p>

@if (session('success'))
    <div style="background:#d1fae5; padding:10px; border-radius:5px; margin-bottom:15px;">
        {{ session('success') }}
    </div>
@endif

<table>
    <thead>
        <tr>
            <th>Insumo</th>
            <th>Categoría</th>
            <th>Unidad</th>
            <th>Stock Actual</th>
            <th>Stock Mínimo</th>
            <th style="width:200px;">Registrar Entrada</th>
        </tr>
    </thead>

    <tbody>
        @forelse ($insumos as $insumo)
            <tr>
                <td>{{ $insumo->nombre }}</td>
                <td>{{ $insumo->categoria_nombre }}</td>
                <td>{{ $insumo->unidad_nombre }}</td>
                <td>{{ $insumo->stock_actual }}</td>
                <td style="color:#dc2626; font-weight:bold;">{{ $insumo->stock_minimo }}</td>

                <td>
                    <form action="{{ route('stock.critico.entrada', $insumo->insumo_id) }}" method="POST" style="display:flex; gap:5px;">
                        @csrf
                        <input type="number" name="cantidad" min="1" required 
                            style="padding:8px; width:80px; border-radius:6px; border:1px solid #ccc;">

                        <button class="btn btn-entry">Agregar</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6" style="text-align:center; padding:20px; color:#777;">
                    No hay insumos en stock crítico 🎉
                </td>
            </tr>
        @endforelse
    </tbody>
</table>

@endsection
