<?php
// Incluir conexión
include("conexion.php");

// Obtener datos enviados por POST
$usuario = $_POST['usuario'];
$password = $_POST['password'];

// Encriptar contraseña
$passwordHash = password_hash($password, PASSWORD_DEFAULT);

// Insertar en la base de datos
$sql = "INSERT INTO usuarios (usuario, password) VALUES ('$usuario', '$passwordHash')";

if ($conn->query($sql) === TRUE) {
    echo json_encode(["mensaje" => "Usuario registrado correctamente"]);
} else {
    echo json_encode(["mensaje" => "Error al registrar usuario"]);
}

// Cerrar conexión
$conn->close();
?>