@extends('layouts.gestorbd')

@section('content')

<style>
    /* --------------------------------- */
    /* ESTILOS ESPECÍFICOS PARA EL FORMULARIO (REUTILIZADOS) */
    /* --------------------------------- */

    /* Contenedor principal del formulario (La "Card") */
    .form-card { 
        background: #fff; 
        padding: 30px; 
        border-radius: 12px; 
        box-shadow: 0 4px 10px rgba(0,0,0,0.05);
        max-width: 600px; 
        margin: 20px auto; 
    }

    /* Título principal */
    .form-card h1 { 
        font-family: 'Poppins', sans-serif; 
        color: #223c6a; 
        font-size: 1.8rem; 
        margin-bottom: 25px; 
        border-bottom: 2px solid #f3f4f6; 
        padding-bottom: 15px; 
    }

    /* Agrupación de campos */
    .form-group {
        margin-bottom: 20px;
    }

    /* Etiquetas de los campos */
    .form-group label { 
        display: block; 
        margin-bottom: 8px; 
        font-weight: 600; 
        color: #333; 
        font-size: 0.95rem;
    }

    /* Estilo de los Inputs, Select y Textarea */
    .input-control {
        width: 100%;
        padding: 12px;
        border: 1px solid #ddd;
        border-radius: 8px;
        box-sizing: border-box; 
        transition: all 0.3s;
        font-family: 'Roboto', sans-serif;
        font-size: 1rem;
        background-color: #fafafa;
    }
    
    /* Efecto al enfocar (clic) */
    .input-control:focus {
        border-color: #223c6a;
        box-shadow: 0 0 0 3px rgba(34, 60, 106, 0.1);
        background-color: #fff;
        outline: none;
    }
    
    /* Textarea específico */
    textarea.input-control {
        resize: vertical; 
        min-height: 100px;
    }

    /* Botón de Actualizar/Guardar (Usamos el mismo estilo primario) */
    .btn-submit, .btn-update {
        background-color: #223c6a; 
        color: white;
        padding: 12px 25px;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        font-size: 1rem;
        font-weight: 600;
        margin-top: 25px;
        transition: all 0.3s;
        box-shadow: 0 4px 6px rgba(34, 60, 106, 0.2);
    }
    .btn-submit:hover, .btn-update:hover {
        background-color: #1a3058;
        box-shadow: 0 6px 8px rgba(34, 60, 106, 0.3);
    }
</style>


<div class="main-content">
    <div class="form-card">
        <h1>Editar Categoría</h1>

        <form action="{{ route('categorias.update', $categoria->categoria_id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="nombre">Nombre:</label>
                <input type="text" id="nombre" name="nombre" value="{{ $categoria->nombre }}" required class="input-control">
            </div>

            <div class="form-group">
                <label for="tipo">Tipo:</label>
                <select id="tipo" name="tipo" class="input-control">
                    <option value="insumo" {{ $categoria->tipo == 'insumo' ? 'selected' : '' }}>Insumo</option>
                    <option value="material" {{ $categoria->tipo == 'material' ? 'selected' : '' }}>Material</option>
                </select>
            </div>

            <div class="form-group">
                <label for="descripcion">Descripción:</label>
                <textarea id="descripcion" name="descripcion" class="input-control">{{ $categoria->descripcion }}</textarea>
            </div>

            <div class="form-group">
                <label for="estado">Estado:</label>
                <select id="estado" name="estado" class="input-control">
                    <option value="1" {{ $categoria->estado == 1 ? 'selected' : '' }}>Activo</option>
                    <option value="0" {{ $categoria->estado == 0 ? 'selected' : '' }}>Inactivo</option>
                </select>
            </div>

            <button type="submit" class="btn-update">Actualizar Categoría</button>
        </form>
    </div>
</div>
@endsection
