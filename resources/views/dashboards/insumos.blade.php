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
        background: #223c6a;
        color: white;
    }
    tr:hover {
        background: #f5f5f5;
    }
    .btn {
        padding: 7px 12px;
        border-radius: 6px;
        color: white;
        text-decoration: none;
        font-size: 0.85rem;
    }
    .btn-add { background: #2563eb; }
    .btn-edit { background: #16a34a; }
    .btn-delete { background: #dc2626; }
</style>

<div style="display: flex; justify-content: space-between; align-items:center;">
    <h1 style="margin:0;">Insumos</h1>
    <a href="{{ route('insumos.create') }}" class="btn btn-add">+ Agregar Insumo</a>
</div>

<table>
    <thead>
        <tr>
            <th>Nombre</th>
            <th>Categoría</th>
            <th>Unidad</th>
            <th>Stock Actual</th>
            <th>Stock Crítico</th>
            <th>Estado</th>
            <th style="width:150px;">Acción</th>
        </tr>
    </thead>

    <tbody>
        @foreach ($insumos as $insumo)
            <tr>
                <td>{{ $insumo->nombre }}</td>
                <td>{{ $insumo->categoria_nombre }}</td>
                <td>{{ $insumo->unidad_nombre }}</td>
                <td>{{ $insumo->stock_actual }}</td>
                <td>{{ $insumo->stock_minimo }}</td>
                <td>{{ $insumo->estado ? 'Activo' : 'Inactivo' }}</td>
                <td>
                    <a href="{{ route('insumos.edit', $insumo->insumo_id) }}" class="btn btn-edit">Editar</a>

                    <form action="{{ route('insumos.destroy', $insumo->insumo_id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-delete" onclick="return confirm('¿Eliminar insumo?')">Eliminar</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>

@endsection
