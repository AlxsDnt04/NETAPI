<?php
require_once 'config.php';
$token = getTokenFile();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Cliente API Productos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="index.php">Mi Tienda API</a>
            <?php if ($token): ?>
                <a href="cerrar.php" class="btn btn-outline-danger">Cerrar Sesión</a>
            <?php endif; ?>
        </div>
    </nav>

    <div class="container">
        <?php if (!$token): ?>
            <div class="row justify-content-center">
                <div class="col-md-4">
                    <div class="card shadow">
                        <div class="card-body">
                            <h3 class="card-title text-center">Login</h3>
                            <form action="auth.php" method="POST">
                                <div class="mb-3">
                                    <label>Email</label>
                                    <input type="email" name="email" class="form-control" value="admin@test.com" required>
                                </div>
                                <div class="mb-3">
                                    <label>Password</label>
                                    <input type="password" name="password" class="form-control" value="123456" required>
                                </div>
                                <button type="submit" class="btn btn-primary w-100">Entrar</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <div class="d-flex justify-content-between mb-3">
                <h2>Mis Productos</h2>
                <a href="crear.php" class="btn btn-success">+ Nuevo Producto</a>
            </div>
            <?php include 'listar.php'; ?>
        <?php endif; ?>
    </div>
</body>
</html>