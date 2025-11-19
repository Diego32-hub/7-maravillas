<?php
session_start();
require_once 'User.php';

$message = '';

// 1. Redirigir si ya está logueado
if (isset($_SESSION['user_logged_in']) && $_SESSION['user_logged_in'] === true) {
    header('Location: index.php');
    exit;
}

// 2. Procesar el formulario si fue enviado
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['register-email'] ?? ''; 
    $password = $_POST['register-password'] ?? '';
    $confirm_password = $_POST['confirm-password'] ?? '';

    if ($password !== $confirm_password) {
        $message = '<p class="error-message">Las contraseñas no coinciden.</p>';
    } else {
        $userModel = new User();
        
        if ($userModel->register($username, $password)) {
            $message = '<p class="success-message">¡Registro exitoso! Por favor, <a href="login.php">inicie sesión</a> con su nueva cuenta.</p>';
        } else {
            $message = '<p class="error-message">Error al registrar. El usuario ya podría existir.</p>';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de Usuario</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body class="auth-body">
    <?php
    // Incluye la estructura HTML del formulario
    include 'register_form.html';

    // Inyecta el mensaje si existe, buscando el placeholder
    if ($message) {
        echo '<script>
            document.querySelector(".message-placeholder").innerHTML = "' . $message . '";
        </script>';
    }
    ?>
</body>
</html>