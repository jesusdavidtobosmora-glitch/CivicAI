{{-- Tarjeta de color con un número. Uso: @include('partials.kpi', ['titulo' => '...', 'valor' => 5, 'color' => 'danger', 'icono' => 'fa-inbox']) --}}
<div class="col-xl-3 col-md-6">
    <div class="card bg-{{ $color }} text-white mb-4">
        <div class="card-body d-flex justify-content-between align-items-center">
            <div>
                <div class="small">{{ $titulo }}</div>
                <div class="fs-3 fw-bold">{{ $valor }}</div>
            </div>
            <i class="fas {{ $icono }} fa-2x opacity-50"></i>
        </div>
    </div>
</div>
