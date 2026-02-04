<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Buscar productos · SurtiParty</title>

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

<div class="overlay-bg d-flex align-items-start justify-content-center py-4">

    <div class="container" style="max-width: 1000px;">

        {{-- CARD OSCURA DE FILTROS --}}
        <div class="card border-0 shadow-lg mb-4"
             style="background: radial-gradient(circle at top,
                                                rgba(255,255,255,0.10),
                                                rgba(0,0,0,0.92));
                    border-radius: 18px;">
            <div class="card-body text-light">

                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <h4 class="fw-bold mb-1">
                            <i class="bi bi-funnel-fill text-warning me-2"></i>
                            Buscar productos
                        </h4>
                        <p class="small mb-0">Filtra el catálogo por ID, descripción o categoría.</p>
                    </div>

                    {{-- Botón para volver al panel (ajusta la ruta al nombre real de tu panel) --}}
                    <a href="{{ route('admin.panelAdmin') }}" class="btn btn-outline-light btn-sm">
                        <i class="bi bi-arrow-left"></i> Panel
                    </a>
                </div>

                {{-- FORMULARIO DE BÚSQUEDA --}}
                <form action="{{ route('admin.products.search') }}" method="GET">
                    <div class="row g-3 align-items-end">

                        <div class="col-md-2">
                            <label for="id" class="form-label small mb-1">ID</label>
                            <input type="number" name="id" id="id"
                                   value="{{ $id ?? '' }}"
                                   class="form-control form-control-sm"
                                   placeholder="#">
                        </div>

                        <div class="col-md-4">
                            <label for="descripcion" class="form-label small mb-1">Descripción</label>
                            <input type="text" name="descripcion" id="descripcion"
                                   value="{{ $descripcion ?? '' }}"
                                   class="form-control form-control-sm"
                                   placeholder="Buscar en la descripción">
                        </div>

                        <div class="col-md-4">
                            <label for="categoria" class="form-label small mb-1">Categoría</label>
                            <input type="text" name="categoria" id="categoria"
                                   value="{{ $categoria ?? '' }}"
                                   class="form-control form-control-sm"
                                   placeholder="Buscar en la categoría">
                        </div>

                        <div class="col-md-2 d-flex gap-2">
                            <button type="submit" class="btn btn-warning btn-sm w-100">
                                <i class="bi bi-search"></i> Buscar
                            </button>
                            <a href="{{ route('admin.products.productsSearch') }}"
                               class="btn btn-outline-light btn-sm w-100">
                                <i class="bi bi-x-lg"></i> Limpiar
                            </a>
                        </div>

                    </div>
                </form>

            </div>
        </div>

        {{-- Aquí, si quieres, puedes renderizar la tabla de resultados --}}
        {{-- @include('admin.products._tablaResultados') --}}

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
    setInterval(changeBackground, 3000);
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
