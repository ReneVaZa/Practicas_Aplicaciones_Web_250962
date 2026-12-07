<?php

session_start();

if (!isset($_SESSION["id"])) {
    header("Location: index.php");
    exit();
}

require "conexion.php";

// Recibir ID del usuario
$id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);

if (!$id) {
    die("ID de usuario no válido.");
}

// Cambiar estado
$sql = "UPDATE usuarios
        SET status = IF(status = 1, 0, 1)
        WHERE id = ?
        AND status IN (0, 1)";

$stmt = mysqli_prepare($conexion, $sql);

mysqli_stmt_bind_param($stmt, "i", $id);

mysqli_stmt_execute($stmt);

mysqli_close($conexion);

// Regresar al listado
header("Location: usuarios.php");
exit();

?>