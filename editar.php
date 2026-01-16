<?php
// editar.php
require 'config.php';
$token = getTokenFile();
$id = $_GET['id'] ?? null;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $data = [
        "id" => (int)$_POST['id'],
        "name" => $_POST['name'],
        "description" => $_POST['description'],
        "price" => (float)$_POST['price']
    ];

    $ch = curl_init("$API_URL/Products/$id");
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "PUT");
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json',
        'Authorization: Bearer ' . $token
    ]);
    
    curl_exec($ch);
    $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($status == 204 || $status == 200) {
        header("Location: index.php?msg=actualizado");
    }
}

// Cargar datos para el formulario
$ch = curl_init("$API_URL/Products/$id");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Authorization: Bearer ' . $token]);
$p = json_decode(curl_exec($ch), true);
curl_close($ch);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Editar Producto</title>
</head>
<body class="container py-5">
    <div class="card mx-auto" style="max-width: 500px;">
        <div class="card-body">
            <h3>Editar Producto #<?php echo $id; ?></h3>
            <form method="POST">
                <input type="hidden" name="id" value="<?php echo $p['id']; ?>">
                <div class="mb-3">
                    <label>Nombre</label>
                    <input type="text" name="name" class="form-control" value="<?php echo $p['name']; ?>" required>
                </div>
                <div class="mb-3">
                    <label>Descripción</label>
                    <textarea name="description" class="form-control"><?php echo $p['description']; ?></textarea>
                </div>
                <div class="mb-3">
                    <label>Precio</label>
                    <input type="number" step="0.01" name="price" class="form-control" value="<?php echo $p['price']; ?>" required>
                </div>
                <button type="submit" class="btn btn-warning">Actualizar</button>
                <a href="index.php" class="btn btn-secondary">Cancelar</a>
            </form>
        </div>
    </div>
</body>
</html>