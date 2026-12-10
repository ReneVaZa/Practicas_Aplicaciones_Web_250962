<?php
session_start();

// Si ya tiene sesión activa, redirige al panel principal
if (isset($_SESSION['usuario_id'])) {
    header('Location: panel.php');
    exit;
}

$error = $_SESSION['error_login'] ?? '';
unset($_SESSION['error_login']);

$registroExitoso = isset($_GET['registro']) && $_GET['registro'] === 'ok';
$emailPrevio = $_SESSION['email_login'] ?? '';
unset($_SESSION['email_login']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Iniciar Sesión</title>
</head>
<body>

    <h2>Iniciar Sesión</h2>

    <?php if ($registroExitoso): ?>
        <p>Registro completado. Ya puedes iniciar sesión.</p>
    <?php endif; ?>

    <?php if ($error !== ''): ?>
        <p><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></p>
    <?php endif; ?>

    <form action="validar.php" method="POST">

        <label for="email">Correo electrónico:</label>
        <input
            type="email"
            id="email"
            name="email"
            value="<?php echo htmlspecialchars($emailPrevio, ENT_QUOTES, 'UTF-8'); ?>"
            required
        >

        <br><br>

        <label for="password">Contraseña:</label>
        <input type="password" id="password" name="password" required>

        <br><br>

        <button type="submit">Ingresar</button>

    </form>

    <p>
        ¿No tienes una cuenta?
        <a href="registro.php">Regístrate aquí</a>
    </p>

</body>
</html>