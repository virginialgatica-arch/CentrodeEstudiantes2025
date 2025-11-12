<?php
session_start();

// Guardar comentario solo si está logueado
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if(isset($_SESSION['usuario'])) {
        $mensaje = $_POST['mensaje'];
        $usuario = $_SESSION['usuario'];

        // Subida de imagen opcional
        $imagen = null;
        if (!empty($_FILES['imagen']['name'])) {
            $ruta = 'uploads/' . basename($_FILES['imagen']['name']);
            if (move_uploaded_file($_FILES['imagen']['tmp_name'], $ruta)) {
                $imagen = $ruta;
            }
        }

        // Guardar temporalmente los comentarios en sesión
        if (!isset($_SESSION['comentarios'])) {
            $_SESSION['comentarios'] = [];
        }
        $_SESSION['comentarios'][] = [
            'usuario' => $usuario,
            'mensaje' => $mensaje,
            'imagen' => $imagen
        ];
    } else {
        $error = "Debes registrarte o iniciar sesión para publicar un comentario.";
    }
}

$comentarios = $_SESSION['comentarios'] ?? [];
$current = basename($_SERVER['PHP_SELF']);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Foro - Conexión Estudiantil</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        /* 🌈 ESTILO GENERAL */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background: linear-gradient(135deg, #a1c4fd, #c2e9fb);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            animation: fondo-mov 10s infinite alternate;
            color: #003366;
        }

        @keyframes fondo-mov {
            0% { background-position: left; }
            100% { background-position: right; }
        }

        /* 🔹 NAVBAR */
        header nav {
            position: fixed;
            top: 0;
            width: 100%;
            background: rgba(255,255,255,0.9);
            backdrop-filter: blur(10px);
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
            z-index: 100;
        }

        nav ul {
            list-style: none;
            display: flex;
            justify-content: center;
            gap: 25px;
            padding: 15px;
        }

        nav a {
            text-decoration: none;
            color: #003366;
            font-weight: 600;
            font-size: 18px;
            transition: all 0.3s;
        }

        nav a:hover, nav a.active {
            color: #0077cc;
            text-shadow: 0 0 5px #80d0ff;
        }

        /* 🧭 CONTENIDO PRINCIPAL */
        main {
            margin-top: 120px;
            display: flex;
            justify-content: center;
            align-items: flex-start;
            padding: 40px;
            gap: 50px;
            flex-wrap: wrap;
        }

        /* 🎨 PERSONAJE DECORATIVO */
        .personaje {
            width: 280px;
            height: auto;
            animation: flotar 4s ease-in-out infinite;
            align-self: flex-start;
            flex-shrink: 0;
        }

        @keyframes flotar {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }

        /* 🗨️ SECCIÓN DEL FORO */
        .foro-container {
            background: rgba(255, 255, 255, 0.9);
            border-radius: 25px;
            box-shadow: 0 0 20px rgba(0, 51, 102, 0.2);
            padding: 40px;
            width: 70%;
            max-width: 900px;
        }

        .foro-container h1 {
            text-align: center;
            color: #004c99;
            font-size: 2.3rem;
            margin-bottom: 25px;
            text-shadow: 0 0 6px rgba(0, 102, 204, 0.2);
        }

        .foro-form textarea {
            width: 100%;
            height: 100px;
            padding: 10px;
            border-radius: 12px;
            border: 2px solid #80bfff;
            resize: none;
            font-size: 16px;
        }

        .foro-form input[type="file"] {
            margin-top: 10px;
        }

        .foro-form button {
            margin-top: 15px;
            background: #0077cc;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 12px;
            cursor: pointer;
            font-weight: bold;
            transition: 0.3s;
        }

        .foro-form button:hover {
            background: #005fa3;
            transform: scale(1.05);
        }

        .comentario {
            background: #f5faff;
            border-left: 6px solid #66a3ff;
            padding: 15px;
            margin: 20px 0;
            border-radius: 12px;
        }

        .comentario strong {
            color: #003366;
        }

        .img-comentario {
            display: block;
            margin-top: 10px;
            max-width: 100%;
            border-radius: 12px;
        }

        .error {
            color: red;
            text-align: center;
            font-weight: bold;
        }

        /* 🔹 FOOTER */
        footer {
            background: #003366;
            color: white;
            display: flex;
            justify-content: space-around;
            padding: 40px 0;
            flex-wrap: wrap;
            margin-top: 60px;
        }

        footer h4 {
            margin-bottom: 10px;
            text-transform: uppercase;
        }

        footer ul {
            list-style: none;
        }

        footer li {
            margin: 6px 0;
        }

        footer a {
            color: #a1c4fd;
            text-decoration: none;
        }

        footer a:hover {
            text-decoration: underline;
        }

        .logo-footer p {
            font-size: 1.2rem;
            font-weight: bold;
        }
    </style>
