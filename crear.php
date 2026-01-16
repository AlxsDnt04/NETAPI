<?php
require 'config.php';
$token = getTokenFile();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $data = [
        "name" => $_POST['name'],
        "description" => $_POST['description'],
        "price" => (float)$_POST['price'],
        "stock" => (int)$_POST['stock']
    ];

    $ch = curl_init("$API_URL/Products");
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json',
        'Authorization: Bearer ' . $token
    ]);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    
    $response = curl_exec($ch);
    $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($status == 201) {
        header("Location: index.php?msg=creado");
    } else {
        $error = "Error al crear: " . $response;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Crear Producto</title>
</head>
<body class="container py-5">
    <div class="card mx-auto" style="max-width: 500px;">
        <div class="card-body">
            <h3>Nuevo Producto</h3>
            <form method="POST">
                <input type="text" name="name" class="form-control mb-2" placeholder="Nombre" required>
                <textarea name="description" class="form-control mb-2" placeholder="Descripción"></textarea>
                <input type="number" step="0.01" name="price" class="form-control mb-2" placeholder="Precio" required>
                <input type="number" name="stock" class="form-control mb-3" placeholder="Stock" required>
                <button type="submit" class="btn btn-primary">Guardar</button>
                <a href="index.php" class="btn btn-secondary">Volver</a>
            </form>
        </div>
    </div>
</body>
</html>