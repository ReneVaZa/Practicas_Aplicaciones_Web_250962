<?php
session_start();
require_once "conexion.php";

$nombre = "Administrador";
$email = "admin@demo.com";
$password = password_hash("Admin123!", PASSWORD_DEFAULT);

$sql = "INSERT INTO usuarios (nombre, email, password)
        VALUES (?, ?, ?)";

$stmt = mysqli_prepare($conexion, $sql);

mysqli_stmt_bind_param(
    $stmt,
    "sss",
    $nombre,
    $email,
    $password
);

if (mysqli_stmt_execute($stmt)) {
    echo "Usuario creado correctamente";
} else {
    echo "No se pudo crear el usuario";
}

mysqli_close($conexion);

?>