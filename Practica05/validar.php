<?php

session_start();

require "conexion.php";
/** @var mysqli $conexion */

$email = trim($_POST["email"] ?? "");
$password = $_POST["password"] ?? "";

$sql = "SELECT id, nombre, password
        FROM usuarios
        WHERE email = ? AND status = 1";

$stmt = mysqli_prepare($conexion, $sql);
mysqli_stmt_bind_param($stmt, "s", $email);
mysqli_stmt_execute($stmt);

$resultado = mysqli_stmt_get_result($stmt);
$usuario = mysqli_fetch_assoc($resultado);

$login_valido = false;

if ($usuario) {
    // 1. Verificar con password_verify (usuarios nuevos)
    if (password_verify($password, $usuario["password"])) {
        $login_valido = true;
    } 
    // 2. Verificar con MD5 (usuarios insertados manualmente en SQL)
    elseif ($usuario["password"] === md5($password)) {
        $login_valido = true;
    }
}

if ($login_valido) {
    session_regenerate_id(true);

    $_SESSION["id"] = $usuario["id"];
    $_SESSION["nombre"] = $usuario["nombre"];

    header("Location: dashboard.php");
    exit();
} else {
    echo "Correo o contraseña incorrectos.";
    echo "<br><br><a href='index.php'>Intentar de nuevo</a>";
}

mysqli_close($conexion);

?>