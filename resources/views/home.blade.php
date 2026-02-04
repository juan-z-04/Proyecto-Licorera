<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>SurtiParty - Licores a domicilio</title>

    {{-- Bootstrap --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <style>
    /* Altura aproximada del navbar fijo */
    body {
    padding-top: 70px;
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

    /* Dropdown al pasar el mouse */
    .navbar .dropdown:hover > .dropdown-menu,
    .dropdown:hover > .dropdown-menu {
        display: block !important;
        margin-top: 0;
    }

    .productos-scroll {
    display: flex;
    gap: 1rem;
    overflow-x: auto;
    overflow-y: hidden;
    padding-bottom: 1rem;
    scroll-behavior: smooth;
    }
    .productos-wrapper {
    display: flex;
    align-items: center;
    gap: .5rem;
    }
    .productos-scroll {
        display: flex;
        gap: 1rem;
        overflow-x: auto;
        overflow-y: hidden;
        scroll-behavior: smooth;
        scrollbar-width: none;        /* Firefox */
    }
    .productos-scroll::-webkit-scrollbar { /* Chrome, Edge, etc. */
        display: none;
    }
    .productos-scroll .producto-item {
        min-width: 220px;
        flex: 0 0 auto;
    }

    /* Footer con fondo oscuro suave y texto claro */
    #contacto {
        background-color: rgba(0, 0, 0, 0.75); /* negro con transparencia */
        color: #f8f9fa;
    }

    /* Botones de redes, cuadrados blancos con icono negro */
    /* Botón base: cuadrado blanco con icono negro */
    .footer-social-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 46px;
        height: 46px;
        border-radius: 8px;
        background-color: #ffffff;
        color: #000000;
        text-decoration: none;
        transition: all 0.2s ease-in-out;
        box-shadow: 0 2px 4px rgba(0,0,0,0.25);
    }

    /* Instagram: degradado típico */
    .footer-instagram:hover {
        background: radial-gradient(circle at 30% 30%, #fdf497 0, #fd5949 45%, #d6249f 60%, #285AEB 100%);
        color: #ffffff;
    }

    /* Facebook: azul oficial */
    .footer-facebook:hover {
        background-color: #1877f2;
        color: #ffffff;
    }

    /* WhatsApp: verde oficial */
    .footer-whatsapp:hover {
        background-color: #25D366;
        color: #ffffff;
    }

    /* un pequeño efecto de elevación para todos */
    .footer-social-btn:hover {
        transform: translateY(-2px);
    }

   </style>

</head>
<body class="d-flex flex-column min-vh-100">
<div class="overlay-bg flex-fill">

    {{-- NAVBAR --}}
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
        <div class="container">
            <a class="navbar-brand" href="/">SurtiParty Home</a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse justify-content-end" id="navbarContent">
                {{-- BUSCADOR --}}
                <form class="d-flex me-3"
                    action="{{ route('clients.consultproduct') }}"
                    method="GET">
                    <input class="form-control form-control-sm me-2"
                        type="search" name="q" placeholder="Buscar"
                        value="{{ request('q') }}">
                    <button class="btn btn-outline-light btn-sm" type="submit">
                        <i class="bi bi-search"></i>
                    </button>
                    {{-- BOTÓN CARRITO --}}
                    <a href="{{ route('cart.index') }}" class="btn btn-outline-info btn-sm ms-2">
                        <i class="bi bi-cart"></i>
                        Carrito
                        @php $cartCount = count(session('cart', [])); @endphp
                        @if($cartCount > 0)
                            <span class="badge bg-danger">{{ $cartCount }}</span>
                        @endif
                    </a>
                </form>

                {{-- CLIENTE --}}
                <div class="dropdown me-3">
                    <button class="btn btn-outline-light btn-sm dropdown-toggle" data-bs-toggle="dropdown">
                        <i class="bi bi-person-circle"></i> Cliente
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="/clients/loginshow">Iniciar sesión</a></li>
                        <li><a class="dropdown-item" href="/clients/registershow">Registrarse</a></li>
                    </ul>
                </div>

                {{-- ADMIN --}}
                <div class="dropdown">
                    <button class="btn btn-outline-warning btn-sm dropdown-toggle" data-bs-toggle="dropdown">
                        <i class="bi bi-gear-fill"></i> Admin
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="/admin/auth/login">Iniciar Sesión</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>

    {{-- SECCIÓN 1: HERO PRINCIPAL --}}
    <section class="hero d-flex flex-column justify-content-center" style="min-height: 80vh;">
        <div class="container text-center">
            <h1 class="display-4 fw-bold">Licores SurtiParty</h1>
            <p class="lead">
                Aguardiente, Ron, Tequila, Whiskey y más, entregados rápido y seguro hasta tu puerta.
            </p>
            <a href="https://wa.me/573015552233"
                target="_blank"
                rel="noopener"
                class="btn btn-warning btn-lg mt-3">
                    Contáctanos
            </a>

        </div>
    </section>

    {{-- SECCIÓN 2: NUESTROS PRODUCTOS --}}
    <section class="py-5 bg-dark bg-opacity-75">
        <div class="container">
            <div class="text-center mb-4">
                <h2 class="fw-bold">Nuestros productos</h2>
                <p class="text-white-50">
                    Descubre nuestro catálogo de licores seleccionados para tus celebraciones.
                </p>
                <a href="{{ route('clients.catalogo.index') }}" class="btn btn-outline-warning btn-lg mt-2">
                    Ver catálogo
                </a>
            </div>

            {{-- Carrusel horizontal de productos destacados --}}
            <div class="productos-wrapper position-relative mt-4">
                {{-- Flecha izquierda --}}
                <button class="btn btn-light btn-sm productos-prev">
                    &lt;
                </button>

                {{-- Contenedor de productos --}}
                <div class="productos-scroll">
                    @isset($productosDestacados)
                        @forelse($productosDestacados as $producto)
                            <div class="card h-100 shadow-sm producto-item">
                                <img
                                    src="{{ !empty($producto->Product_img)
                                            ? asset($producto->Product_img)
                                            : asset('img/placeholder-product.png') }}"
                                    class="card-img-top"
                                    alt="{{ $producto->Nombre ?? 'Producto' }}"
                                    style="height: 190px; object-fit: cover;">
                                <div class="card-body d-flex flex-column">
                                    <h5 class="card-title mb-1">{{ $producto->Nombre ?? 'Sin nombre' }}</h5>
                                    <p class="card-text mb-1 text-muted small">{{ $producto->Categoria ?? '' }}</p>
                                    <p class="fw-bold mb-2 text-warning">
                                        @isset($producto->precio)
                                            ${{ number_format($producto->precio, 0, ',', '.') }}
                                        @endisset
                                    </p>
                                    @isset($producto->Estado)
                                        <span class="badge {{ $producto->Estado === 'Disponible' ? 'bg-success' : 'bg-secondary' }}">
                                            {{ $producto->Estado === 'Disponible' ? 'Disponible' : 'Agotado' }}
                                        </span>
                                    @endisset

                                    {{-- BOTÓN AGREGAR AL CARRITO --}}
                                    @if($producto->stock > 0)
                                        <form action="{{ route('cart.add', $producto->id) }}" method="POST" class="mt-2">
                                            @csrf
                                            <input type="hidden" name="qty" value="1">
                                            <button type="submit" class="btn btn-sm btn-warning w-100 text-dark fw-semibold">
                                                <i class="bi bi-cart-plus"></i> Agregar al carrito
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        @empty
                            <p class="text-light mb-0">Todavía no hay productos cargados.</p>
                        @endforelse
                    @else
                        <p class="text-light mb-0">Todavía no hay productos cargados.</p>
                    @endisset
                </div>

                {{-- Flecha derecha --}}
                <button class="btn btn-light btn-sm productos-next">
                    &gt;
                </button>
            </div>
        </div>
    </section>

