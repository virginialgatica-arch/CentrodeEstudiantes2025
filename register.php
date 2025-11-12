<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST["email"];
    $password = $_POST["password"];

    // Guardamos usuario en sesión
    if (!isset($_SESSION['usuarios'])) {
        $_SESSION['usuarios'] = [];
    }

    // Verificar si el usuario ya existe
    if (isset($_SESSION['usuarios'][$email])) {
        $error = "El correo ya está registrado.";
    } else {
        $_SESSION['usuarios'][$email] = $password;
        // Redirigir al login después de registrarse
        header("Location: login.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro - Conexión Estudiantil</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <main class="form-container">
        <h2>Registrarse</h2>
        <?php if(isset($error)) echo "<p class='error'>$error</p>"; ?>
        <form method="POST">
            <label>Email:</label>
            <input type="email" name="email" required>
            <label>Contraseña:</label>
            <input type="password" name="password" required>
            <button type="submit">Registrar</button>
        </form>
        <p>¿Ya tenés una cuenta? <a href="login.php">Inicia sesión aquí</a></p>
    </main>
</body>
</html>
