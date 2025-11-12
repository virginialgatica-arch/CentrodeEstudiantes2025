<?php
session_start();
$current = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>¿Qué es? - Conexión Estudiantil</title>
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
            color: #003366;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            animation: bg-move 10s infinite alternate;
        }

        @keyframes bg-move {
            0% { background-position: left; }
            100% { background-position: right; }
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
            margin-top: 110px;
            display: flex;
            justify-content: center;
            align-items: flex-start;
            padding: 40px;
            gap: 50px;
            flex-wrap: wrap;
        }

        .contenedor-quees {
            background: rgba(255, 255, 255, 0.9);
            border-radius: 25px;
            padding: 40px;
            box-shadow: 0 0 20px rgba(0, 51, 102, 0.2);
            max-width: 850px;
            width: 70%;
            animation: aparecer 1.5s ease;
        }

        @keyframes aparecer {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .contenedor-quees h1 {
            text-align: center;
            color: #004c99;
            font-size: 2.5rem;
            margin-bottom: 30px;
            text-shadow: 0 0 8px rgba(0, 102, 204, 0.2);
        }

        .qa {
            background: #f5faff;
            border-left: 6px solid #66a3ff;
            margin-bottom: 20px;
            padding: 15px 20px;
            border-radius: 12px;
            transition: all 0.3s ease;
        }

        .qa:hover {
            transform: scale(1.02);
            background: #eaf3ff;
        }

        .question {
            font-weight: bold;
            color: #003366;
            margin-bottom: 5px;
        }

        .answer {
            color: #004c99;
            line-height: 1.6;
        }

        /* 🎨 PERSONAJE ANIMADO (lado izquierdo) */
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

        .logo-footer p {
            font-size: 1.2rem;
            font-weight: bold;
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
    <!-- 🔹 Header -->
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
        <!-- 🎨 Personaje a la izquierda -->
        <img src="img/quees_personaje.png" alt="Personaje escribiendo en pizarra" class="personaje">

        <div class="contenedor-quees">
            <h1>¿Qué es un Centro de Estudiantes?</h1>

            <?php 
            $preguntas = [
                ["¿Qué es un centro de estudiantes?", "Es un grupo formado por alumnos que representa a todos los estudiantes de la escuela."],
                ["¿Cuál es la función principal?", "Defender los derechos de los alumnos y organizar actividades que mejoren la vida escolar."],
                ["¿Por qué es importante?", "Porque permite que los alumnos tengan voz y participen en las decisiones del colegio."],
                ["¿Quiénes pueden formar parte?", "Todos los estudiantes de la escuela pueden participar o ser parte de algún grupo o comisión."],
                ["¿Cómo se eligen los representantes?", "Se eligen a través de elecciones en las que votan todos los alumnos del colegio."],
                ["¿Cuánto dura el mandato?", "Generalmente dura un año, aunque puede variar según la escuela."],
                ["¿Qué requisitos hay para ser candidato/a?", "Ser alumno regular, tener buena conducta y compromiso con el grupo."],
                ["¿Qué tipo de actividades organiza?", "Jornadas, campañas solidarias, eventos culturales, torneos, charlas o ferias escolares."],
                ["¿Qué se podría hacer para que más estudiantes se involucren?", "Difundir mejor sus proyectos, escuchar ideas de todos y hacer actividades que los motiven."]
            ];

            foreach ($preguntas as $qa): ?>
                <div class="qa">
                    <div class="question"><?= $qa[0] ?></div>
                    <div class="answer"><?= $qa[1] ?></div>
                </div>
            <?php endforeach; ?>
        </div>
    </main>

    <!-- 🔹 Footer -->
    <?php include 'footer.php'; ?>
</body>
</html>
