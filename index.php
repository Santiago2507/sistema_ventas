
<!DOCTYPE html>
<html lang="es">
<head>
    <!-- Configuración básica -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Ventas - Inicio</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Estilos personalizados -->
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>

<!-- ===================== -->
<!-- MENÚ PRINCIPAL -->
<!-- ===================== -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <!-- Nombre del sistema -->
        <a class="navbar-brand" href="index.php">Sistema de Ventas</a>

        <!-- Botón responsive -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Opciones -->
        <div class="collapse navbar-collapse" id="menu">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link active" href="index.php">Inicio</a></li>
                <li class="nav-item"><a class="nav-link" href="catalogo.php">Catálogo</a></li>
                <li class="nav-item"><a class="nav-link" href="carrito.php">Carrito</a></li>
                <li class="nav-item"><a class="nav-link" href="admin/dashboard.php">Administrador</a></li>
            </ul>
        </div>
    </div>
</nav>

<!-- ===================== -->
<!-- BANNER PRINCIPAL -->
<!-- ===================== -->
<header class="bg-primary text-white text-center py-5">
    <div class="container">
        <h1>Bienvenido a tu Sistema de Ventas</h1>
        <p>Administra productos, clientes y ventas de forma profesional</p>
        <a href="catalogo.php" class="btn btn-light btn-lg">Explorar Catálogo</a>
    </div>
</header>

<!-- ===================== -->
<!-- PRODUCTOS DESTACADOS -->
<!-- ===================== -->
<section class="container my-5">
    <h2 class="text-center mb-4">Productos Destacados</h2>

    <div class="row">

        <!-- Producto 1 -->
        <div class="col-md-4">
            <div class="card shadow">
                <img src="https://via.placeholder.com/300" class="card-img-top" alt="Producto">
                <div class="card-body text-center">
                    <h5 class="card-title">Producto 1</h5>
                    <p class="card-text">Descripción del producto.</p>
                    <button class="btn btn-primary">Comprar</button>
                </div>
            </div>
        </div>

        <!-- Producto 2 -->
        <div class="col-md-4">
            <div class="card shadow">
                <img src="https://via.placeholder.com/300" class="card-img-top" alt="Producto">
                <div class="card-body text-center">
                    <h5 class="card-title">Producto 2</h5>
                    <p class="card-text">Descripción del producto.</p>
                    <button class="btn btn-primary">Comprar</button>
                </div>
            </div>
        </div>

        <!-- Producto 3 -->
        <div class="col-md-4">
            <div class="card shadow">
                <img src="https://via.placeholder.com/300" class="card-img-top" alt="Producto">
                <div class="card-body text-center">
                    <h5 class="card-title">Producto 3</h5>
                    <p class="card-text">Descripción del producto.</p>
                    <button class="btn btn-primary">Comprar</button>
                </div>
            </div>
        </div>

    </div>
</section>

<!-- ===================== -->
<!-- FOOTER -->
<!-- ===================== -->
<footer class="bg-dark text-white text-center py-3">
    <p>© 2026 Sistema de Ventas | Proyecto Universitario Sprint 1</p>
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>