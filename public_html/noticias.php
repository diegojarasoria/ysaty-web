<?php
require_once dirname(__DIR__) . '/ysaty_private/config.php';
$conexion = ysaty_db_connect();

function formatearFechaEspanol($fecha) {
    if (empty($fecha)) return '';
    try {
        $date = new DateTime($fecha);
        if (class_exists('IntlDateFormatter')) {
            $formatter = new IntlDateFormatter(
                'es_PY',
                IntlDateFormatter::LONG,
                IntlDateFormatter::NONE
            );
            return $formatter->format($date);
        }
        $meses = [1 => 'enero', 'febrero', 'marzo', 'abril', 'mayo', 'junio', 'julio', 'agosto', 'septiembre', 'octubre', 'noviembre', 'diciembre'];
        return $date->format('d') . ' de ' . $meses[(int)$date->format('n')] . ' de ' . $date->format('Y');
    } catch (Exception $e) {
        return date("d/m/Y", strtotime($fecha));
    }
}

// Configuración de paginación para escalabilidad
$por_pagina = 9;
$pagina_actual = isset($_GET['p']) ? max(1, (int)$_GET['p']) : 1;
$offset = ($pagina_actual - 1) * $por_pagina;

$total_noticias = 0;
$resultado = false;

if ($conexion) {
    $res_total = mysqli_query($conexion, "SELECT COUNT(*) AS total FROM noticias");
    if ($res_total) {
        $fila_total = mysqli_fetch_assoc($res_total);
        $total_noticias = (int)($fila_total['total'] ?? 0);
    }

    $consulta = "SELECT * FROM noticias ORDER BY id DESC LIMIT $por_pagina OFFSET $offset";
    $resultado = mysqli_query($conexion, $consulta);
}

$total_paginas = max(1, (int)ceil($total_noticias / $por_pagina));

$titulo_pagina      = 'Noticias y Novedades - Colegio Nacional EMD Ysaty';
$descripcion_pagina = 'Enterate de las últimas noticias, comunicados oficiales, eventos, actividades y logros de toda la comunidad educativa del Colegio Ysaty.';
$url_canonica       = 'https://ysaty.com.py/noticias';
$css_pagina         = 'css/pages/noticias.css';


include __DIR__ . '/includes/head.php';
?>
<body>

<?php include __DIR__ . '/includes/header.php'; ?>

<section class="hero-noticias">
    <h1 data-aos="fade-down" data-aos-delay="100">Noticias y Eventos</h1>
    <p data-aos="fade-up" data-aos-delay="300" style="margin-top: 10px;">Enterate de todo lo que sucede en nuestra comunidad educativa</p>
</section>

<main class="contenedor">
    <div class="noticias-grid">
        <?php 
        if ($resultado && mysqli_num_rows($resultado) > 0) {
            $delay = 100;
            while ($noticia = mysqli_fetch_assoc($resultado)) { 
                $id_noticia = (int)$noticia['id'];
                $fecha_formateada = formatearFechaEspanol($noticia['fecha_publicacion'] ?? '');
        ?>
            <article class="noticia-tarjeta" data-aos="fade-up" data-aos-delay="<?= $delay ?>">
                <div class="noticia-img">
                    <a href="articulo.php?id=<?= $id_noticia ?>">
                        <img src="<?= htmlspecialchars($noticia['imagen'] ?? '', ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($noticia['titulo'] ?? '', ENT_QUOTES, 'UTF-8') ?>" loading="lazy">
                    </a>
                </div>
                <div class="noticia-detalles">
                    <div class="meta-datos">
                        <span class="categoria"><?= htmlspecialchars($noticia['categoria'] ?? '', ENT_QUOTES, 'UTF-8') ?></span>
                        <span class="fecha"><?= htmlspecialchars($fecha_formateada, ENT_QUOTES, 'UTF-8') ?></span>
                    </div>
                    <h2 class="noticia-titulo"><?= htmlspecialchars($noticia['titulo'] ?? '', ENT_QUOTES, 'UTF-8') ?></h2>
                    <p class="noticia-desc"><?= htmlspecialchars($noticia['descripcion'] ?? '', ENT_QUOTES, 'UTF-8') ?></p>
                    <a href="articulo.php?id=<?= $id_noticia ?>" class="leer-mas">Leer más <i class="fas fa-arrow-right"></i></a>
                </div>
            </article>
        <?php 
                $delay = ($delay >= 400) ? 100 : $delay + 100; 
            }
        } else {
            echo "<p style='text-align: center; grid-column: 1 / -1; color: #666; padding: 40px 0;'>Aún no hay noticias publicadas en esta sección.</p>";
        }
        ?>
    </div>

    <?php if ($total_paginas > 1): ?>
        <nav class="paginacion-noticias" aria-label="Paginación de noticias" style="display: flex; justify-content: center; gap: 10px; margin-top: 40px; flex-wrap: wrap;">
            <?php for ($i = 1; $i <= $total_paginas; $i++): ?>
                <a href="noticias?p=<?= $i ?>" style="padding: 8px 16px; border-radius: 6px; text-decoration: none; font-weight: 600; <?= ($i === $pagina_actual) ? 'background: #8b1a21; color: #fff;' : 'background: #f0f0f0; color: #333;' ?>">
                    <?= $i ?>
                </a>
            <?php endfor; ?>
        </nav>
    <?php endif; ?>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>