<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Listado de productos · SurtiParty</title>

    {{-- Bootstrap --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <style>
        body {
            background: url("{{ asset('img/img_body3.jpg') }}") no-repeat center center fixed;
            background-size: cover;
            transition: background-image 1s ease-in-out; /* transición suave entre fondos */ [web:296]
        }
        .overlay-bg {
            background-color: rgba(0,0,0,0.80);
            min-height: 100vh;
        }
        .card-panel {
            background: radial-gradient(circle at top, rgba(255,255,255,0.10), rgba(0,0,0,0.90)); [web:272]
            border-radius: 18px;
            border: 1px solid rgba(255,255,255,0.1);
            box-shadow: 0 18px 40px rgba(0,0,0,0.9);
        }
    </style>
</head>
<body>

<div class="overlay-bg d-flex align-items-start justify-content-center py-4">
    <div class="container" style="max-width: 1200px;">

        <div class="card-panel text-light p-4 mb-4">

            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h2 class="fw-bold mb-1">
                        <i class="bi bi-boxes text-warning me-2"></i>
                        Catálogo de productos
                    </h2>
                    <p class="small mb-0">
                        Consulta, edita o elimina productos registrados en el sistema.
                    </p>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('admin.products.productsSearch') }}" class="btn btn-outline-light btn-sm">
                        <i class="bi bi-funnel-fill"></i> Buscar
                    </a>
                    <a href="{{ route('admin.products.create') }}" class="btn btn-warning btn-sm text-dark">
                        <i class="bi bi-plus-circle"></i> Nuevo producto
                    </a>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-dark table-striped table-hover table-sm align-middle mb-0"> [web:291]
                    <thead>
                        <tr>
                            {{-- <th>ID</th> --}}
                            <th>Nombre</th>
                            <th>Descripción</th>
                            <th>Imagen</th>
                            <th>Categoría</th>
                            <th>Marca</th>
                            <th>Precio</th>
                            <th>Costo</th>
                            <th>Stock</th>
                            <th>Vendidos</th>
                            <th>Utilidad total</th>
                            <th>Estado</th>
                            <th class="text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($products as $product)
                            <tr>
                                {{-- <td>{{ $product->id }}</td> --}}
                                <td>{{ $product->Nombre }}</td>
                                <td>{{ $product->Descripcion }}</td>

                                {{-- Imagen (ajusta la ruta según dónde la guardes) --}}
                                <td>
                                    @if($product->Product_img)
                                        <img src="{{ asset('storage/'.$product->Product_img) }}"
                                             alt="Img"
                                             class="img-thumbnail"
                                             style="max-height: 45px;">
                                    @else
                                        <span class="text-muted small">Sin imagen</span>
                                    @endif
                                </td>

                                <td>{{ $product->Categoria }}</td>
                                <td>{{ $product->Marca }}</td>
                                <td>${{ number_format($product->precio, 2) }}</td>
                                <td>${{ number_format($product->costo_compra, 2) }}</td>
                                <td>{{ $product->stock }}</td>
                                <td>{{ $product->vendidos }}</td>

                                {{-- Utilidad total = (precio - costo) * vendidos (si quieres calcularla en la vista) --}}
                                <td>
                                    @php
                                        $utilidad = ($product->precio - $product->costo_compra) * $product->vendidos;
                                    @endphp
                                    ${{ number_format($utilidad, 2) }}
                                </td>

                                <td>{{ $product->Estado }}</td>

                                <td class="text-center">
                                    <a href="{{ route('admin.products.edit', $product->id) }}"
                                       class="btn btn-sm btn-outline-light">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <form action="{{ route('admin.products.destroy', $product->id) }}"
                                          method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger"
                                                onclick="return confirm('¿Eliminar este producto?')">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="13" class="text-center text-muted">
                                    No hay productos registrados.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>

    </div>
</div>

<script>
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
    setInterval(changeBackground, 3000); // cada 3 s, ajustable [web:281]
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