</head>

<body>
    <!-- 🔹 Navegación -->
    <header>
        <nav>
            <ul>
                <li><a href="index.php" class="<?= $current === 'index.php' ? 'active' : '' ?>">Inicio</a></li>
                <li><a href="quees.php" class="<?= $current === 'quees.php' ? 'active' : '' ?>">¿Qué es?</a></li>
                <li><a href="listas.php" class="<?= $current === 'listas.php' ? 'active' : '' ?>">Listas</a></li>
                <li><a href="noticias.php" class="<?= $current === 'noticias.php' ? 'active' : '' ?>">Noticias</a></li>
                <li><a href="foro.php" class="<?= $current === 'foro.php' ? 'active' : '' ?>">Foro</a></li>

                <?php if(isset($_SESSION['usuario'])): ?>
                    <li>Bienvenido, <?= htmlspecialchars($_SESSION['usuario']) ?></li>
                    <li><a href="logout.php">Cerrar sesión</a></li>
                <?php else: ?>
                    <li><a href="login.php" class="<?= $current === 'login.php' ? 'active' : '' ?>">Iniciar sesión</a></li>
                <?php endif; ?>
            </ul>
        </nav>
    </header>

    <!-- 🔹 Contenido principal -->
    <main>
        <!-- 🎨 Personaje decorativo -->
        <img src="img/personaje_foro.png" alt="Personaje foro" class="personaje">

        <!-- 🗨️ Foro -->
        <div class="foro-container">
            <h1>Foro de Conexión Estudiantil</h1>

            <?php if(isset($error)): ?>
                <p class="error"><?= $error ?></p>
            <?php endif; ?>

            <section class="foro-form">
                <?php if(isset($_SESSION['usuario'])): ?>
                    <form method="post" enctype="multipart/form-data">
                        <textarea name="mensaje" placeholder="Escribe tu comentario..." required></textarea><br>
                        <input type="file" name="imagen" accept="image/*"><br>
                        <button type="submit">Publicar</button>
                    </form>
                <?php else: ?>
                    <p class="error">Debes registrarte o iniciar sesión para publicar un comentario.</p>
                <?php endif; ?>
            </section>

            <section class="comentarios">
                <?php foreach($comentarios as $row): ?>
                    <div class="comentario">
                        <strong><?= htmlspecialchars($row['usuario']) ?></strong><br>
                        <p><?= nl2br(htmlspecialchars($row['mensaje'])) ?></p>
                        <?php if($row['imagen']): ?>
                            <img src="<?= $row['imagen'] ?>" alt="imagen subida" class="img-comentario">
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </section>
        </div>
    </main>

    <!-- 🔹 Footer -->
    <footer>
        <div class="contacto">
            <h4>Contactate con nosotros</h4>
            <ul>
                <li>Instagram</li>
                <li>Twitter</li>
                <li>Facebook</li>
            </ul>
        </div>

        <div class="enlaces">
            <h4>En esta página</h4>
            <ul>
                <li><a href="index.php">Inicio</a></li>
                <li><a href="quees.php">¿Qué es?</a></li>
                <li><a href="listas.php">Listas</a></li>
                <li><a href="noticias.php">Noticias</a></li>
                <li><a href="foro.php">Foro</a></li>
            </ul>
        </div>

        <div class="logo-footer">
            <p>Conexión Estudiantil</p>
        </div>
    </footer>
    <?php include 'footer.php'; ?>
</body>
</html>
