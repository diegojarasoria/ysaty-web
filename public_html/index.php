<?php
require_once dirname(__DIR__) . '/ysaty_private/config.php';
require_once __DIR__ . '/includes/justas.php';

// Conexión a la base de datos sin exponer credenciales en la carpeta pública.
$conexion = ysaty_db_connect();

// Traemos la configuración de admisiones de forma segura
$anio_admision   = '2027';
$admision_estado = 'oculto';
$admision_fechas = '';

if ($conexion) {
    $query_config = mysqli_query($conexion, "SELECT clave, valor FROM configuracion WHERE clave IN ('anio_admision', 'admision_estado', 'admision_fechas')");
    if ($query_config) {
        while ($fila_config = mysqli_fetch_assoc($query_config)) {
            if ($fila_config['clave'] === 'anio_admision' && $fila_config['valor'] !== '') {
                $anio_admision = $fila_config['valor'];
            } elseif ($fila_config['clave'] === 'admision_estado') {
                $admision_estado = $fila_config['valor'];
            } elseif ($fila_config['clave'] === 'admision_fechas') {
                $admision_fechas = trim($fila_config['valor']);
            }
        }
    }
}

$justas_config = justas_get_config($conexion);
$justas_imagen_principal = justas_archivo_publico_existe($justas_config['imagen_hero'] ?? '')
    ? $justas_config['imagen_hero']
    : 'assets/img/justas/2026/justas-inauguracion.png';

// Traemos SOLO las últimas 3 noticias
$resultado_noticias = false;
if ($conexion) {
    $consulta_noticias = "SELECT * FROM noticias ORDER BY id DESC LIMIT 3";
    $resultado_noticias = mysqli_query($conexion, $consulta_noticias);
}

// Variables para includes/head.php
$titulo_pagina      = 'Colegio Nacional EMD Ysaty - Inicio';
$descripcion_pagina = 'Bienvenidos al Colegio Nacional E.M.D. Ysaty. Formación integral y excelencia académica en Asunción.';
$url_canonica       = 'https://ysaty.com.py/';
$css_pagina         = 'css/pages/index.css';

include __DIR__ . '/includes/head.php';
?>
<body>




<?php include __DIR__ . '/includes/header.php'; ?>

