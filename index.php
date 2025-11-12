<?php
session_start();
$current = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Conexión Estudiantil</title>
    <link rel="stylesheet" href="styles.css">
    <!-- 🔹 Iconos de redes -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        /* 🌈 ESTILO GENERAL */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background: linear-gradient(120deg, #a1c4fd, #c2e9fb);
            color: #003366;
            overflow-x: hidden;
            min-height: 100vh;
            animation: bgmove 8s infinite alternate;
        }

        @keyframes bgmove {
            0% {background-position: left;}
            100% {background-position: right;}
        }

        /* 🔹 NAVBAR */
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

        /* 🌟 SECCIÓN PRINCIPAL (HERO) */
        .hero {
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: space-around;
            padding: 100px 40px;
            flex-wrap: wrap;
        }

        .hero-texto {
            max-width: 500px;
            text-align: center;
            animation: fadeIn 2s ease-in;
        }

        .hero-texto h1 {
            font-size: 3.5rem;
            letter-spacing: 1px;
            animation: fadeDown 1.5s ease-out;
        }

        .hero-texto p {
            font-size: 1.3rem;
            margin-top: 20px;
        }

        .frase {
            color: #004c99;
            font-style: italic;
            margin-top: 15px;
        }

        /* 🔸 IMAGEN DEL PERSONAJE */
        .hero-imagen {
            max-width: 400px;
            animation: flotar 3s ease-in-out infinite;
        }

        @keyframes fadeDown {
            from {opacity: 0; transform: translateY(-30px);}
            to {opacity: 1; transform: translateY(0);}
        }

        @keyframes fadeIn {
            from {opacity: 0;}
            to {opacity: 1;}
        }

        @keyframes flotar {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }

        /* 🔹 FOOTER */
        footer {
            background: #003366;
            color: white;
            display: flex;
            justify-content: space-around;
            align-items: flex-start;
            padding: 40px 0;
            flex-wrap: wrap;
            gap: 40px;
        }

        footer h4 {
            margin-bottom: 15px;
            text-transform: uppercase;
            color: #a1c4fd;
        }

        footer p {
            font-size: 0.95rem;
            line-height: 1.6;
        }

        .redes a {
            display: inline-block;
            margin: 0 10px;
            font-size: 28px;
            color: #a1c4fd;
            transition: all 0.3s ease;
        }

        .redes a:hover {
            color: #66b2ff;
            transform: scale(1.1);
        }

        .logo-footer {
            text-align: center;
        }

        .logo-footer img {
            width: 120px;
            border-radius: 15px;
            margin-bottom: 10px;
            box-shadow: 0 0 10px rgba(255,255,255,0.3);
        }

        .logo-footer p {
            font-weight: bold;
            color: #a1c4fd;
        }
    </style>
</head>
<body>

    <!-- 🔹 MENÚ -->
    <header>
        <nav>
            <ul>
                <li><a href="index.php" class="<?php echo ($current == 'index.php') ? 'active' : ''; ?>">Inicio</a></li>
                <li><a href="quees.php" class="<?php echo ($current == 'quees.php') ? 'active' : ''; ?>">¿Qué es?</a></li>
                <li><a href="noticias.php" class="<?php echo ($current == 'noticias.php') ? 'active' : ''; ?>">Noticias</a></li>
                <li><a href="listas.php" class="<?php echo ($current == 'listas.php') ? 'active' : ''; ?>">Listas</a></li>
                <li><a href="#contacto" class="<?php echo ($current == 'contacto.php') ? 'active' : ''; ?>">Contacto</a></li>
            </ul>
        </nav>
    </header>

    <!-- 🌟 HERO -->
    <section class="hero">
        <div class="hero-texto">
            <h1>Bienvenido a Conexión Estudiantil</h1>
            <p>Tu espacio digital para informarte, participar y hacer oír tu voz dentro del centro de estudiantes.</p>
            <p class="frase">“La unión hace la fuerza 💪”</p>

            <div class="foro-cta">
                <a href="foro.php" class="boton-foro">Ir al Foro</a>
            </div>
        </div>

        <img src="img/personaje_index.png" alt="Personaje animado" class="hero-imagen">
    </section>

    <!-- 🔹 CONTACTO -->
    <footer id="contacto">
        <div class="logo-footer">
            <img src="img/logo_institucion.png" alt="Logo de la institución">
            <p>Conexión Estudiantil</p>
        </div>

        <div>
            <h4>Contacto</h4>
            <p>Seguinos en nuestras redes sociales:</p>
            <div class="redes">
                <a href="https://www.facebook.com/Esctec28" target="_blank" title="Facebook"><i class="fab fa-facebook"></i></a>
                <a href="https://www.instagram.com/esctec28/" target="_blank" title="Instagram"><i class="fab fa-instagram"></i></a>
                <a href="https://www.youtube.com/@LaTecnica.28/streams" target="_blank" title="YouTube"><i class="fab fa-youtube"></i></a>
            </div>
        </div>

        <div>
            <h4>Centro de Estudiantes</h4>
            <p>Escuela Técnica N°28 • Edición 2025</p>
            <p>Email: contacto@conexionestudiantil.com</p>
        </div>
    </footer>
</body>
</html>





