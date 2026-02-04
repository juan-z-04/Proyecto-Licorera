<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Crear Producto · SurtiParty</title>

    {{-- Bootstrap --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <style>
        body {
            background: url("{{ asset('img/img_body3.jpg') }}") no-repeat center center fixed;
            background-size: cover;
            transition: background-image 1s ease-in-out; /* transición suave entre fondos */ [web:285]
        }
        .overlay-bg {
            background-color: rgba(0,0,0,0.80);
            min-height: 100vh;
        }
        .form-card {
            background: radial-gradient(circle at top, rgba(255,255,255,0.10), rgba(0,0,0,0.90)); [web:284]
            border-radius: 18px;
            border: 1px solid rgba(255,255,255,0.1);
            box-shadow: 0 18px 40px rgba(0,0,0,0.9);
        }
    </style>
</head>
<body>

<div class="overlay-bg d-flex align-items-start justify-content-center py-4">
    <div class="container" style="max-width: 1000px;">
        <div class="form-card text-light p-4 mb-4">

            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h2 class="fw-bold mb-1">
                        <i class="bi bi-box-seam text-warning me-2"></i>
                        Crear nuevo producto
                    </h2>
                    <p class="small mb-0">Registra un producto con su información básica, precios y stock inicial.</p>
                </div>
                <a href="{{ route('admin.products') }}" class="btn btn-outline-light btn-sm">
                    <i class="bi bi-arrow-left"></i> Volver al listado
                </a>
            </div>

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="mb-3">
                    <label for="Nombre" class="form-label">Nombre</label>
                    <input type="text" class="form-control" id="Nombre" name="Nombre"
                           value="{{ old('Nombre') }}" required>
                </div>

                <div class="mb-3">
                    <label for="Descripcion" class="form-label">Descripción</label>
                    <textarea class="form-control" id="Descripcion" name="Descripcion"
                              rows="3">{{ old('Descripcion') }}</textarea>
                </div>

                <div class="mb-3">
                    <label for="Categoria" class="form-label">Categoría</label>
                    <input type="text" class="form-control" id="Categoria" name="Categoria"
                           value="{{ old('Categoria') }}" required>
                </div>

                <div class="mb-3">
                    <label for="Product_img" class="form-label">Imagen del Producto</label>
                    <input type="file" class="form-control" id="Product_img" name="Product_img" accept="image/*">
                </div>

                <div class="mb-3">
                    <label for="Marca" class="form-label">Marca</label>
                    <input type="text" class="form-control" id="Marca" name="Marca"
                           value="{{ old('Marca') }}" required>
                </div>

                {{-- Precio y costo de compra --}}
                <div class="row">
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="precio" class="form-label">Precio de venta</label>
                            <input type="number" class="form-control" id="precio" name="precio"
                                   step="0.01" value="{{ old('precio') }}" required>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="costo_compra" class="form-label">Costo de compra</label>
                            <input type="number" class="form-control" id="costo_compra" name="costo_compra"
                                   step="0.01" value="{{ old('costo_compra') }}" required>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="Estado" class="form-label">Estado</label>
                            <select class="form-control" id="Estado" name="Estado" required>
                                <option value="">Seleccionar...</option>
                                <option value="Disponible" {{ old('Estado') == 'Disponible' ? 'selected' : '' }}>Disponible</option>
                                <option value="Agotado" {{ old('Estado') == 'Agotado' ? 'selected' : '' }}>Agotado</option>
                            </select>
                        </div>
                    </div>
                </div>

                {{-- Stock y vendidos --}}
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="stock" class="form-label">Stock inicial</label>
                            <input type="number" class="form-control" id="stock" name="stock"
                                   min="0" value="{{ old('stock', 0) }}" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="vendidos" class="form-label">Unidades vendidas</label>
                            <input type="number" class="form-control" id="vendidos" name="vendidos"
                                   min="0" value="{{ old('vendidos', 0) }}">
                        </div>
                    </div>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-success">Crear producto</button>
                    <a href="{{ route('admin.products') }}" class="btn btn-secondary">Cancelar</a>
                </div>
            </form>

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
    setInterval(changeBackground, 3000);  // cambia cada 3 s, ajustable [web:281]
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
