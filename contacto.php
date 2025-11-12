<?php
session_start();
$current = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Contacto - Conexión Estudiantil</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        body {
            background: linear-gradient(120deg, #a1c4fd, #c2e9fb);
            color: #003366;
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 0;
        }

        header {
            position: fixed;
            top: 0;
            width: 100%;
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
            z-index: 100;
        }

        nav ul {
            list-style: none;
            display: flex;
            justify-content: center;
            gap: 30px;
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
            text-shadow: 0 0 10px #80d0ff;
        }

        main {
            padding-top: 120px;
            text-align: center;
        }

        h1 {
            font-size: 2.8rem;
            margin-bottom: 10px;
        }

        p.subtitulo {
            font-size: 1.2rem;
            color: #004c99;
            margin-bottom: 40px;
        }

        .contacto-container {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 30px;
        }

        .redes {
            display: flex;
            justify-content: center;
            gap: 40px;
            margin-top: 20px;
            flex-wrap: wrap;
        }

        .redes a {
            text-decoration: none;
            color: #003366;
            transition: transform 0.3s;
        }

        .redes a:hover {
            transform: scale(1.1);
        }

        .redes img {
            width: 70px;
            height: 70px;
        }

        footer {
            background: #003366;
            color: white;
            text-align: center;
            padding: 25px 0;
            margin-top: 60px;
        }
    </style>
</head>
<body>

<header>
    <nav>
        <ul>
            <li><a href="index.php" class="<?= ($current == 'index.php') ? 'active' : '' ?>">Inicio</a></li>
            <li><a href="quees.php" class="<?= ($current == 'quees.php') ? 'active' : '' ?>">¿Qué es?</a></li>
            <li><a href="noticias.php" class="<?= ($current == 'noticias.php') ? 'active' : '' ?>">Noticias</a></li>
            <li><a href="listas.php" class="<?= ($current == 'listas.php') ? 'active' : '' ?>">Listas</a></li>
            <li><a href="contacto.php" class="<?= ($current == 'contacto.php') ? 'active' : '' ?>">Contacto</a></li>
        </ul>
    </nav>
</header>

<main>
    <h1>Contacto</h1>
    <p class="subtitulo">Seguinos en nuestras redes oficiales</p>

    <div class="contacto-container">
        <div class="redes">
            <a href="https://m.facebook.com/Esctec28/" target="_blank">
                <img src="img/facebook.png" alt="Facebook">
            </a>
            <a href="https://www.instagram.com/esctec28/" target="_blank">
                <img src="img/instagram.png" alt="Instagram">
            </a>
            <a href="https://m.youtube.com/@LaTecnica.28/streams" target="_blank">
                <img src="img/youtube.png" alt="YouTube">
            </a>
        </div>
    </div>
</main>

<footer>
    <p>© 2025 Conexión Estudiantil | Escuela Técnica N°28</p>
</footer>

</body>
</html>


