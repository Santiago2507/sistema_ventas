<!DOCTYPE html>
<html lang="es">
<head>
    <!-- Configuración -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Administrador</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
</head>
<body>

<!-- ===================== -->
<!-- NAVBAR -->
<!-- ===================== -->
<nav class="navbar navbar-dark bg-dark">
    <div class="container-fluid">
        <span class="navbar-brand">Panel Administrador</span>
        <a href="../index.php" class="btn btn-light">Volver al Inicio</a>
    </div>
</nav>

<!-- ===================== -->
<!-- DASHBOARD -->
<!-- ===================== -->
<div class="container mt-5">

    <h1 class="text-center mb-5">Dashboard Administrativo</h1>

    <div class="row">

        <!-- Productos -->
        <div class="col-md-3">
            <div class="card text-center shadow">
                <div class="card-body">
                    <i class="bi bi-box-seam display-4"></i>
                    <h4 class="mt-3">Productos</h4>
                    <p>Gestiona inventario</p>
                    <a href="productos.php" class="btn btn-primary">Ingresar</a>
                </div>
            </div>
        </div>

        <!-- Clientes -->
        <div class="col-md-3">
            <div class="card text-center shadow">
                <div class="card-body">
                    <i class="bi bi-people display-4"></i>
                    <h4 class="mt-3">Clientes</h4>
                    <p>Administra clientes</p>
                    <a href="clientes.php" class="btn btn-success">Ingresar</a>
                </div>
            </div>
        </div>

        <!-- Ventas -->
        <div class="col-md-3">
            <div class="card text-center shadow">
                <div class="card-body">
                    <i class="bi bi-cart-check display-4"></i>
                    <h4 class="mt-3">Ventas</h4>
                    <p>Control de ventas</p>
                    <a href="ventas.php" class="btn btn-warning">Ingresar</a>
                </div>
            </div>
        </div>

        <!-- Reportes -->
        <div class="col-md-3">
            <div class="card text-center shadow">
                <div class="card-body">
                    <i class="bi bi-bar-chart display-4"></i>
                    <h4 class="mt-3">Reportes</h4>
                    <p>Análisis general</p>
                    <a href="#" class="btn btn-danger">Próximamente</a>
                </div>
            </div>
        </div>

    </div>
</div>

<!-- FOOTER -->
<footer class="bg-dark text-white text-center py-3 mt-5">
    <p>Panel Administrativo - Sprint 1</p>
</footer>

</body>
</html>