</div>

<footer id="contacto" class="py-5 border-top">
    <div class="container text-light">
        <div class="row align-items-start">
            <div class="col-12 mb-4 text-center">
                <h2 class="fw-bold mb-0">Contáctanos</h2>
            </div>

            <div class="col-md-5 mb-4">
                <ul class="list-unstyled fs-6">
                    <li class="mb-3 d-flex align-items-center">
                        <i class="bi bi-geo-alt-fill me-3 fs-4 text-warning"></i>
                        Tv. 79c #80-33, El Diamante, Robledo, Medellín
                    </li>
                    <li class="mb-3 d-flex align-items-center">
                        <i class="bi bi-telephone-fill me-3 fs-4 text-warning"></i>
                        301 5552233
                    </li>
                    <li class="mb-4 d-flex align-items-center">
                        <i class="bi bi-envelope-fill me-3 fs-4 text-warning"></i>
                        buzon@alphamenbarberias.com
                    </li>
                </ul>

                <div class="d-flex gap-3">
                    {{-- Instagram --}}
                    <a href="https://www.instagram.com/surtiparty"
                        target="_blank"
                        rel="noopener"
                        class="footer-social-btn footer-instagram">
                            <i class="bi bi-instagram fs-4"></i>
                    </a>

                    {{-- Facebook --}}
                    <a href="https://www.facebook.com/surtiparty"
                        target="_blank"
                        rel="noopener"
                        class="footer-social-btn footer-facebook">
                            <i class="bi bi-facebook fs-4"></i>
                    </a>

                    {{-- WhatsApp --}}
                    <a href="https://wa.me/573015552233"
                        target="_blank"
                        rel="noopener"
                        class="footer-social-btn footer-whatsapp">
                            <i class="bi bi-whatsapp fs-4"></i>
                        </a>
                </div>
            </div>

            <div class="col-md-7 d-flex justify-content-md-end mt-4 mt-md-0">
                <div class="ratio ratio-16x9" style="max-width: 420px; width: 100%;">
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3965.923409741483!2d-75.56045192645526!3d6.273801326017652!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x8e4428c3f42a1221%3A0xd969abad9e1642dd!2sCra.%2049%20%23%2080-58%2C%20Aranjuez%2C%20Medell%C3%ADn%2C%20Aranjuez%2C%20Medell%C3%ADn%2C%20Antioquia!5e0!3m2!1ses-419!2sco!4v1768196320315!5m2!1ses-419!2sco" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"
                        style="border:0;"
                        allowfullscreen=""
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>
            </div>
        </div>
    </div>
</footer>



{{-- SCRIPTS --}}
<script>
    // Fondo cambiante SOLO para la sección principal
    const bgImages = [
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

    changeBackground();
    setInterval(changeBackground, 3000);
</script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const cont = document.querySelector('.productos-scroll');
    const prev = document.querySelector('.productos-prev');
    const next = document.querySelector('.productos-next');
    if (!cont || !prev || !next) return;

    const step = 250;

    prev.addEventListener('click', () => {
        cont.scrollBy({ left: -step, behavior: 'smooth' });
    });

    next.addEventListener('click', () => {
        cont.scrollBy({ left: step, behavior: 'smooth' });
    });
});
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>




