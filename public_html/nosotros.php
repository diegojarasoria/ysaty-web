<?php
require_once dirname(__DIR__) . '/ysaty_private/config.php';
$conexion = ysaty_db_connect();

$titulo_pagina      = 'Sobre Nosotros - Colegio Nacional EMD Ysaty';
$descripcion_pagina = 'Conocé la historia, misión, visión y los valores que guían al Colegio Ysaty en su compromiso histórico con la excelencia educativa en Paraguay.';
$url_canonica       = 'https://ysaty.com.py/nosotros';
$css_pagina         = 'css/pages/nosotros.css';

include __DIR__ . '/includes/head.php';
?>

<body>

<!-- 1. BARRA SUPERIOR (TOP BAR) Y ENCABEZADO-->
<?php include __DIR__ . '/includes/header.php'; ?>

<section class="seccion-hero-mini">
    <h1 data-aos="fade-down" data-aos-delay="100">Nuestra Institución</h1>
    <p data-aos="fade-up" data-aos-delay="300">Excelencia académica y formación en valores desde 1980</p>
</section>

<main class="contenedor">
    <section class="seccion-texto">
        <h2 class="titulo-seccion" data-aos="fade-up">Quiénes Somos</h2>
        <p data-aos="fade-up" data-aos-delay="100">El Colegio Nacional EMD Ysaty es una institución educativa comprometida con la excelencia académica, la formación integral de sus estudiantes y la promoción de valores humanos. Nuestro objetivo es ofrecer una educación de calidad que prepare a los jóvenes para enfrentar los desafíos del mundo actual con responsabilidad, creatividad y espíritu crítico.</p>
        <br>
        <p data-aos="fade-up" data-aos-delay="200">Fundado con la misión de brindar oportunidades educativas equitativas y accesibles, el colegio se ha consolidado como un referente en la comunidad, destacándose por su compromiso con la innovación pedagógica y el desarrollo humano. Contamos con un equipo docente altamente capacitado y un entorno que favorece el aprendizaje colaborativo.</p>
    </section>

    <div class="cuadros-info">
        <div class="tarjeta-info" data-aos="fade-right" data-aos-delay="100">
            <h3><i class="fas fa-bullseye"></i> Nuestra Misión</h3>
            <p>Brindar una educación de calidad que permita a los estudiantes desarrollar competencias para su inserción exitosa en la sociedad y en el mundo laboral o académico superior.</p>
        </div>
        <div class="tarjeta-info" data-aos="fade-left" data-aos-delay="200">
            <h3><i class="fas fa-eye"></i> Nuestra Visión</h3>
            <p>Ser una institución líder y referente en innovación educativa, reconocida por la formación de ciudadanos íntegros, críticos y comprometidos con el desarrollo del país.</p>
        </div>
    </div>

    <section class="historia">
        <h2 class="titulo-seccion" data-aos="fade-up">Nuestra Historia</h2>
        <div class="historia__texto" data-aos="zoom-in" data-aos-delay="100">
            <p>El Colegio Nacional E.M.D. "Ysaty" nació como una respuesta a la necesidad educativa de la comunidad, consolidándose a lo largo de las décadas como un pilar de la enseñanza secundaria en Asunción.</p>
            <div class="historia__destacado">
                "Formando líderes con valores y excelencia académica desde nuestra fundación."
            </div>
            <p>A través de los años, hemos evolucionado de ser una pequeña institución a convertirnos en un referente de Educación Media Diversificada, adaptándonos a los cambios tecnológicos para preparar a nuestros jóvenes.</p>
        </div>
        <div style="text-align: center;" data-aos="fade-up" data-aos-delay="200">
            <button type="button" class="btn-historia" onclick="abrirModal('modal-historia')">Conocer más de nuestra historia</button>
        </div>
    </section>

    <h2 class="titulo-seccion" style="margin-top: 80px;" data-aos="fade-up">Equipo de Gestión Institucional</h2>
    <div class="equipo-grid">
        
        <?php
        $query_equipo = false;
        if ($conexion) {
            // Traemos todos los directivos ordenados por jerarquía usando la función FIELD() de MySQL
            $query_equipo = mysqli_query($conexion, "SELECT * FROM directivos ORDER BY FIELD(categoria, 'Equipo Directivo', 'Equipo Administrativo', 'Equipo Técnico'), nombre ASC");
        }
        
        if ($query_equipo && mysqli_num_rows($query_equipo) > 0) {
            while ($persona = mysqli_fetch_assoc($query_equipo)) {
        ?>
            <div class="tarjeta-directivo" data-aos="zoom-in" data-aos-delay="100">
                <div class="foto-perfil">
                    <img src="<?= htmlspecialchars($persona['foto'] ?? '', ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($persona['nombre'] ?? '', ENT_QUOTES, 'UTF-8') ?>" loading="lazy">
                </div>
                <h3><?= htmlspecialchars($persona['nombre'] ?? '', ENT_QUOTES, 'UTF-8') ?></h3>
                <p><?= htmlspecialchars($persona['cargo'] ?? '', ENT_QUOTES, 'UTF-8') ?></p>
                <span><?= htmlspecialchars($persona['categoria'] ?? '', ENT_QUOTES, 'UTF-8') ?></span>
            </div>
        <?php 
            }
        } else {
            echo "<p style='text-align:center; width: 100%; color: #666;'>Aún no se ha cargado el equipo de gestión en el sistema.</p>";
        }
        ?>

    </div>

    <section class="galeria-historica">
        <h2 class="titulo-seccion" data-aos="fade-up">Galería Histórica</h2>
        <div class="galeria-grid">
            <div class="galeria-item" data-aos="fade-up" data-aos-delay="100">
                <img src="assets/img/galeriahistorica/fachadahistorica.PNG" alt="Fachada histórica del colegio" loading="lazy">
                <div class="galeria-caption">Fachada histórica del colegio</div>
            </div>
            <div class="galeria-item" data-aos="fade-up" data-aos-delay="200">
                <img src="assets/img/galeriahistorica/promocionfundadora.PNG" alt="Promociones fundadoras" loading="lazy">
                <div class="galeria-caption">Promociones fundadoras</div>
            </div>
            <div class="galeria-item" data-aos="fade-up" data-aos-delay="300">
                <img src="assets/img/galeriahistorica/desfile.jpg" alt="Desfile estudiantil tradicional" loading="lazy">
                <div class="galeria-caption">Desfile estudiantil tradicional</div>
            </div>
            <div class="galeria-item" data-aos="fade-up" data-aos-delay="400">
                <img src="assets/img/galeriahistorica/culminacionactividades84.PNG" alt="Culminación de Actividades 1984" loading="lazy">
                <div class="galeria-caption">Culminación de Actividades 1984</div>
            </div>
            <div class="galeria-item" data-aos="fade-up" data-aos-delay="400">
                <img src="assets/img/galeriahistorica/ysatydefensores.jpg" alt="Ysaty en el Defensores del Chaco" loading="lazy">
                <div class="galeria-caption">Ysaty Defensores del Chaco</div>
            </div>
            <div class="galeria-item" data-aos="fade-up" data-aos-delay="400">
                <img src="assets/img/galeriahistorica/formacionantigua.PNG" alt="Formación histórica de alumnos" loading="lazy">
                <div class="galeria-caption">Formación</div>
            </div>
            <div class="galeria-item" data-aos="fade-up" data-aos-delay="400">
                <img src="assets/img/galeriahistorica/acto.PNG" alt="Actividad Escolar" loading="lazy">
                <div class="galeria-caption">Actividad Escolar</div>
            </div>
            <div class="galeria-item" data-aos="fade-up" data-aos-delay="400">
                <img src="assets/img/galeriahistorica/acto%202.PNG" alt="Ceremonia institucional" loading="lazy">
                <div class="galeria-caption">Ceremonia</div>
            </div>
        </div>
    </section>
</main>

<div id="modal-historia" class="modal-fondo">
    <div class="modal-caja modal-animar-zoom">
        <span class="cerrar-modal" onclick="cerrarModal('modal-historia')">&times;</span>
        <h3 class="modal-titulo">Nuestra Historia</h3>
        <p class="modal-texto">La historia del Colegio Nacional de Enseñanza Media Diversificada Ysaty se remonta al 21 de marzo de 1974, fecha en la que fue fundado bajo la denominación original de Liceo Nacional de Varones N° 12...</p>
        <p class="modal-texto">En sus inicios, las actividades académicas se desarrollaron en un local alquilado sobre la calle 12 de Octubre casi Corrales...</p>
        <p class="modal-texto">A lo largo de su trayectoria, el establecimiento ha experimentado una profunda transformación académica...</p>
        <p class="modal-texto">En el ámbito académico, el colegio ha marcado hitos significativos...</p>
    </div>
</div>

<script>
    function abrirModal(idModal) { document.getElementById(idModal).style.display = 'flex'; }
    function cerrarModal(idModal) { document.getElementById(idModal).style.display = 'none'; }
    window.addEventListener('click', function(event) {
        if (event.target.classList.contains('modal-fondo')) {
            event.target.style.display = 'none';
        }
    });
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>