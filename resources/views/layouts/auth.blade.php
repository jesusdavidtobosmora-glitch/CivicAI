{{-- PLANTILLA de las páginas sin sesión (login y registro) --}}
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('titulo') - CivicAI</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
    <link href="{{ asset('assets/css/styles.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/civicai.css') }}" rel="stylesheet">
</head>
<body class="bg-primary">
<div id="layoutAuthentication">
    <div id="layoutAuthentication_content">
        <main>
            <div class="container">
                <div class="row justify-content-center">
                    <div class="@yield('ancho', 'col-lg-5')">
                        <div class="card shadow-lg border-0 rounded-lg mt-5">
                            <div class="card-header"><h3 class="text-center font-weight-light my-4">@yield('titulo')</h3></div>
                            <div class="card-body">
                                @include('partials.mensajes')
                                @yield('contenido')
                            </div>
                            <div class="card-footer text-center py-3">
                                <div class="small">@yield('pie')</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
    <div id="layoutAuthentication_footer">
        <footer class="py-4 bg-light mt-auto">
            <div class="container-fluid px-4"><div class="small text-muted">Copyright &copy; CivicAI {{ date('Y') }}</div></div>
        </footer>
    </div>
</div>
@stack('scripts')
</body>
</html>
