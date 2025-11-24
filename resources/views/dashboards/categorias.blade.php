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
    <h1 style="margin:0;">Categorías</h1>
    <a href="{{ route('categorias.create') }}" class="btn btn-add">+ Agregar Categoría</a>
    
</div>

<table>
    <thead>
        <tr>
            <th>Nombre</th>
            <th>Tipo</th>
            <th>Descripción</th>
            <th>Estado</th>
            <th style="width:150px;">Acción</th>
        </tr>
    </thead>

    <tbody>
        @foreach ($categorias as $categoria)
            <tr>
                <td>{{ $categoria->nombre }}</td>
                <td>{{ ucfirst($categoria->tipo) }}</td>
                <td>{{ $categoria->descripcion }}</td>
                <td>{{ $categoria->estado ? 'Activo' : 'Inactivo' }}</td>
                <td>
                    <a href="{{ route('categorias.edit', $categoria->categoria_id) }}" class="btn btn-edit">Editar</a>
                    <form action="{{ route('categorias.destroy', $categoria->categoria_id) }}" method="POST" style="display:inline;">
    @csrf
    @method('DELETE')
    <button class="btn btn-delete" onclick="return confirm('¿Eliminar categoría?')">Eliminar</button>
</form>

                </td>
            </tr>
        @endforeach
    </tbody>
</table>

@endsection
