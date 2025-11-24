@extends('layouts.gestorbd')

@section('content')

<style>
    .form-card { 
        background: #fff; 
        padding: 30px; 
        border-radius: 12px; 
        box-shadow: 0 4px 10px rgba(0,0,0,0.05);
        max-width: 600px; 
        margin: 20px auto; 
    }
    .form-card h1 { 
        font-family: 'Poppins', sans-serif; 
        color: #223c6a; 
        font-size: 1.8rem; 
        margin-bottom: 25px; 
        border-bottom: 2px solid #f3f4f6; 
        padding-bottom: 15px; 
    }
    .form-group { margin-bottom: 20px; }
    .form-group label { 
        display: block; 
        margin-bottom: 8px; 
        font-weight: 600; 
        color: #333; 
    }
    .input-control {
        width: 100%;
        padding: 12px;
        border: 1px solid #ddd;
        border-radius: 8px;
        background-color: #fafafa;
        font-size: 1rem;
        transition: 0.3s;
    }
    .input-control:focus {
        border-color: #223c6a;
        box-shadow: 0 0 0 3px rgba(34,60,106,0.1);
        background:white;
        outline:none;
    }
    .btn-submit {
        background-color: #223c6a;
        color: white;
        padding: 12px 25px;
        border-radius: 8px;
        border: none;
        cursor: pointer;
        font-weight: 600;
        margin-top: 20px;
    }
</style>

<div class="form-card">
    <h1>Agregar Insumo</h1>

    <form action="{{ route('insumos.store') }}" method="POST">
        @csrf

        <div class="form-group">
            <label>Nombre del Insumo:</label>
            <input type="text" name="nombre" required class="input-control">
        </div>

        <div class="form-group">
            <label>Categoría:</label>
            <select name="categoria_id" class="input-control">
                @foreach ($categorias as $cat)
                    <option value="{{ $cat->categoria_id }}">{{ $cat->nombre }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label>Unidad de Medida:</label>
            <select name="unidad_id" class="input-control">
                @foreach ($unidades as $uni)
                    <option value="{{ $uni->unidad_id }}">{{ $uni->nombre }} ({{ $uni->abreviacion }})</option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label>Stock Actual:</label>
            <input type="number" name="stock_actual" required class="input-control">
        </div>

        <div class="form-group">
            <label>Stock Crítico:</label>
            <input type="number" name="stock_minimo" required class="input-control">
        </div>

        <div class="form-group">
            <label>Estado:</label>
            <select name="estado" class="input-control">
                <option value="1">Activo</option>
                <option value="0">Inactivo</option>
            </select>
        </div>

        <button class="btn-submit">Guardar Insumo</button>
    </form>
</div>

@endsection
