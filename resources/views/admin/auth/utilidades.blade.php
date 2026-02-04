<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>SurtiParty - Reporte de utilidades</title>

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
            background-color: rgba(0,0,0,0.85);
            min-height: 100vh;
            color: #fff;
        }
    </style>
</head>
<body>
<div class="overlay-bg">

    {{-- NAVBAR SIMPLE --}}
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="/admin/panel">SurtiParty Admin</a>
            <button class="btn btn-outline-light btn-sm ms-auto" onclick="history.back()">
                <i class="bi bi-arrow-left"></i> Volver
            </button>
        </div>
    </nav>

    <div class="container mt-4">
        <h2 class="mb-3">Reporte de utilidades</h2>

        {{-- RESUMEN GENERAL --}}
        <div class="row mb-4 g-3">
            <div class="col-md-4">
                <div class="card bg-dark bg-opacity-75 text-white">
                    <div class="card-body">
                        <h6 class="text-uppercase small mb-1">Ventas totales</h6>
                        <h3 class="mb-0">
                            ${{ number_format($totalSales, 0, ',', '.') }}
                        </h3>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card bg-dark bg-opacity-75 text-white">
                    <div class="card-body">
                        <h6 class="text-uppercase small mb-1">Costo total</h6>
                        <h3 class="mb-0">
                            ${{ number_format($totalCost, 0, ',', '.') }}
                        </h3>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card bg-success bg-opacity-75 text-white">
                    <div class="card-body">
                        <h6 class="text-uppercase small mb-1">Utilidad total</h6>
                        <h3 class="mb-0">
                            ${{ number_format($totalProfit, 0, ',', '.') }}
                        </h3>
                    </div>
                </div>
            </div>
        </div>

        {{-- TABLA POR PRODUCTO --}}
        <div class="card bg-dark bg-opacity-75">
            <div class="card-header border-0">
                <h5 class="mb-0">Detalle por producto</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-dark table-striped table-hover table-sm mb-0 align-middle">
                        <thead>
                            <tr>
                                <th>Producto</th>
                                <th class="text-center">Vendidos</th>
                                <th class="text-end">Ventas</th>
                                <th class="text-end">Costo</th>
                                <th class="text-end">Utilidad</th>
                            </tr>
                        </thead>
                        <tbody>
                        @forelse ($products as $product)
                            <tr>
                                <td>{{ $product->Nombre }}</td>
                                <td class="text-center">{{ $product->vendidos }}</td>
                                <td class="text-end">
                                    ${{ number_format($product->ventas_total, 0, ',', '.') }}
                                </td>
                                <td class="text-end">
                                    ${{ number_format($product->costo_total, 0, ',', '.') }}
                                </td>
                                <td class="text-end {{ $product->utilidad_total >= 0 ? 'text-success' : 'text-danger' }}">
                                    ${{ number_format($product->utilidad_total, 0, ',', '.') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-3">
                                    Todavía no hay ventas registradas.
                                </td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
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
    setInterval(changeBackground, 3000);
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
