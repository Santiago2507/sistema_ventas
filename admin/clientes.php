<!DOCTYPE html>
<html lang="es">
<head>
    <!-- Configuración -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Clientes</title>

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
        <span class="navbar-brand">Gestión de Clientes</span>
        <a href="dashboard.php" class="btn btn-light">Volver</a>
    </div>
</nav>

<!-- ===================== -->
<!-- CONTENIDO -->
<!-- ===================== -->
<div class="container mt-5">

    <!-- Encabezado -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Lista de Clientes</h1>

        <!-- Botón -->
        <button class="btn btn-success">
            <i class="bi bi-person-plus"></i> Registrar Cliente
        </button>
    </div>

    <!-- Tabla -->
    <table class="table table-bordered table-striped">

        <!-- Cabecera -->
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Correo</th>
                <th>Teléfono</th>
                <th>Acciones</th>
            </tr>
        </thead>

        <!-- Datos -->
        <tbody>

            <tr>
                <td>1</td>
                <td>Juan Pérez</td>
                <td>juan@email.com</td>
                <td>77777777</td>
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
                <td>María López</td>
                <td>maria@email.com</td>
                <td>78888888</td>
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
                <td>Carlos Gómez</td>
                <td>carlos@email.com</td>
                <td>79999999</td>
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
    <p>Gestión de Clientes - Sprint 1</p>
</footer>

</body>
</html>