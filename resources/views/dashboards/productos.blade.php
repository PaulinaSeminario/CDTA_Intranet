@extends('layouts.gestorbd')

@section('content')

{{-- Estilos globales de tablas --}}
@include('components.table-styles')

<div style="display:flex; justify-content:space-between; align-items:center;">
    <h1 style="margin:0;">Productos Terminados</h1>
    <a href="{{ route('productos.create') }}" class="btn btn-add">+ Agregar Producto</a>
</div>

<table>
    <thead>
        <tr>
            <th>Nombre</th>
            <th>Unidad</th>
            <th>Stock</th>
            <th>Mínimo</th>
            <th>Estado</th>
            <th style="width:200px;">Acción</th>
        </tr>
    </thead>

    <tbody>

        @foreach ($productos as $p)
            <tr>
                <td>{{ $p->nombre }}</td>
                <td>{{ $p->unidad_nombre }} ({{ $p->unidad_abreviacion }})</td>
                <td>{{ $p->stock_actual }}</td>
                <td>{{ $p->stock_minimo }}</td>
                <td>{{ $p->estado ? 'Activo' : 'Inactivo' }}</td>

                <td>

                    {{-- BOTÓN VER RECETA (CORREGIDO) --}}
                    @if ($p->receta_id)
                        <a href="{{ route('recetas.edit', $p->receta_id) }}" class="btn btn-edit">
                            Ver receta
                        </a>
                    @else
                        <span style="color:#999;">Sin receta</span>
                    @endif
                    
                    @if (!$p->receta_id)
                        <a href="{{ route('recetas.create.fromProduct', $p->producto_id) }}" class="btn btn-add" style="background:#9333ea;">
                            Crear receta
                        </a>
                    @endif


                    {{-- Botón editar --}}
                    <a href="{{ route('productos.edit', $p->producto_id) }}" class="btn btn-edit">
                        Editar
                    </a>

                    {{-- Botón eliminar --}}
                    <form action="{{ route('productos.destroy', $p->producto_id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button onclick="return confirm('¿Eliminar producto?')" class="btn btn-delete">Eliminar</button>
                    </form>

                </td>

            </tr>
        @endforeach

    </tbody>
</table>

@endsection
