<?php
unlink('token.txt'); // Elimina el archivo que contiene el token
echo "Sesión cerrada";
header("Location: index.php"); // Redirige al usuario al índice
?>