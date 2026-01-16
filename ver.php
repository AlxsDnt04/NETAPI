<?php
require 'config.php';
$token = getTokenFile();
$id = $_GET['id'] ?? null;

if (!$id) die("ID no proporcionado");

$ch = curl_init("$API_URL/Products/$id");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Authorization: Bearer ' . $token]);

$response = curl_exec($ch);
$p = json_decode($response, true);
curl_close($ch);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Detalles del Producto</title>
</head>
<body class="container py-5">
    <div class="card shadow mx-auto" style="max-width: 600px;">
        <div class="card-header bg-primary text-white">
            <h3>Detalles del Producto</h3>
        </div>
        <div class="card-body">
            <p><strong>ID:</strong> <?php echo $p['id']; ?></p>
            <p><strong>Nombre:</strong> <?php echo $p['name']; ?></p>
            <p><strong>Descripción:</strong> <?php echo $p['description']; ?></p>
            <p><strong>Precio:</strong> $<?php echo number_format($p['price'], 2); ?></p>
        </div>
        <div class="card-footer">
            <a href="index.php" class="btn btn-secondary">Volver al listado</a>
        </div>
    </div>
</body>
</html>