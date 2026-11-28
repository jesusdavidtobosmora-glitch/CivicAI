{{-- Mensajes que llegan del controlador con ->with('ok' | 'aviso' | 'error', '...') y errores de validación --}}
@if (session('ok'))
    <div class="alert alert-success">{{ session('ok') }}</div>
@endif
@if (session('aviso'))
    <div class="alert alert-warning">{{ session('aviso') }}</div>
@endif
@if (session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif
@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