<main>
    <section class="seccion-hero">
        <div class="contenido-hero">
            <span class="hero-etiqueta" data-aos="fade-down" data-aos-delay="100"><i class="fas fa-star"></i> Educación pública de calidad</span>
            <h1 class="hero-titulo" data-aos="fade-down" data-aos-delay="150">Bienvenidos al Colegio Nacional EMD Ysaty</h1>
            <p class="hero-descripcion" data-aos="fade-up" data-aos-delay="250">Una institución comprometida con la excelencia académica y el desarrollo integral de nuestros estudiantes.</p>
            <div class="hero-acciones" data-aos="zoom-in" data-aos-delay="400">
                <a href="nosotros" class="btn-hero">Conocé nuestra institución <i class="fas fa-arrow-right" style="margin-left: 9px;"></i></a>
            </div>
            <div class="hero-datos" data-aos="fade-up" data-aos-delay="500">
                <div class="hero-dato"><strong>Desde 1980</strong>Formando generaciones</div>
                <div class="hero-dato"><strong>Asunción</strong>Comunidad Ysaty</div>
                <div class="hero-dato"><strong>Formación integral</strong>Académica y humana</div>
            </div>
        </div>
    </section>

    <section class="accesos-rapidos" aria-label="Accesos rápidos" data-aos="fade-up" data-aos-delay="150">
        <div class="accesos-rapidos__grid">
            <a class="acceso-rapido" href="academico">
                <span class="acceso-rapido__icono"><i class="fas fa-graduation-cap"></i></span>
                <span class="acceso-rapido__texto"><strong>Oferta académica</strong><span>Conocé nuestros niveles</span></span>
                <i class="fas fa-arrow-right acceso-rapido__flecha"></i>
            </a>
            <a class="acceso-rapido" href="horarios">
                <span class="acceso-rapido__icono"><i class="fas fa-clock"></i></span>
                <span class="acceso-rapido__texto"><strong>Horarios</strong><span>Descargá tu horario</span></span>
                <i class="fas fa-arrow-right acceso-rapido__flecha"></i>
            </a>
            <a class="acceso-rapido" href="calendario">
                <span class="acceso-rapido__icono"><i class="fas fa-calendar-days"></i></span>
                <span class="acceso-rapido__texto"><strong>Calendario escolar</strong><span>Exámenes y Eventos</span></span>
                <i class="fas fa-arrow-right acceso-rapido__flecha"></i>
            </a>
            <a class="acceso-rapido" href="noticias">
                <span class="acceso-rapido__icono"><i class="fas fa-newspaper"></i></span>
                <span class="acceso-rapido__texto"><strong>Noticias</strong><span>Lo que pasa en Ysaty</span></span>
                <i class="fas fa-arrow-right acceso-rapido__flecha"></i>
            </a>
        </div>
    </section>




    <?php
    $mostrar_admisiones = in_array($admision_estado, ['preinscripcion', 'inscripcion'], true);
    $es_preinscripcion  = ($admision_estado === 'preinscripcion');
    $titulo_admision    = $es_preinscripcion ? '¡Pre-inscripciones' : '¡Inscripciones';
    $subtitulo_admision = $es_preinscripcion
        ? 'Ya se encuentran abiertas las pre-inscripciones para el próximo año lectivo.'
        : 'Ya se encuentran abiertas las inscripciones para el próximo año lectivo.';
    $requisitos_pdf = __DIR__ . '/assets/fichainscripciones/requisitos_inscripcion.pdf';
    ?>






   <?php if ($mostrar_admisiones): ?>
    <section class="seccion-admisiones">
        <div class="admisiones-texto" data-aos="fade-right">
            <h2><?= $titulo_admision ?> <?= htmlspecialchars($anio_admision, ENT_QUOTES, 'UTF-8') ?><br><span>Habilitadas!</span></h2>
            
            <p><?= $subtitulo_admision ?></p>

            <?php if ($admision_fechas !== ''): ?>
            <p style="display:inline-flex; align-items:center; gap:8px; background:#f8ecee; color:#7a131b; padding:8px 14px; border-radius:8px; font-weight:600; margin-bottom:16px;">
                <i class="fas fa-calendar-alt"></i> <?= htmlspecialchars($admision_fechas, ENT_QUOTES, 'UTF-8') ?>
            </p>
