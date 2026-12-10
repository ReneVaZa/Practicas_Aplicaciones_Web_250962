<?php
session_start();

if (!isset($_SESSION['registro_valido'])) {
    header('Location: registro.php');
    exit;
}

$datos = $_SESSION['registro_valido'];
unset($_SESSION['registro_valido']);

$host = 'localhost';
$db = 'tu_base_de_datos';
$user = 'tu_usuario';
$pass = 'tu_password';

try {
    $pdo = new PDO(
        "mysql:host={$host};dbname={$db};charset=utf8mb4",
        $user,
        $pass,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );

    // Verifica si el correo ya existe
    $stmt = $pdo->prepare('SELECT id FROM usuarios WHERE email = :email LIMIT 1');
    $stmt->execute(['email' => $datos['email']]);

    if ($stmt->fetch()) {
        exit('Ese correo electrónico ya está registrado. <a href="registro.php">Volver</a>');
    }

    // Inserta el nuevo usuario
    $insert = $pdo->prepare(
        'INSERT INTO usuarios (nombre, email, password) VALUES (:nombre, :email, :password)'
    );
    $insert->execute([
        'nombre' => $datos['nombre'],
        'email' => $datos['email'],
        'password' => $datos['password_hash'],
    ]);

    header('Location: index.php?registro=ok');
    exit;
} catch (PDOException $e) {
    exit('Error al guardar el usuario.');
}