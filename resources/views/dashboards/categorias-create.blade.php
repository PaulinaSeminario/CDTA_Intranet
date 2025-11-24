@extends('layouts.gestorbd')

@section('content')

<h1>Agregar Categoría</h1>

<form action="{{ route('categorias.store') }}" method="POST">
    @csrf

    <label>Nombre:</label>
    <input type="text" name="nombre" required class="input"><br>

    <label>Tipo:</label>
    <select name="tipo" required class="input">
        <option value="insumo">Insumo</option>
        <option value="material">Material</option>
    </select><br>

    <label>Descripción:</label>
    <textarea name="descripcion" class="input"></textarea><br>

    <button class="btn btn-add">Guardar</button>
</form>

@endsection