<?php endif; ?>
            
            <div class="alerta-firma">
                <i class="fas fa-pen-nib"></i>
                <div>
                    <strong>Firma de Documentos Presencial</strong>
                    <p>Para formalizar la inscripción de los alumnos, es requisito indispensable que los padres o tutores se acerquen a la secretaría de la institución para la firma de los documentos correspondientes.</p>
                </div>
            </div>

            <div class="requisitos-resumen">
                <div class="requisitos-resumen__titulo"><i class="fas fa-clipboard-list"></i> Documentación principal</div>
                <ul class="requisitos-lista">
                    <li>Certificado de Nacimiento Original</li>
                    <li>Fotocopias de Cédula de Identidad del Estudiante</li>
                    <li>Libreta de Calificaciones</li>
                    <li>Fotos tipo carnet</li>
                    <li>Fotocopias de Cédula de Identidad de los padres o tutores</li>
                </ul>
                <p class="requisitos-nota">Obs: No se inscribirá a alumnos con materias pendientes.</p>
                <p class="requisitos-nota">El listado completo y actualizado estará disponible en el PDF oficial.</p>
            </div>

            <div class="admisiones-acciones">
                <?php if (is_file($requisitos_pdf)): ?>
                <a href="assets/fichainscripciones/requisitos_inscripcion.pdf" target="_blank" rel="noopener" class="btn-todas btn-requisitos" onclick="if(typeof gtag==='function'){gtag('event','ver_requisitos',{event_category:'admisiones'});}">
                    <i class="fas fa-file-pdf"></i> Ver requisitos
                </a>
                <?php else: ?>
                <span class="btn-todas btn-requisitos btn-requisitos-pendiente"><i class="fas fa-file-pdf"></i> Requisitos en PDF próximamente</span>
                <?php endif; ?>
            </div>
            <p class="admisiones-dudas">¿Tenés dudas? <a href="contacto">Consultá con la institución</a>.</p>
        </div>
        
        <div class="admisiones-img-container" data-aos="zoom-in" data-aos-delay="200">
            <div class="circulo-extra"></div>
            <img src="assets/img/inicio/admisiones.jpg" alt="Alumnos del Colegio Ysaty" class="admisiones-img-principal" loading="lazy">
            <img src="assets/img/inicio/admisiones2.jpg" alt="Alumnos Nivel Inicial Ysaty" class="admisiones-img-secundaria" loading="lazy">
        </div>
    </section>
    <?php endif; ?>

    <section class="destacados">
        <h3 class="destacados__titulo" data-aos="fade-down" data-aos-delay="100">Noticias Destacadas</h3>
        <div class="noticias-animadas">
            <div class="noticias-destacadas">

                <?php 
                if ($resultado_noticias && mysqli_num_rows($resultado_noticias) > 0) {
                    $delay = 100;
                    while ($noticia = mysqli_fetch_assoc($resultado_noticias)) { 
                        $id_noticia = (int)$noticia['id'];
                        $fecha_formateada = date("d M, Y", strtotime($noticia['fecha_publicacion']));
                ?>
                    <article class="noticia-tarjeta" data-aos="fade-up" data-aos-delay="<?= $delay ?>">
                        <div class="noticia-img">
                            <a href="articulo.php?id=<?= $id_noticia ?>">
                                <img src="<?= htmlspecialchars($noticia['imagen'] ?? '', ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($noticia['titulo'] ?? '', ENT_QUOTES, 'UTF-8') ?>" class="noticia-img__imagen" loading="lazy">
                            </a>
                        </div>
                        <div class="noticia-detalles">
                            <h2 class="noticia-detalles__titulo">
                                <a href="articulo.php?id=<?= $id_noticia ?>"><?= htmlspecialchars($noticia['titulo'] ?? '', ENT_QUOTES, 'UTF-8') ?></a>
                            </h2>
                            <p class="noticia-fecha-categoria">
                                <span class="categoria"><?= htmlspecialchars($noticia['categoria'] ?? '', ENT_QUOTES, 'UTF-8') ?></span> |
                                <span class="fecha"><?= htmlspecialchars($fecha_formateada, ENT_QUOTES, 'UTF-8') ?></span>
                            </p>
                            <p class="noticia-descripcion"><?= htmlspecialchars($noticia['descripcion'] ?? '', ENT_QUOTES, 'UTF-8') ?></p>
                            <a class="leer-mas" href="articulo.php?id=<?= $id_noticia ?>">Leer más <i class="fas fa-arrow-right"></i></a>
                        </div>
                    </article>
                <?php 
                        $delay += 150;
                    } 
                } else {
                    echo "<p style='text-align: center; grid-column: 1 / -1;'>Aún no hay noticias publicadas.</p>";
                }
                ?>
            </div>
        </div>
        
        <div style="text-align: center; margin-top: 40px;" data-aos="zoom-in" data-aos-delay="200">
            <a href="noticias" class="btn-todas">Ver todas las noticias</a>
        </div>
    </section>

    <?php if (justas_esta_visible($justas_config)): ?>
    <section class="seccion-justas-cta" data-aos="fade-up">
        <img class="justas-cta__fondo" src="<?php echo justas_e($justas_imagen_principal); ?>" alt="" loading="lazy" decoding="async">
        <div class="justas-cta__decoracion justas-cta__decoracion--uno"></div>
        <div class="justas-cta__decoracion justas-cta__decoracion--dos"><?php echo justas_svg_pelota('justas-svg-pelota'); ?></div>
        <div class="justas-cta__contenido">
            <p class="justas-cta__kicker"><i class="fas fa-trophy"></i> El gran encuentro de nuestra comunidad</p>
            <h2>¿Querés vivir los preparativos de la <?php echo justas_e($justas_config['nombre']); ?>?</h2>
            <p>Conocé los equipos, sus colores, las modalidades y todo lo que estamos preparando para la <strong><?php echo justas_e($justas_config['nombre']); ?></strong>.</p>
            <a href="justas" class="btn-justas-cta">Ingresá a las Justas <i class="fas fa-arrow-right"></i></a>
        </div>
    </section>
    <?php endif; ?>

</main>

<?php include __DIR__ . '/includes/footer.php'; ?>