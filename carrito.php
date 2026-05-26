<!DOCTYPE html>
<html lang="es">
<head>
    <!-- Configuración -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Carrito de Compras</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<!-- ===================== -->
<!-- MENÚ -->
<!-- ===================== -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="index.php">Sistema de Ventas</a>

        <div class="collapse navbar-collapse">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="index.php">Inicio</a></li>
                <li class="nav-item"><a class="nav-link" href="catalogo.php">Catálogo</a></li>
                <li class="nav-item"><a class="nav-link active" href="carrito.php">Carrito</a></li>
                <li class="nav-item"><a class="nav-link" href="admin/dashboard.php">Administrador</a></li>
            </ul>
        </div>
    </div>
</nav>

<!-- ===================== -->
<!-- CARRITO -->
<!-- ===================== -->
<div class="container mt-5">
    <h1 class="text-center mb-4">Carrito de Compras</h1>

    <!-- Tabla de productos -->
    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>Producto</th>
                <th>Precio</th>
                <th>Cantidad</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Producto A</td>
                <td>$100</td>
                <td>1</td>
                <td>$100</td>
            </tr>

            <tr>
                <td>Producto B</td>
                <td>$150</td>
                <td>2</td>
                <td>$300</td>
            </tr>
        </tbody>
    </table>

    <!-- Total -->
    <div class="text-end">
        <h3>Total: $400</h3>
        <button class="btn btn-success btn-lg">Proceder al Pago</button>
    </div>
</div>

<!-- ===================== -->
<!-- FOOTER -->
<!-- ===================== -->
<footer class="bg-dark text-white text-center py-3 mt-5">
    <p>Carrito del Sistema de Ventas</p>
</footer>

</body>
</html>