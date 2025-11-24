@extends('layouts.gestorbd')

@section('content')

@include('components.table-styles')
@include('components.form-styles')

<h1>Receta de {{ $receta->producto }}</h1>

<div class="form-card">
    <h2>Agregar Ingrediente</h2>

    <form action="{{ route('recetas.addIngredient', $receta->receta_id) }}" method="POST">
        @csrf

        <div class="form-group">
            <label>Insumo</label>
            <select name="insumo_id" class="input-control">
                @foreach($insumos as $i)
                    <option value="{{ $i->insumo_id }}">{{ $i->nombre }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label>Cantidad</label>
            <input type="number" step="0.01" name="cantidad" class="input-control" required>
        </div>

        <div class="form-group">
            <label>Merma (%)</label>
            <input type="number" step="0.01" name="merma" class="input-control" required>
        </div>

        <button class="btn-submit">Agregar</button>
    </form>
</div>

<h2>Ingredientes</h2>

<table>
    <thead>
        <tr>
            <th>Insumo</th>
            <th>Cantidad</th>
            <th>Merma (%)</th>
            <th>Acción</th>
        </tr>
    </thead>

    <tbody>
        @foreach($ingredientes as $ing)
        <tr>
            <td>{{ $ing->insumo }}</td>

            <td>
                <form action="{{ route('recetas.updateIngredient', $ing->detalle_id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <input type="number" step="0.01" name="cantidad" value="{{ $ing->cantidad }}" class="input-control">
            </td>

            <td>
                    <input type="number" step="0.01" name="merma" value="{{ $ing->merma }}" class="input-control">
            </td>

            <td>
                    <button class="btn-edit">Actualizar</button>
                </form>

                <form action="{{ route('recetas.deleteIngredient', $ing->detalle_id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button class="btn-delete" onclick="return confirm('¿Eliminar ingrediente?')">Eliminar</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

@endsection
