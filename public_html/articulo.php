<?php
require_once dirname(__DIR__) . '/ysaty_private/config.php';
$conexion = ysaty_db_connect();

// Validación estricta del ID como entero positivo
$id_noticia = isset($_GET['id']) ? filter_var($_GET['id'], FILTER_VALIDATE_INT) : false;

if (!$id_noticia || $id_noticia <= 0 || !$conexion) {
    header("Location: noticias");
    exit();
}

// 1. Obtener la noticia mediante consulta preparada
$stmt = $conexion->prepare("SELECT * FROM noticias WHERE id = ? LIMIT 1");
if (!$stmt) {
    header("Location: noticias");
    exit();
}
$stmt->bind_param("i", $id_noticia);
$stmt->execute();
$resultado = $stmt->get_result();

if ($resultado && $resultado->num_rows > 0) {
    $noticia = $resultado->fetch_assoc();
} else {
    $stmt->close();
    header("Location: noticias");
    exit();
}
$stmt->close();

// Formateo de fecha en español
function formatearFechaArticulo($fecha) {
    if (empty($fecha)) return '';
    try {
        $date = new DateTime($fecha);
        if (class_exists('IntlDateFormatter')) {
            $formatter = new IntlDateFormatter('es_PY', IntlDateFormatter::LONG, IntlDateFormatter::NONE);
            return $formatter->format($date);
        }
        $meses = [1 => 'enero', 'febrero', 'marzo', 'abril', 'mayo', 'junio', 'julio', 'agosto', 'septiembre', 'octubre', 'noviembre', 'diciembre'];
        return $date->format('d') . ' de ' . $meses[(int)$date->format('n')] . ' de ' . $date->format('Y');
    } catch (Exception $e) {
        return date("d M, Y", strtotime($fecha));
    }
}

$fecha_formateada = formatearFechaArticulo($noticia['fecha_publicacion'] ?? '');

// 2. Obtener las imágenes de la galería mediante consulta preparada
$fotos = [];
$stmt_fotos = $conexion->prepare("SELECT ruta FROM noticias_imagenes WHERE noticia_id = ?");
if ($stmt_fotos) {
    $stmt_fotos->bind_param("i", $id_noticia);
    $stmt_fotos->execute();
    $res_fotos = $stmt_fotos->get_result();
    if ($res_fotos) {
        $fotos = $res_fotos->fetch_all(MYSQLI_ASSOC);
    }
    $stmt_fotos->close();
}

if (empty($fotos) && !empty($noticia['imagen'])) {
    $fotos[] = ['ruta' => $noticia['imagen']];
}

// Variables dinámicas para includes/head.php
$titulo_pagina      = ($noticia['titulo'] ?? 'Noticia') . ' - Colegio Nacional EMD Ysaty';
$descripcion_pagina = mb_substr(trim(preg_replace('/\s+/', ' ', strip_tags($noticia['descripcion'] ?? ''))), 0, 160) . '...';
$url_canonica       = 'https://ysaty.com.py/articulo.php?id=' . $id_noticia;
$imagen_og          = !empty($fotos[0]['ruta']) ? 'https://ysaty.com.py/' . ltrim($fotos[0]['ruta'], '/') : 'https://ysaty.com.py/assets/img/logoysaty.png';
$tipo_og            = 'article';
$css_pagina         = 'css/pages/articulo.css';

include __DIR__ . '/includes/head.php';
?>
<body>

<?php include __DIR__ . '/includes/header.php'; ?>

<main class="articulo-contenedor">
    <div class="articulo-cabecera" data-aos="fade-down">
        <h1 class="articulo-titulo"><?= htmlspecialchars($noticia['titulo'] ?? $titulo_limpio, ENT_QUOTES, 'UTF-8') ?></h1>
        <div class="articulo-meta">
            <span class="categoria"><?= htmlspecialchars($noticia['categoria'] ?? '', ENT_QUOTES, 'UTF-8') ?></span>
            <span class="fecha"><i class="far fa-calendar-alt"></i> <?= htmlspecialchars($fecha_formateada, ENT_QUOTES, 'UTF-8') ?></span>
        </div>
    </div>

    <?php if (!empty($fotos)): ?>
    <div class="slider-container" data-aos="zoom-in" data-aos-delay="100">
        <?php foreach ($fotos as $index => $foto): ?>
            <img src="<?= htmlspecialchars($foto['ruta'], ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars(($noticia['titulo'] ?? 'Noticia') . ' - Imagen ' . ($index + 1), ENT_QUOTES, 'UTF-8') ?>" class="slide <?= $index === 0 ? 'active' : '' ?>" <?= $index > 0 ? 'loading="lazy"' : '' ?>>
        <?php endforeach; ?>
        
        <?php if (count($fotos) > 1): ?>
            <button type="button" class="slider-btn prev" onclick="cambiarSlide(-1)" aria-label="Imagen anterior"><i class="fas fa-chevron-left"></i></button>
            <button type="button" class="slider-btn next" onclick="cambiarSlide(1)" aria-label="Siguiente imagen"><i class="fas fa-chevron-right"></i></button>
        <?php endif; ?>
    </div>
    <?php endif; ?>

    <div class="articulo-cuerpo" data-aos="fade-up" data-aos-delay="200">
        <?= nl2br(htmlspecialchars($noticia['descripcion'] ?? '', ENT_QUOTES, 'UTF-8')) ?>
    </div>

    <a href="noticias" class="btn-volver" data-aos="fade-up" data-aos-delay="300">
        <i class="fas fa-arrow-left"></i> Volver a Noticias
    </a>
</main>

<script>
    let slides = document.querySelectorAll('.slide');
    let currentSlide = 0;
    let slideInterval;

    function mostrarSlide(index) {
        if (slides.length === 0) return;
        slides[currentSlide].classList.remove('active');
        currentSlide = (index + slides.length) % slides.length;
        slides[currentSlide].classList.add('active');
    }

    function cambiarSlide(direccion) {
        if (slides.length <= 1) return;
        mostrarSlide(currentSlide + direccion);
        reiniciarIntervalo(); 
    }

    function iniciarIntervalo() {
        if (slides.length > 1) {
            slideInterval = setInterval(() => { cambiarSlide(1); }, 3000); 
        }
    }

    function reiniciarIntervalo() {
        clearInterval(slideInterval);
        iniciarIntervalo();
    }

    iniciarIntervalo();
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>