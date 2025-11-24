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
        font-size: 0.95rem;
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
        background: white;
        outline: none;
    }
    .btn-submit {
        background-color: #223c6a; 
        color: white;
        padding: 12px 25px;
        border-radius: 8px;
        border: none;
        cursor: pointer;
        font-weight: 600;
        box-shadow: 0 4px 6px rgba(34,60,106,0.2);
    }
    .btn-submit:hover {
        background-color: #1a3058;
    }
</style>

<div class="form-card">
    <h1>Agregar Unidad de Medida</h1>

    <form action="{{ route('unidades.store') }}" method="POST">
        @csrf

        <div class="form-group">
            <label>Nombre:</label>
            <input type="text" name="nombre" required class="input-control">
        </div>

        <div class="form-group">
            <label>Abreviación:</label>
            <input type="text" name="abreviacion" required class="input-control">
        </div>

        <div class="form-group">
            <label>Tipo:</label>
            <select name="tipo" class="input-control">
                <option value="masa">Masa</option>
                <option value="volumen">Volumen</option>
                <option value="longitud">Longitud</option>
                <option value="unidad">Unidad</option>
            </select>
        </div>

        <button class="btn-submit">Guardar Unidad</button>
    </form>
</div>

@endsection
