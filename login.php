<?php
include("conexion.php");
session_start();

// Página a la que volver después del login (por defecto index.php)
$redirect = $_GET['redirect'] ?? 'index.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST["email"];
    $password = $_POST["password"];
    $redirect = $_POST['redirect'] ?? 'index.php'; // desde el input oculto

    if (isset($_SESSION['usuarios'][$email]) && $_SESSION['usuarios'][$email] === $password) {
        $_SESSION['usuario'] = $email; // guardamos sesión del usuario logueado
        echo "<p class='success'>Inicio de sesión correcto. Redirigiendo...</p>";
        header("Refresh:1; url=$redirect"); // redirige a la página original después de 1s
        exit;
    } else {
        $error = "Correo o contraseña incorrectos.";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Iniciar Sesión - Conexión Estudiantil</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <main class="form-container">
        <h2>Iniciar Sesión</h2>
        <?php if(isset($error)) echo "<p class='error'>$error</p>"; ?>
        <form method="POST">
            <input type="hidden" name="redirect" value="<?= htmlspecialchars($redirect) ?>">

            <label>Email:</label>
            <input type="email" name="email" required>

            <label>Contraseña:</label>
            <input type="password" name="password" required>

            <button type="submit">Entrar</button>
        </form>
        <p>¿No tenés una cuenta? <a href="register.php">Registrate aquí</a></p>
    </main>
</body>
</html>
