<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login Admin · SurtiParty</title>

    {{-- Bootstrap --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <style>
        body {
        background: url("{{ asset('img/img_body3.jpg') }}") no-repeat center center fixed;
        background-size: cover;
        transition: background-image 1s ease-in-out;
        }
        .overlay-bg {
            background-color: rgba(0,0,0,0.80);
            min-height: 100vh;
        }
        .login-card {
            background: radial-gradient(circle at top, rgba(255,255,255,0.10), rgba(0,0,0,0.90));
            border-radius: 18px;
            border: 1px solid rgba(255,255,255,0.1);
            box-shadow: 0 18px 40px rgba(0,0,0,0.9);
        }
    </style>
</head>
<body>
<div class="overlay-bg d-flex align-items-center justify-content-center">

    <div class="container" style="max-width: 420px;">
        <div class="login-card p-4 text-light">

            <div class="text-center mb-3">
                <h4 class="fw-bold mb-1">
                    <i class="bi bi-shield-lock-fill text-warning me-1"></i>
                    Login administrador
                </h4>
                <p class="small mb-0">Accede al panel de gestión de SurtiParty.</p>
            </div>

            {{-- Errores --}}
            @if ($errors->any())
                <div class="alert alert-danger py-2">
                    <ul class="mb-0 small">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('admin.login.submit') }}" autocomplete="off">
                @csrf

                <div class="mb-3">
                    <label class="form-label small">Correo</label>
                    <input
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        class="form-control form-control-sm"
                        placeholder="admin@ejemplo.com"
                        required
                    >
                </div>

                <div class="mb-3">
                    <label class="form-label small">Contraseña</label>
                    <input
                        type="password"
                        name="password"
                        class="form-control form-control-sm"
                        placeholder="********"
                        required
                    >
                </div>

                <div class="d-flex justify-content-between align-items-center mb-3">
                    <a href="/" class="text-decoration-none small text-light-50">
                        <i class="bi bi-arrow-left"></i> Volver al inicio
                    </a>
                    <button type="submit" class="btn btn-warning btn-sm px-4">
                        Iniciar sesión
                    </button>
                </div>
            </form>

        </div>
    </div>

</div>

<script>
    // Lista de fondos (rutas relativas desde /public)
    const bgImages = [
        // "{{ asset('img/img_body.jpg') }}",
        // "{{ asset('img/img_body2.jpg') }}",
        "{{ asset('img/img_body3.jpg') }}",
        "{{ asset('img/img_body4.jpg') }}",
        "{{ asset('img/img_body5.jpg') }}",
        "{{ asset('img/img_body6.jpg') }}"
    ];

    let currentBg = 0;

    function changeBackground() {
        document.body.style.backgroundImage = `url('${bgImages[currentBg]}')`;
        currentBg = (currentBg + 1) % bgImages.length;
    }

    // Fondo inicial
    changeBackground();

    // Cambiar cada 8 segundos (ajusta el tiempo si quieres)
    setInterval(changeBackground, 3000);
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
