<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Catálogo de productos</title>

    {{-- Bootstrap --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <style>
        body {
            background: url("{{ asset('img/img_body3.jpg') }}") no-repeat center center fixed;
            background-size: cover;
        }
        .overlay-bg {
            background-color: rgba(0,0,0,0.7);
            min-height: 100vh;
            color: #fff;
        }
    </style>
</head>
<body>

<div class="overlay-bg">

    {{-- NAVBAR SIMPLE --}}
    <nav class="navbar navbar-dark bg-dark">
        <div class="container d-flex justify-content-between">
            <a class="navbar-brand" href="/">SurtiParty Home</a>

            {{-- BUSCADOR --}}
            <form class="d-flex" action="{{ route('clients.consultproduct') }}" method="GET">
                <input class="form-control form-control-sm me-2"
                       type="search" name="q" placeholder="Buscar"
                       value="{{ request('q') }}">
                <button class="btn btn-outline-light btn-sm" type="submit">
                    <i class="bi bi-search"></i>
                </button>
            </form>

            <a href="{{ route('clients.catalogo.index') }}" class="btn btn-warning btn-sm">
                <i class="bi bi-arrow-left"></i> Volver
            </a>
        </div>
    </nav>

    <div class="container mt-4">

        {{-- TÍTULO IGUAL AL CATÁLOGO --}}
        <section class="text-center mb-4">
            <h1 class="display-5 fw-bold">Catálogo de productos</h1>
            <p class="lead">
                Explora nuestros licores por categoría, marca y precio.
            </p>

            @if(isset($search) && $search !== '')
                <p class="mt-2">
                    Resultados para: <strong>"{{ $search }}"</strong>
                </p>
            @endif
        </section>

        {{-- GRID DE PRODUCTOS --}}
        <section class="mt-4 bg-dark bg-opacity-75 p-3 rounded">
            <div class="row g-3">
                @forelse($productos as $producto)
                    <div class="col-6 col-md-3">
                        <div class="card h-100 shadow-sm">
                            <img
                                src="{{ !empty($producto->Product_img)
                                        ? asset($producto->Product_img)
                                        : asset('img/placeholder-product.png') }}"
                                class="card-img-top"
                                alt="{{ $producto->Nombre ?? 'Producto' }}"
                                style="height: 190px; object-fit: cover;">
                            <div class="card-body d-flex flex-column">
                                <p class="text-uppercase text-warning mb-1 small">
                                    {{ $producto->Categoria ?? '' }}
                                </p>
                                <h5 class="card-title mb-1">{{ $producto->Nombre ?? 'Sin nombre' }}</h5>
                                <p class="card-text mb-1 small">{{ $producto->Marca ?? '' }}</p>
                                <p class="card-text mb-1 small">{{ $producto->Descripcion ?? '' }}</p>

                                @isset($producto->precio)
                                    <p class="fw-bold mb-2 text-warning">
                                        ${{ number_format($producto->precio, 0, ',', '.') }}
                                    </p>
                                @endisset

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
                    </div>
                @empty
                    <p class="text-white mb-0">
                        No se encontraron productos para "{{ $search }}".
                    </p>
                @endforelse
            </div>
        </section>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
