@extends('layouts.gestorbd')

@section('content')

@include('components.form-styles')

<div class="form-card">
    <h1>Agregar Producto Terminado</h1>

    <form action="{{ route('productos.store') }}" method="POST">
        @csrf

        <div class="form-group">
            <label>Nombre:</label>
            <input type="text" name="nombre" class="input-control" required>
        </div>

        <div class="form-group">
            <label>Descripción:</label>
            <textarea name="descripcion" class="input-control"></textarea>
        </div>

        <div class="form-group">
            <label>Unidad:</label>
            <select name="unidad_id" class="input-control">
                @foreach ($unidades as $u)
                    <option value="{{ $u->unidad_id }}">
                        {{ $u->nombre }} ({{ $u->abreviacion }})
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label>Stock Actual:</label>
            <input type="number" name="stock_actual" class="input-control" required>
        </div>

        <div class="form-group">
            <label>Stock Mínimo:</label>
            <input type="number" name="stock_minimo" class="input-control" required>
        </div>

        <div class="form-group">
            <label>Estado:</label>
            <select name="estado" class="input-control">
                <option value="1">Activo</option>
                <option value="0">Inactivo</option>
            </select>
        </div>

        <button class="btn-submit">Guardar Producto</button>
    </form>
</div>

@endsection
