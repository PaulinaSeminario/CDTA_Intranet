@extends('layouts.gestorbd')

@section('content')

@include('components.table-styles')

<div style="display:flex; justify-content:space-between; align-items:center;">
    <h1 style="margin:0;">Historial de Movimientos</h1>
</div>

<table>
    <thead>
        <tr>
            <th>Fecha</th>
            <th>Tipo</th>
            <th>Item</th>
            <th>Cantidad</th>
            <th>Unidad</th>
            <th>Origen</th>
            <th>Descripción</th>
        </tr>
    </thead>

    <tbody>

        @forelse ($movimientos as $m)

            <tr>
                <td>{{ date('d/m/Y H:i', strtotime($m->fecha)) }}</td>

                <td>
                    @if ($m->tipo == 'entrada')
                        <span style="color: green; font-weight:600;">Entrada</span>
                    @else
                        <span style="color: red; font-weight:600;">Salida</span>
                    @endif
                </td>

                <td>
                    @if ($m->item_tipo == 'insumo')
                        {{ $m->insumo_nombre }}
                    @else
                        {{ $m->producto_nombre }}
                    @endif
                </td>

                <td>{{ $m->cantidad }}</td>
                <td>{{ $m->unidad_abrev }}</td>
                <td>{{ $m->origen }}</td>

                <td>{{ $m->descripcion ?? '-' }}</td>
            </tr>

        @empty
            <tr>
                <td colspan="7" style="text-align:center; padding:15px;">
                    No hay movimientos registrados.
                </td>
            </tr>
        @endforelse

    </tbody>
</table>

@endsection
