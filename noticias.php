<?php
include("conexion.php");
session_start();

// Mostrar errores para depuración
error_reporting(E_ALL);
ini_set('display_errors', 1);

$adminEmail = "admin@gmail.com";
$archivoNoticias = __DIR__ . '/uploads/noticias.json';
$carpetaUpload = __DIR__ . '/uploads/';

// Crear carpeta uploads si no existe
if (!is_dir($carpetaUpload)) {
    mkdir($carpetaUpload, 0777, true);
}

// Cargar noticias existentes
if (file_exists($archivoNoticias)) {
    $contenidoArchivo = file_get_contents($archivoNoticias);
    $noticias = json_decode($contenidoArchivo, true);
    if (!is_array($noticias)) $noticias = []; // Si el JSON es inválido
} else {
    $noticias = [];
    file_put_contents($archivoNoticias, json_encode($noticias, JSON_PRETTY_PRINT)); // inicializar archivo vacío
}

// Subir noticia solo si es admin y se envió POST
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION['usuario']) && $_SESSION['usuario'] === $adminEmail) {
    $titulo = trim($_POST['titulo']);
    $contenido = trim($_POST['contenido']);

    $imagen = null;
    if (!empty($_FILES['imagen']['name'])) {
        $nombreArchivo = basename($_FILES['imagen']['name']);
        $ext = strtolower(pathinfo($nombreArchivo, PATHINFO_EXTENSION));
        $permitidas = ['jpg', 'jpeg', 'png', 'gif', 'mp4', 'mov', 'avi'];

        if (!in_array($ext, $permitidas)) {
            echo "Formato de imagen o video no permitido.";
            exit;
        }

        $ruta = $carpetaUpload . $nombreArchivo;
        if (move_uploaded_file($_FILES['imagen']['tmp_name'], $ruta)) {
            $imagen = 'uploads/' . $nombreArchivo; // ruta relativa para el navegador
        } else {
            echo "Error al subir la imagen o video.";
            exit;
        }
    }

    // Agregar noticia al array
    $noticias[] = [
        'titulo' => $titulo,
        'contenido' => $contenido,
        'imagen' => $imagen,
        'fecha' => date("d/m/Y H:i")
    ];

    // Guardar noticias en JSON
    if (file_put_contents($archivoNoticias, json_encode($noticias, JSON_PRETTY_PRINT)) === false) {
        echo "No se pudo guardar la noticia. Revisa permisos del archivo noticias.json.";
        exit;
    }

    // Redirigir para evitar duplicados
    header("Location: noticias.php");
    exit;
}

// Mostrar noticias más recientes primero
$noticias = array_reverse($noticias);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Noticias - Conexión Estudiantil</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        /* --- Estilo general de la sección Noticias --- */
        main {
            padding: 40px;
            font-family: 'Poppins', sans-serif;
        }

        /* Sección de encabezado con imagen y texto */
        .noticias-header {
            display: flex;
            align-items: center;
            gap: 30px;
            margin-bottom: 40px;
        }

        .noticias-header img {
            width: 230px;
            height: auto;
            flex-shrink: 0;
        }

        .noticias-header h1 {
            font-size: 2.3rem;
            color: #003366;
            margin-bottom: 10px;
        }

        .noticias-header p {
            color: #004c99;
            line-height: 1.6;
        }

        /* Formulario del admin */
        .foro-form {
            background: rgba(240, 248, 255, 0.8);
            padding: 20px;
            border-radius: 12px;
            margin-bottom: 40px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        /* Noticias desplegables */
        details {
            background: #f5faff;
            border-left: 5px solid #0077cc;
            padding: 10px 15px;
            border-radius: 8px;
            margin-bottom: 10px;
            transition: background 0.3s;
        }

        details:hover {
            background: #eaf3ff;
        }

        summary {
            font-weight: bold;
            cursor: pointer;
            color: #003366;
        }

        summary::-webkit-details-marker {
            color: #0077cc;
        }

        details p {
            margin-top: 10px;
            color: #004c99;
        }

        img[alt="Imagen noticia"] {
            display: block;
            margin-top: 10px;
            border-radius: 8px;
        }
    </style>
</head>
<body>
<header>
    <nav>
        <ul>
            <li><a href="index.php">Inicio</a></li>
            <li><a href="foro.php">Foro</a></li>
            <li><a href="noticias.php" class="active">Noticias</a></li>
            <?php if (isset($_SESSION['usuario'])): ?>
                <li><?= htmlspecialchars($_SESSION['usuario']) ?></li>
                <li><a href="logout.php">Cerrar sesión</a></li>
            <?php else: ?>
                <li><a href="login.php?redirect=noticias.php">Iniciar sesión</a></li>
            <?php endif; ?>
        </ul>
    </nav>
</header>

<main>
    <!-- Imagen y título -->
    <section class="noticias-header">
        <img src="img/noticias.png" alt="Personaje escribiendo en pizarra">
        <div>
            <h1>Noticias</h1>
            <p>Enterate de todas las novedades del Centro de Estudiantes y los próximos eventos escolares.</p>
        </div>
    </section>

    <!-- Formulario para agregar noticia (solo admin) -->
    <?php if (isset($_SESSION['usuario']) && $_SESSION['usuario'] === $adminEmail): ?>
        <section class="foro-form">
            <h2>Agregar nueva noticia</h2>
            <form method="POST" enctype="multipart/form-data">
                <label>Título:</label><br>
                <input type="text" name="titulo" required><br><br>

                <label>Contenido:</label><br>
                <textarea name="contenido" rows="5" required></textarea><br><br>

                <label>Imagen o video (opcional):</label><br>
                <input type="file" name="imagen" accept="image/*"><br><br>

                <button type="submit">Agregar noticia</button>
            </form>
        </section>
    <?php endif; ?>

    <hr>

    <!-- Noticias -->
    <section class="comentarios">
        <?php if (empty($noticias)): ?>
            <p>No hay noticias todavía.</p>
        <?php else: ?>
            <?php foreach ($noticias as $noticia): ?>
                <details>
                    <summary><?= htmlspecialchars($noticia['titulo']) ?> (<?= $noticia['fecha'] ?>)</summary>
                    <p><?= nl2br(htmlspecialchars($noticia['contenido'])) ?></p>
                    <?php if (!empty($noticia['imagen'])): ?>
                        <img src="<?= htmlspecialchars($noticia['imagen']) ?>" alt="Imagen noticia" style="max-width:300px;">
                    <?php endif; ?>
                </details>
            <?php endforeach; ?>
        <?php endif; ?>
    </section>
</main>
<?php include 'footer.php'; ?>
</body>
</html>


