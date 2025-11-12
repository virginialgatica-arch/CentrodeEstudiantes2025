<?php
include("conexion.php");
session_start();
$current = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Listas - Conexión Estudiantil</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        /* --- Estilos generales --- */
        body {
            background: linear-gradient(180deg, #e6f3ff, #c8e0ff);
            color: #003366;
            font-family: "Poppins", sans-serif;
            margin: 0;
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

        main {
            padding: 120px 20px 60px;
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
        }

        h1 {
            color: #004c99;
            font-size: 2.5rem;
            margin-bottom: 30px;
            text-shadow: 0 0 8px #a1c4fd;
        }

        .listas-section {
            display: flex;
            justify-content: center;
            align-items: flex-start;
            flex-wrap: wrap;
            gap: 40px;
            width: 90%;
            max-width: 1200px;
        }

        .personaje {
            flex: 1;
            min-width: 280px;
            max-width: 350px;
            display: flex;
            justify-content: center;
            align-items: center;
            animation: flotar 3s ease-in-out infinite;
        }

        .personaje img {
            width: 100%;
            max-width: 300px;
        }

        @keyframes flotar {
            0% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
            100% { transform: translateY(0); }
        }

        .listas-container {
            flex: 2;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
            width: 100%;
        }

        .lista-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 0 15px rgba(0, 51, 102, 0.2);
            padding: 20px;
            text-align: center;
            transition: all 0.3s ease;
        }

        .lista-card:hover {
            transform: scale(1.05);
            background: #f5faff;
        }

        /* 🔹 Listas horizontales (2022 y 2024) */
        .lista-card img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-radius: 10px;
            border: 3px solid #66a3ff;
        }

        /* 🔹 Lista 2023 vertical y más angosta */
        .lista-card.lista-2023 {
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .lista-card.lista-2023 img {
            width: 60%;      /* más angosta */
            height: 420px;   /* más alta */
            object-fit: contain;
            border-radius: 10px;
            border: 3px solid #66a3ff;
            background-color: #f0f8ff;
            padding: 10px;
        }

        .lista-card h2 {
            color: #004c99;
            margin-top: 15px;
        }

        footer {
            margin-top: 60px;
            background: #003366;
            color: white;
            display: flex;
            justify-content: space-around;
            padding: 40px 0;
            flex-wrap: wrap;
        }

        footer h4 {
            margin-bottom: 10px;
            text-transform: uppercase;
        }

        footer a {
            color: #a1c4fd;
            text-decoration: none;
        }

        footer a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <!-- 🔹 Header / menú superior -->
    <header>
        <nav>
            <ul>
                <li><a href="index.php" class="<?= $current === 'index.php' ? 'active' : '' ?>">Inicio</a></li>
                <li><a href="quees.php" class="<?= $current === 'quees.php' ? 'active' : '' ?>">¿Qué es?</a></li>
                <li><a href="listas.php" class="<?= $current === 'listas.php' ? 'active' : '' ?>">Listas</a></li>
                <li><a href="noticias.php" class="<?= $current === 'noticias.php' ? 'active' : '' ?>">Noticias</a></li>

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
        <h1>Listas del Centro de Estudiantes</h1>

        <div class="listas-section">
            <!-- 🧍‍♀️ Personaje -->
            <div class="personaje">
                <img src="img/personaje_listas.png" alt="Personaje señalando listas">
            </div>

            <!-- 📋 Listas -->
            <div class="listas-container">
                <div class="lista-card">
                    <img src="img/lista2022.png" alt="Lista 2022">
                    <h2>Lista 2022</h2>
                </div>

                <div class="lista-card lista-2023">
                    <img src="img/lista2023.png" alt="Lista 2023">
                    <h2>Lista 2023</h2>
                </div>

                <div class="lista-card">
                    <img src="img/lista2024.png" alt="Lista 2024">
                    <h2>Lista 2024</h2>
                </div>
            </div>
        </div>
    </main>

    <!-- 🔹 Pie de página -->
    <?php include 'footer.php'; ?>
</body>
</html>






