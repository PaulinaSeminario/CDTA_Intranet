@extends('layouts.gestorbd')

@section('content')

<div class="hero-banner">
    <h1>Gestión de Inventario</h1>
</div>

<div class="stats-grid">
    
    <div class="stat-card total">
        <div class="stat-icon-bg">
            <i class="fa-solid fa-box-open"></i>
        </div>
        <div class="stat-info">
            <h3>Total Insumos</h3>
            <p class="number">1,245</p>
        </div>
    </div>

    <div class="stat-card critical">
        <div class="stat-icon-bg">
            <i class="fa-solid fa-triangle-exclamation"></i>
        </div>
        <div class="stat-info">
            <h3>Stock Crítico</h3>
            <p class="number" style="color:#ef4444;">12</p>
        </div>
    </div>

    <div class="stat-card movements">
        <div class="stat-icon-bg">
            <i class="fa-solid fa-exchange-alt"></i>
        </div>
        <div class="stat-info">
            <h3>Movimientos Hoy</h3>
            <p class="number">34</p>
        </div>
    </div>

</div>

@endsection
