<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro administrador</title>

    {{-- Bootstrap CSS (si ya lo cargas en tu layout, puedes quitar esto) --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <style>
        body {
            min-height: 100vh;
            margin: 0;
            background: url("{{ asset('img/img_body3.jpg') }}") center center / cover no-repeat fixed;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .auth-overlay {
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.65);
        }

        .auth-card {
            position: relative;
            z-index: 1;
            max-width: 420px;
            width: 100%;
            background: rgba(20, 20, 20, 0.92);
            border-radius: 16px;
            padding: 32px 28px;
            box-shadow: 0 20px 45px rgba(0,0,0,0.8);
            color: #fff;
        }

        .auth-title {
            font-size: 1.4rem;
            font-weight: 700;
        }

        .auth-subtitle {
            font-size: 0.9rem;
            color: #cfcfcf;
        }

        .form-label {
            font-size: 0.85rem;
            font-weight: 600;
            color: #e0e0e0;
        }

        .form-control {
            background-color: #1e1e1e;
            border-color: #3a3a3a;
            color: #fff;
        }

        .form-control:focus {
            border-color: #f0a500;
            box-shadow: 0 0 0 0.2rem rgba(240,165,0,0.35);
        }

        .btn-primary {
            background: #f0a500;
            border-color: #f0a500;
            font-weight: 600;
        }

        .btn-primary:hover {
            background: #ffb733;
            border-color: #ffb733;
        }

        .badge-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 26px;
            height: 26px;
            border-radius: 50%;
            background: #f0a500;
            color: #1b1b1b;
            margin-right: 8px;
        }
    </style>
</head>
<body>
<div class="auth-overlay"></div>

<div class="auth-card">
    <div class="mb-3 text-center">
        <div class="badge-icon">
            <i class="bi bi-shield-lock-fill"></i>
        </div>
        <div class="auth-title">Registro administrador</div>
        <div class="auth-subtitle">
            Crea una cuenta para gestionar el panel de Surtiparty.
        </div>
    </div>

    {{-- Errores de validación --}}
    @if ($errors->any())
        <div class="alert alert-danger py-2">
            <ul class="mb-0 ps-3">
                @foreach ($errors->all() as $error)
                    <li class="small">{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.register.submit') }}">
        @csrf

        <div class="mb-3">
            <label class="form-label">Nombre completo</label>
            <input
                type="text"
                name="name"
                value="{{ old('name') }}"
                class="form-control form-control-sm"
                required
            >
        </div>

        <div class="mb-3">
            <label class="form-label">Correo electrónico</label>
            <input
                type="email"
                name="email"
                value="{{ old('email') }}"
                class="form-control form-control-sm"
                required
            >
        </div>

        <div class="mb-3">
            <label class="form-label">Contraseña</label>
            <input
                type="password"
                name="password"
                class="form-control form-control-sm"
                required
            >
        </div>

        <div class="mb-4">
            <label class="form-label">Confirmar contraseña</label>
            <input
                type="password"
                name="password_confirmation"
                class="form-control form-control-sm"
                required
            >
        </div>

       <div class="d-flex justify-content-between align-items-center mb-3">
            <a href="/" class="text-decoration-none small text-light-50">
               <i class="bi bi-arrow-left"></i> Volver al inicio
            </a>
            <button type="submit" class="btn btn-primary btn-sm px-4">
                Registrar
            </button>
        </div>
    </form>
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

{{-- Bootstrap JS opcional --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
