<!DOCTYPE html>
<html lang="es">
<head>
    <!-- Configuración -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Productos</title>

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
        <span class="navbar-brand">Gestión de Productos</span>
        <a href="dashboard.php" class="btn btn-light">Volver</a>
    </div>
</nav>

<!-- ===================== -->
<!-- CONTENIDO -->
<!-- ===================== -->
<div class="container mt-5">

    <!-- Título -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Lista de Productos</h1>

        <!-- Botón agregar -->
        <button class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Agregar Producto
        </button>
    </div>

    <!-- Tabla -->
    <table class="table table-bordered table-striped">

        <!-- Encabezado -->
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Producto</th>
                <th>Precio</th>
                <th>Stock</th>
                <th>Acciones</th>
            </tr>
        </thead>

        <!-- Datos -->
        <tbody>

            <tr>
                <td>1</td>
                <td>Producto A</td>
                <td>$100</td>
                <td>50</td>
                <td>
                    <button class="btn btn-warning btn-sm">
                        <i class="bi bi-pencil-square"></i> Editar
                    </button>

                    <button class="btn btn-danger btn-sm">
                        <i class="bi bi-trash"></i> Eliminar
                    </button>
                </td>
            </tr>

            <tr>
                <td>2</td>
                <td>Producto B</td>
                <td>$150</td>
                <td>30</td>
                <td>
                    <button class="btn btn-warning btn-sm">
                        <i class="bi bi-pencil-square"></i> Editar
                    </button>

                    <button class="btn btn-danger btn-sm">
                        <i class="bi bi-trash"></i> Eliminar
                    </button>
                </td>
            </tr>

            <tr>
                <td>3</td>
                <td>Producto C</td>
                <td>$200</td>
                <td>20</td>
                <td>
                    <button class="btn btn-warning btn-sm">
                        <i class="bi bi-pencil-square"></i> Editar
                    </button>

                    <button class="btn btn-danger btn-sm">
                        <i class="bi bi-trash"></i> Eliminar
                    </button>
                </td>
            </tr>

        </tbody>

    </table>
</div>

<!-- FOOTER -->
<footer class="bg-dark text-white text-center py-3 mt-5">
    <p>Gestión de Productos - Sprint 1</p>
</footer>

</body>
</html>