<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>SurtiParty - Panel Admin</title>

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
            /* background-color: rgba(0,0,0,0.70); */
            min-height: 100vh;
            color: #fff;
        }
        .hero {
            padding: 4rem 0 2rem 0;
            text-align: center;
        }
        .hero h1, .hero p {
            text-shadow: 0 2px 4px rgba(0,0,0,0.8);
        }

        /* Contenedor de ACCESOS RÁPIDOS un poco más claro */
        .quick-access-wrapper {
            background-color: rgba(0,0,0,0.65);
            border-radius: 18px;
        }

        /* Tarjetas de accesos rápidos mejoradas */
        .admin-card {
            background: rgba(255,255,255,0.18);
            border: 1px solid rgba(255,255,255,0.4);
            color: #ffffff;
            backdrop-filter: blur(8px);
            border-radius: 18px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.6);
            transition: transform .2s, box-shadow .2s, border-color .2s, background .2s;
        }
        .admin-card i {
            color: #ffd54f;
        }
        .admin-card .card-title {
            font-weight: 600;
            font-size: 1.05rem;
        }
        .admin-card .card-text {
            font-size: 0.9rem;
            opacity: 0.9;
        }
        .admin-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 16px 35px rgba(0,0,0,0.8);
            border-color: #ffffff;
            background: rgba(255,255,255,0.25);
        }

        /* Abrir menú al pasar el mouse */
        .dropdown:hover > .dropdown-menu {
            display: block;
            margin-top: 0; /* opcional, para que no se separe del botón */
        }

        /* Altura aproximada del navbar fijo */
        body {
            padding-top: 70px;
            background: url("{{ asset('img/img_body3.jpg') }}") no-repeat center center fixed;
            background-size: cover;
            transition: background-image 1s ease-in-out;
        }


    </style>
</head>
<body>
<div class="overlay-bg">

    {{-- NAVBAR --}}
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
        <div class="container">

            <a class="navbar-brand" href="/admin/panel">SurtiParty Admin</a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse justify-content-end" id="navbarContent">

                {{-- BUSCADOR --}}
                <form class="d-flex me-3" action="{{ route('admin.products.searchNavbar') }}" method="GET">
                    <input class="form-control form-control-sm me-2"
                           type="search"
                           name="q"
                           placeholder="Buscar por descripción o categoría">
                    <button class="btn btn-outline-light btn-sm" type="submit">
                        <i class="bi bi-search"></i>
                    </button>
                </form>

                {{-- CLIENTE --}}
                <div class="dropdown me-3">
                    <button class="btn btn-outline-light btn-sm dropdown-toggle" data-bs-toggle="dropdown">
                        <i class="bi bi-house-door"></i> Ir a Home
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="{{ route('home') }}">Página principal</a></li>
                    </ul>
                </div>

                {{-- ADMIN --}}
                <div class="dropdown">
                    <button class="btn btn-outline-warning btn-sm dropdown-toggle" data-bs-toggle="dropdown">
                        <i class="bi bi-person-badge"></i> Admin
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="/admin/products/create">Crear producto</a></li>
                        <li><a class="dropdown-item" href="/admin/products/productsSearch">Buscar / Modificar / Eliminar</a></li>
                        <li><a class="dropdown-item" href="/admin/products">Todos los productos</a></li>
                        <li><a class="dropdown-item" href="/admin/utilidades">Utilidades</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form method="POST" action="{{ route('admin.auth.logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item">Cerrar sesión</button>
                            </form>
                        </li>
                    </ul>
                </div>

            </div>
        </div>
    </nav>

    {{-- CONTENIDO --}}
    <div class="container mt-4">

        {{-- HERO ADMIN --}}
        <section class="hero">
            <h1 class="display-5 fw-bold">Licores SurtiParty</h1>
            <p class="lead">
                Controla inventario, precios, utilidades y productos destacados de tu licorera.
            </p>
        </section>

        <div class="d-flex justify-content-center mt-2">
            <a href="{{ route('clients.catalogo.index') }}"
            class="btn btn-outline-warning btn-lg">
                Ver catálogo
            </a>
        </div>

        {{-- ACCIONES RÁPIDAS --}}
        <section class="mt-4 quick-access-wrapper p-3">
            <h2 class="h4 mb-3">Accesos rápidos</h2>
            <div class="row g-3">
                <div class="col-6 col-md-3">
                    <a href="/admin/products/create" class="text-decoration-none text-white">
                        <div class="card admin-card h-100">
                            <div class="card-body text-center">
                                <i class="bi bi-plus-circle display-6 mb-2"></i>
                                <h5 class="card-title">Nuevo producto</h5>
                                <p class="card-text small">Registra licores o snacks nuevos.</p>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-6 col-md-3">
                    <a href="/admin/products/productsSearch" class="text-decoration-none text-white">
                        <div class="card admin-card h-100">
                            <div class="card-body text-center">
                                <i class="bi bi-search display-6 mb-2"></i>
                                <h5 class="card-title">Buscar / editar</h5>
                                <p class="card-text small">Consulta y actualiza productos.</p>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-6 col-md-3">
                    <a href="/admin/products" class="text-decoration-none text-white">
                        <div class="card admin-card h-100">
                            <div class="card-body text-center">
                                <i class="bi bi-box-seam display-6 mb-2"></i>
                                <h5 class="card-title">Inventario</h5>
                                <p class="card-text small">Revisa stock y estado de cada ítem.</p>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-6 col-md-3">
                    <a href="/admin/utilidades" class="text-decoration-none text-white">
                        <div class="card admin-card h-100">
                            <div class="card-body text-center">
                                <i class="bi bi-graph-up-arrow display-6 mb-2"></i>
                                <h5 class="card-title">Utilidades</h5>
                                <p class="card-text small">Próximamente: reporte de ganancias.</p>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
        </section>

    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.dropdown').forEach(function (dd) {
            dd.addEventListener('mouseenter', function () {
                dd.classList.add('show');
                dd.querySelector('.dropdown-menu').classList.add('show');
            });
            dd.addEventListener('mouseleave', function () {
                dd.classList.remove('show');
                dd.querySelector('.dropdown-menu').classList.remove('show');
            });
        });
    });
</script>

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

{{-- FOOTER --}}
<footer class="bg-dark text-light mt-5 py-4">
    <div class="container d-flex flex-column flex-md-row justify-content-between">
        <div>
            <h5 class="mb-2">SurtiParty</h5>
            <p class="mb-1">Licores a domicilio en Medellín.</p>
            <p class="mb-0">Carrera XX # XX-XX, Medellín - Antioquia.</p>
        </div>
        <div class="mt-3 mt-md-0">
            <p class="mb-1"><i class="bi bi-telephone"></i> +57 300 000 0000</p>
            <p class="mb-1"><i class="bi bi-whatsapp"></i> WhatsApp 24/7</p>
            <p class="mb-0"><i class="bi bi-envelope"></i> contacto@surtiparty.com</p>
        </div>
        <div class="mt-3 mt-md-0">
            <p class="mb-1">Horario: 5:00 p.m. – 3:00 a.m.</p>
            <p class="mb-0"><i class="bi bi-instagram"></i> @surtiparty</p>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
