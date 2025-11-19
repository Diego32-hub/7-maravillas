<?php
session_start();
require_once 'User.php';

$error_message = '';

// 1. Redirigir si ya está logueado
if (isset($_SESSION['user_logged_in']) && $_SESSION['user_logged_in'] === true) {
    header('Location: index.php');
    exit;
}

// 2. Procesar el formulario si fue enviado
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['login-email'] ?? ''; 
    $password = $_POST['login-password'] ?? '';

    $userModel = new User();
    $loggedInUser = $userModel->login($username, $password);

    if ($loggedInUser) {
        $_SESSION['user_logged_in'] = true;
        $_SESSION['user_id'] = $loggedInUser->id_usu;
        $_SESSION['user_name'] = $loggedInUser->usuario; 
        
        header('Location: index.php');
        exit;
    } else {
        $error_message = 'Credenciales incorrectas. Verifique su usuario y contraseña.';
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body class="auth-body">
    <?php
    // Incluye la estructura HTML del formulario
    include 'login_form.html';

    // Inyecta el mensaje de error si existe, usando JavaScript o buscando el placeholder
    if ($error_message) {
        echo '<script>
            document.querySelector(".error-placeholder").classList.add("error-message");
            document.querySelector(".error-placeholder").innerHTML = "' . $error_message . '";
        </script>';
    }
    ?>
</body>
</html>