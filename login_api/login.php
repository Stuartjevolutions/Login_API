<?php
// Incluir conexión
include("conexion.php");

// Obtener datos
$usuario = $_POST['usuario'];
$password = $_POST['password'];

// Consultar usuario
$sql = "SELECT * FROM usuarios WHERE usuario = '$usuario'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {

    // Obtener datos del usuario
    $row = $result->fetch_assoc();

    // Verificar contraseña
    if (password_verify($password, $row['password'])) {
        echo json_encode(["mensaje" => "Autenticación satisfactoria"]);
    } else {
        echo json_encode(["mensaje" => "Error en la autenticación"]);
    }

} else {
    echo json_encode(["mensaje" => "Error en la autenticación"]);
}

// Cerrar conexión
$conn->close();
?>