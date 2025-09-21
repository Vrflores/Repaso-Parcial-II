<?php
$servername = "127.0.0.1";
$username = "root";   // Cambiar si tienes otro usuario
$password = "Victor1234";       // Cambiar si tienes contraseña
$dbname = "db_tienda";

// Crear conexión
$conn = new mysqli($servername, $username, $password, $dbname);

// Verificar conexión
if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}
?>
