<?php
session_start();    // iniciar sesión

// Solo eliminamos la variable de usuario
unset($_SESSION['usuario']);  

// Opcional: si usas un flag de login
// $_SESSION['loggeado'] = false;

header("Location: index.php"); // redirigir al inicio
exit;
?>
