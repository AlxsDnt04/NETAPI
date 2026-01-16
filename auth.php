<?php
// auth.php
require_once 'config.php';

// Los datos DEBEN coincidir con lo que funcionó en tu captura de Postman
$data = [
    "id" => 0,
    "username" => "Admin",
    "password" => "123456",
    "email" => "admin@test.com",
    "role" => "Administrador"
];

// Usamos la ruta que confirmaste que funciona: /Auth/login
$ch = curl_init("$API_URL/Auth/login");

curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json'
]);

curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

$result = json_decode($response, true);

if ($httpCode == 200 && isset($result['token'])) {
    saveToken($result['token']);
    // Redirigir al index para ver la lista de productos
    header("Location: index.php");
    exit;
} else {
    echo "<h3>Login fallido. Código: $httpCode</h3>";
    echo "<pre>Respuesta del servidor: " . htmlspecialchars($response) . "</pre>";
}
?>