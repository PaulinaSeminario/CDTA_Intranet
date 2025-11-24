@extends('layouts.gestorbd')

@section('content')

@include('components.form-styles')


<div class="form-card">
    <h1>Editar Producto</h1>

    <form action="{{ route('productos.update', $producto->producto_id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label>Nombre:</label>
            <input type="text" name="nombre" class="input-control" value="{{ $producto->nombre }}" required>
        </div>

        <div class="form-group">
            <label>Descripción:</label>
            <textarea name="descripcion" class="input-control">{{ $producto->descripcion }}</textarea>
        </div>

        <div class="form-group">
            <label>Unidad:</label>
            <select name="unidad_id" class="input-control">
                @foreach ($unidades as $u)
                    <option value="{{ $u->unidad_id }}" {{ $u->unidad_id == $producto->unidad_id ? 'selected' : '' }}>
                        {{ $u->nombre }} ({{ $u->abreviacion }})
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label>Stock Actual:</label>
            <input type="number" name="stock_actual" class="input-control" value="{{ $producto->stock_actual }}">
        </div>

        <div class="form-group">
            <label>Stock Mínimo:</label>
            <input type="number" name="stock_minimo" class="input-control" value="{{ $producto->stock_minimo }}">
        </div>

        <div class="form-group">
            <label>Estado:</label>
            <select name="estado" class="input-control">
                <option value="1" {{ $producto->estado ? 'selected' : '' }}>Activo</option>
                <option value="0" {{ !$producto->estado ? 'selected' : '' }}>Inactivo</option>
            </select>
        </div>

        <button class="btn-update">Actualizar</button>
    </form>
</div>

@endsection
