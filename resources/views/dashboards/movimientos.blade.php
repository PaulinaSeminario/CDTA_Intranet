@extends('layouts.gestorbd')

@section('content')

@include('components.form-styles')

<style>
    .row-2col {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
        gap: 15px;
    }
</style>

<div class="form-card">
    <h1>Registrar Movimiento de Inventario</h1>

    @if(session('success'))
        <div style="background:#d1fae5; border-radius:8px; padding:10px 15px; margin-bottom:15px;">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('movimientos.store') }}" method="POST">
        @csrf

        <div class="row-2col">
            {{-- Tipo de movimiento --}}
            <div class="form-group">
                <label for="tipo">Tipo de movimiento</label>
                <select id="tipo" name="tipo" class="input-control" required>
                    <option value="entrada">Entrada</option>
                    <option value="salida">Salida</option>
                </select>
            </div>

            {{-- Fecha --}}
            <div class="form-group">
                <label for="fecha">Fecha</label>
                <input id="fecha" type="datetime-local" name="fecha" class="input-control">
            </div>
        </div>

        <div class="row-2col">
            {{-- Tipo de ítem (insumo / producto) --}}
            <div class="form-group">
                <label for="item_tipo">Tipo de ítem</label>
                <select id="item_tipo" name="item_tipo" class="input-control" required>
                    <option value="insumo">Insumo</option>
                    <option value="producto">Producto terminado</option>
                </select>
            </div>

            {{-- Item específico (insumo o producto) --}}
            <div class="form-group">
                <label for="item_id">Ítem</label>
                <select id="item_id" name="item_id" class="input-control" required>
                    {{-- Se llenará con JS según item_tipo --}}
                    @foreach($insumos as $i)
                        <option value="{{ $i->insumo_id }}" data-tipo="insumo">{{ $i->nombre }}</option>
                    @endforeach
                    @foreach($productos as $p)
                        <option value="{{ $p->producto_id }}" data-tipo="producto" style="display:none;">
                            {{ $p->nombre }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="row-2col">
            {{-- Cantidad --}}
            <div class="form-group">
                <label for="cantidad">Cantidad</label>
                <input id="cantidad" type="number" step="0.01" min="0.01" name="cantidad" class="input-control" required>
            </div>

            {{-- Unidad --}}
            <div class="form-group">
                <label for="unidad_id">Unidad</label>
                <select id="unidad_id" name="unidad_id" class="input-control" required>
                    @foreach($unidades as $u)
                        <option value="{{ $u->unidad_id }}">{{ $u->nombre }} ({{ $u->abreviacion }})</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="row-2col">
            {{-- Origen --}}
            <div class="form-group">
                <label for="origen">Origen</label>
                <select id="origen" name="origen" class="input-control" required>
                    <option value="compra">Compra</option>
                    <option value="produccion">Producción</option>
                    <option value="merma">Merma</option>
                    <option value="salida_cliente">Salida a cliente</option>
                    <option value="ajuste">Ajuste</option>
                    <option value="otro">Otro</option>
                </select>
            </div>

            {{-- Proveedor (solo entrada de insumo) --}}
            <div class="form-group" id="grupo_proveedor">
                <label for="proveedor_id">Proveedor (si aplica)</label>
                <select id="proveedor_id" name="proveedor_id" class="input-control">
                    <option value="">-- Sin proveedor --</option>
                    @foreach($proveedores as $prov)
                        <option value="{{ $prov->proveedor_id }}">{{ $prov->nombre }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        {{-- Descripción --}}
        <div class="form-group">
            <label for="descripcion">Descripción / Observaciones</label>
            <textarea id="descripcion" name="descripcion" class="input-control" rows="3"></textarea>
        </div>

        <button type="submit" class="btn-submit">Registrar movimiento</button>
    </form>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const itemTipoSelect = document.getElementById('item_tipo');
        const itemSelect = document.getElementById('item_id');
        const tipoMovimiento = document.getElementById('tipo');
        const grupoProveedor = document.getElementById('grupo_proveedor');

        function filtrarItems() {
            const tipo = itemTipoSelect.value; // insumo / producto
            const options = itemSelect.querySelectorAll('option');

            options.forEach(opt => {
                const tipoOpt = opt.getAttribute('data-tipo');
                if (!tipoOpt) return; // saltar el placeholder o si no tiene data-tipo

                if (tipoOpt === tipo) {
                    opt.style.display = '';
                } else {
                    opt.style.display = 'none';
                }
            });

            // Seleccionar el primer visible
            const visible = Array.from(options).find(o => o.style.display !== 'none');
            if (visible) itemSelect.value = visible.value;
        }

        function toggleProveedor() {
            // Mostrar proveedor solo si: tipo = entrada y item_tipo = insumo
            if (tipoMovimiento.value === 'entrada' && itemTipoSelect.value === 'insumo') {
                grupoProveedor.style.display = '';
            } else {
                grupoProveedor.style.display = 'none';
                document.getElementById('proveedor_id').value = '';
            }
        }

        itemTipoSelect.addEventListener('change', function () {
            filtrarItems();
            toggleProveedor();
        });

        tipoMovimiento.addEventListener('change', toggleProveedor);

        // Inicial
        filtrarItems();
        toggleProveedor();
    });
</script>

@endsection
