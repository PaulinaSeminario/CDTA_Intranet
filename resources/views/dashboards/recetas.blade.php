@extends('layouts.gestorbd')

@section('content')

@include('components.table-styles')

<div style="display:flex; justify-content:space-between; align-items:center;">
    <h1>Recetas</h1>
</div>

<table>
    <thead>
        <tr>
            <th>Producto</th>
            <th>Descripción</th>
            <th>Estado</th>
            <th style="width:150px;">Acción</th>
        </tr>
    </thead>

    <tbody>
        @foreach($recetas as $receta)
        <tr>
            <td>{{ $receta->producto }}</td>
            <td>{{ $receta->descripcion }}</td>
            <td>{{ $receta->estado ? 'Activa' : 'Inactiva' }}</td>

            <td>
                <a href="{{ route('recetas.edit', $receta->receta_id) }}" class="btn btn-edit">Ver receta</a>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

@endsection
