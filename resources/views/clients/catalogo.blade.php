<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Catálogo · SurtiParty</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <style>
        body {
        background: url("{{ asset('img/img_body3.jpg') }}") no-repeat center center fixed;
        background-size: cover;
        transition: background-image 1s ease-in-out;
        }
        .overlay-bg {
            background-color: rgba(0,0,0,0.85);
            min-height: 100vh;
            color: #fff;
        }

        .catalog-hero {
            padding: 3rem 0 1rem 0;
            text-align: center;
        }
        .catalog-hero h1,
        .catalog-hero p {
            text-shadow: 0 2px 4px rgba(0,0,0,0.8);
        }

        /* Card 3D para productos */
        .product-card {
            background: radial-gradient(circle at top, rgba(255,255,255,0.15), rgba(0,0,0,0.85));
            border-radius: 18px;
            border: 1px solid rgba(255,255,255,0.1);
            box-shadow: 0 18px 35px rgba(0,0,0,0.8);
            transition: transform .2s, box-shadow .2s, border-color .2s;
            overflow: hidden;
        }
        .product-card:hover {
            transform: translateY(-8px) scale(1.01);
            box-shadow: 0 28px 55px rgba(0,0,0,0.95);
            border-color: rgba(255,255,255,0.4);
        }
        .product-img-wrapper {
            background: linear-gradient(135deg, rgba(255,255,255,0.08), rgba(0,0,0,0.6));
            padding: 1.5rem 1rem 0.5rem 1rem;
            text-align: center;
        }
        .product-img-wrapper img {
            max-height: 190px;
            object-fit: contain;
            filter: drop-shadow(0 12px 24px rgba(0,0,0,0.9));
        }
        .product-body {
            padding: 1rem 1rem 1.25rem 1rem;
        }
        .product-category {
            font-size: 0.8rem;
            letter-spacing: .08em;
            text-transform: uppercase;
            color: #ffd54f;
        }
        .product-name {
            font-size: 1.05rem;
            font-weight: 700;
        }
        .product-brand {
            font-size: 0.9rem;
            color: #d0d0d0;
        }
        .product-desc {
            font-size: 0.85rem;
            color: #c2c2c2;
            min-height: 3em;
        }
        .product-price {
            font-size: 1.1rem;
            font-weight: 700;
            color: #ffeb3b;
        }
    </style>
</head>
<body>
<div class="overlay-bg">

    {{-- NAVBAR --}}
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="/">SurtiParty Home</a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse justify-content-end" id="navbarContent">
                 {{-- BUSCADOR --}}
                <form class="d-flex" action="{{ route('clients.consultproduct') }}" method="GET">
                    <input class="form-control form-control-sm me-2"
                        type="search" name="q" placeholder="Buscar"
                        value="{{ request('q') }}">
                    <button class="btn btn-outline-light btn-sm" type="submit">
                        <i class="bi bi-search"></i>
                    </button>
                </form>

                {{-- BOTÓN CARRITO --}}
                <a href="{{ route('cart.index') }}" class="btn btn-outline-info btn-sm ms-2">
                    <i class="bi bi-cart"></i>
                    Carrito
                    @php $cartCount = count(session('cart', [])); @endphp
                    @if($cartCount > 0)
                        <span class="badge bg-danger">{{ $cartCount }}</span>
                    @endif
                </a>
                <a href="/" class="btn btn-warning btn-sm">
                    <i class="bi bi-arrow-left"></i>    Volver
                </a>
            </div>
           
        </div>
        
    </nav>

    <div class="container mt-3 mb-5">
        {{-- HERO CATÁLOGO --}}
        <section class="catalog-hero">
            <h1 class="display-6 fw-bold">Catálogo de productos</h1>
            <p class="lead">Explora nuestros licores por categoría, marca y precio.</p>
        </section>

        {{-- GRID DE PRODUCTOS --}}
        <div class="row g-4">
            @forelse ($products as $product)
                <div class="col-6 col-md-4 col-lg-3">
                    <div class="product-card h-100">
                        <div class="product-img-wrapper">
                            <img src="{{ asset($product->Product_img) }}"
                                 alt="{{ $product->Nombre }}"
                                 class="img-fluid">
                        </div>
                        <div class="product-body">
                            {{-- CATEGORÍA --}}
                            <div class="product-category mb-1">
                                {{ $product->Categoria }}
                            </div>

                            {{-- NOMBRE --}}
                            <div class="product-name">
                                {{ $product->Nombre }}
                            </div>

                            {{-- MARCA --}} 
                            <div class="product-brand mb-1">
                                {{ $product->Marca }}
                            </div>

                            {{-- DESCRIPCIÓN --}}
                            <div class="product-desc mb-2">
                                {{ Str::limit($product->Descripcion, 60) }}
                            </div>

                            {{-- PRECIO --}}
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="product-price">
                                    ${{ number_format($product->precio, 0, ',', '.') }}
                                </span>
                                @if($product->stock > 0)
                                    <span class="badge bg-success">Disponible</span>
                                @else
                                    <span class="badge bg-secondary">Agotado</span>
                                @endif
                            </div>

                            {{-- BOTÓN AGREGAR AL CARRITO --}}
                            @if($product->stock > 0)
                                <form action="{{ route('cart.add', $product->id) }}" method="POST" class="mt-2">
                                    @csrf
                                    <input type="hidden" name="qty" value="1">
                                    <button type="submit" class="btn btn-sm btn-outline-light w-100">
                                        <i class="bi bi-cart-plus"></i> Agregar al carrito
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <p class="text-center">Todavía no hay productos en el catálogo.</p>
            @endforelse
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
