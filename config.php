<?php
$API_URL = "https://localhost:7244"; 
$TOKEN_FILE = "token.txt";

/**
 * Obtiene el token del archivo de texto.
 * Si el archivo no existe, devuelve una cadena vacía.
 */
function getTokenFile() {
    global $TOKEN_FILE;
    if (file_exists($TOKEN_FILE)) {

        return trim(file_get_contents($TOKEN_FILE));
    }
    return "";
}

/**
 * Guarda el token recibido en el archivo de texto.
 */
function saveToken($token) {
    global $TOKEN_FILE;
    file_put_contents($TOKEN_FILE, $token);
}