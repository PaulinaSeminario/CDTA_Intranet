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
    .form-group label { font-weight:600; margin-bottom:8px; display:block; }
    .input-control {
        width: 100%;
        padding: 12px;
        border: 1px solid #ddd;
        border-radius: 8px;
        background:#fafafa;
        transition:0.3s;
    }
    .input-control:focus {
        border-color:#223c6a;
        box-shadow:0 0 0 3px rgba(34,60,106,0.1);
        background:white;
    }
    .btn-update {
        background:#223c6a;
        color:white;
        padding:12px 25px;
        border-radius:8px;
        border:none;
        cursor:pointer;
        font-weight:600;
        margin-top:20px;
    }
</style>

<div class="form-card">
    <h1>Editar Insumo</h1>

    <form action="{{ route('insumos.update', $insumo->insumo_id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label>Nombre:</label>
            <input type="text" name="nombre" value="{{ $insumo->nombre }}" required class="input-control">
        </div>

        <div class="form-group">
            <label>Categoría:</label>
            <select name="categoria_id" class="input-control">
                @foreach ($categorias as $cat)
                    <option value="{{ $cat->categoria_id }}" {{ $insumo->categoria_id == $cat->categoria_id ? 'selected' : '' }}>
                        {{ $cat->nombre }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label>Unidad de Medida:</label>
            <select name="unidad_id" class="input-control">
                @foreach ($unidades as $uni)
                    <option value="{{ $uni->unidad_id }}" {{ $insumo->unidad_id == $uni->unidad_id ? 'selected' : '' }}>
                        {{ $uni->nombre }} ({{ $uni->abreviacion }})
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label>Stock Actual:</label>
            <input type="number" name="stock_actual" value="{{ $insumo->stock_actual }}" class="input-control">
        </div>

        <div class="form-group">
            <label>Stock Crítico:</label>
            <input type="number" name="stock_minimo" value="{{ $insumo->stock_minimo }}" class="input-control">
        </div>

        <div class="form-group">
            <label>Estado:</label>
            <select name="estado" class="input-control">
                <option value="1" {{ $insumo->estado == 1 ? 'selected' : '' }}>Activo</option>
                <option value="0" {{ $insumo->estado == 0 ? 'selected' : '' }}>Inactivo</option>
            </select>
        </div>

        <button class="btn-update">Actualizar Insumo</button>
    </form>
</div>

@endsection
