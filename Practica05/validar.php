<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$_SESSION['email_login'] = $email;

if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $password === '') {
    $_SESSION['error_login'] = 'Ingresa un correo y contraseña válidos.';
    header('Location: index.php');
    exit;
}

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

    $stmt = $pdo->prepare(
        'SELECT id, nombre, password FROM usuarios WHERE email = :email LIMIT 1'
    );
    $stmt->execute(['email' => $email]);
    $usuario = $stmt->fetch();

    if (!$usuario || !password_verify($password, $usuario['password'])) {
        $_SESSION['error_login'] = 'Correo o contraseña incorrectos.';
        header('Location: index.php');
        exit;
    }

    // Regenera el ID de sesión para mayor seguridad
    session_regenerate_id(true);
    unset($_SESSION['email_login']);

    $_SESSION['usuario_id'] = $usuario['id'];
    $_SESSION['usuario_nombre'] = $usuario['nombre'];

    header('Location: panel.php');
    exit;
} catch (PDOException $e) {
    $_SESSION['error_login'] = 'Error al intentar iniciar sesión.';
    header('Location: index.php');
    exit;
}