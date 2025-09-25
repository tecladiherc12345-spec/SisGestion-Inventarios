<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Sistema de Ventas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .menu-card {
            transition: transform 0.3s;
        }
        .menu-card:hover {
            transform: translateY(-5px);
        }
    </style>
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="#">Sistema de Ventas</a>
            <div class="navbar-text text-white">
                Bienvenido, <?php echo htmlspecialchars($_SESSION['usuario']); ?>
                <a href="cerrar_sesion.php" class="btn btn-outline-light btn-sm ms-3">Cerrar sesión</a>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <div class="row g-4">
            <!-- Tarjeta de Ventas -->
            <div class="col-md-6 col-lg-4">
                <div class="card menu-card h-100">
                    <div class="card-body text-center">
                        <i class="fas fa-shopping-cart fa-3x text-primary mb-3"></i>
                        <h5 class="card-title">Ventas</h5>
                        <p class="card-text">Gestionar ventas y facturación</p>
                        <a href="ventas/index.php" class="btn btn-primary">Acceder</a>
                    </div>
                </div>
            </div>

            <!-- Tarjeta de Productos -->
            <div class="col-md-6 col-lg-4">
                <div class="card menu-card h-100">
                    <div class="card-body text-center">
                        <i class="fas fa-box fa-3x text-success mb-3"></i>
                        <h5 class="card-title">Productos</h5>
                        <p class="card-text">Administrar inventario de productos</p>
                        <a href="productos/index.php" class="btn btn-success">Acceder</a>
                    </div>
                </div>
            </div>

            <!-- Tarjeta de Clientes -->
            <div class="col-md-6 col-lg-4">
                <div class="card menu-card h-100">
                    <div class="card-body text-center">
                        <i class="fas fa-users fa-3x text-info mb-3"></i>
                        <h5 class="card-title">Clientes</h5>
                        <p class="card-text">Gestionar información de clientes</p>
                        <a href="clientes/index.php" class="btn btn-info">Acceder</a>
                    </div>
                </div>
            </div>

            <!-- Tarjeta de Reportes -->
            <div class="col-md-6 col-lg-4">
                <div class="card menu-card h-100">
                    <div class="card-body text-center">
                        <i class="fas fa-chart-bar fa-3x text-warning mb-3"></i>
                        <h5 class="card-title">Reportes</h5>
                        <p class="card-text">Ver estadísticas y reportes</p>
                        <a href="reportes/index.php" class="btn btn-warning">Acceder</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
