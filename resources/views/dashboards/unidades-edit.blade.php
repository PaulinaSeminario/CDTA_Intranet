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
        transition: 0.3s;
    }
    .input-control:focus {
        border-color: #223c6a;
        box-shadow: 0 0 0 3px rgba(34,60,106,0.1);
        outline: none;
    }
    .btn-update {
        background-color: #223c6a; 
        color: white;
        padding: 12px 25px;
        border-radius: 8px;
        border: none;
        cursor: pointer;
        font-weight: 600;
        margin-top: 25px;
    }
</style>

<div class="form-card">
    <h1>Editar Unidad</h1>

    <form action="{{ route('unidades.update', $unidad->unidad_id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label>Nombre:</label>
            <input type="text" name="nombre" value="{{ $unidad->nombre }}" required class="input-control">
        </div>

        <div class="form-group">
            <label>Abreviación:</label>
            <input type="text" name="abreviacion" value="{{ $unidad->abreviacion }}" required class="input-control">
        </div>

        <div class="form-group">
            <label>Tipo:</label>
            <select name="tipo" class="input-control">
                <option value="masa"     {{ $unidad->tipo == 'masa' ? 'selected' : '' }}>Masa</option>
                <option value="volumen"  {{ $unidad->tipo == 'volumen' ? 'selected' : '' }}>Volumen</option>
                <option value="longitud" {{ $unidad->tipo == 'longitud' ? 'selected' : '' }}>Longitud</option>
                <option value="unidad"   {{ $unidad->tipo == 'unidad' ? 'selected' : '' }}>Unidad</option>
            </select>
        </div>

        <div class="form-group">
            <label>Estado:</label>
            <select name="estado" class="input-control">
                <option value="1" {{ $unidad->estado == 1 ? 'selected' : '' }}>Activo</option>
                <option value="0" {{ $unidad->estado == 0 ? 'selected' : '' }}>Inactivo</option>
            </select>
        </div>

        <button class="btn-update">Actualizar Unidad</button>
    </form>
</div>

@endsection
