<?php
// Archivo de conexión a la base de datos

$host = "localhost";
$user = "root";
$password = "";
$db = "login_db";

// Crear conexión
$conn = new mysqli($host, $user, $password, $db);

// Verificar conexión
if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}
?>