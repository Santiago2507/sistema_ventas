<?php
/* ==================================================
   CONEXIÓN A LA BASE DE DATOS
   ================================================== */
include("config/conexion.php");

/* ==================================================
   CONSULTA TODOS LOS PRODUCTOS
   ================================================== */
$sql = "SELECT * FROM productos";
$resultado = $conexion->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <!-- Configuración -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catálogo de Productos</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<!-- ===================== -->
<!-- NAVBAR -->
<!-- ===================== -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="index.php">Sistema de Ventas</a>

        <div class="collapse navbar-collapse">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="index.php">Inicio</a></li>
                <li class="nav-item"><a class="nav-link active" href="catalogo.php">Catálogo</a></li>
                <li class="nav-item"><a class="nav-link" href="carrito.php">Carrito</a></li>
                <li class="nav-item"><a class="nav-link" href="admin/dashboard.php">Administrador</a></li>
            </ul>
        </div>
    </div>
</nav>

<!-- ===================== -->
<!-- TÍTULO -->
<!-- ===================== -->
<div class="container mt-5">
    <h1 class="text-center mb-4">Catálogo de Productos</h1>

    <div class="row">

        <?php
        /* ==================================================
           RECORRER CADA PRODUCTO DE LA BASE
           ================================================== */
        while($producto = $resultado->fetch_assoc()) {
        ?>

        <!-- Tarjeta -->
        <div class="col-md-4">
            <div class="card shadow mb-4">

                <!-- Imagen genérica -->
                <img src="https://via.placeholder.com/300" class="card-img-top" alt="Producto">

                <div class="card-body text-center">

                    <!-- Nombre -->
                    <h5><?php echo $producto['nombre_producto']; ?></h5>

                    <!-- Descripción -->
                    <p><?php echo $producto['descripcion']; ?></p>

                    <!-- Precio -->
                    <p><strong>Bs. <?php echo $producto['precio']; ?></strong></p>

                    <!-- Stock -->
                    <p>Stock disponible: <?php echo $producto['stock']; ?></p>

                    <!-- Botón -->
                    <button class="btn btn-success">Agregar al carrito</button>

                </div>
            </div>
        </div>

        <?php
        }
        ?>

    </div>
</div>

<!-- FOOTER -->
<footer class="bg-dark text-white text-center py-3 mt-5">
    <p>Catálogo dinámico conectado a MySQL</p>
</footer>

</body>
</html>