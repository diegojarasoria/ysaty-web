<?php
require_once dirname(__DIR__) . '/ysaty_private/config.php';
$conexion = ysaty_db_connect();

date_default_timezone_set('America/Asuncion');

$basica = [];
$cientifico = [];
$tecnico = [];

$lista_cientificos = ['Ciencias Básicas', 'Ciencias Sociales', 'Letras y Artes'];

if ($conexion) {
    $query = "SELECT * FROM horarios ORDER BY nivel DESC, tipo_bachillerato ASC, curso ASC, seccion ASC";
    $resultado = mysqli_query($conexion, $query);

    if ($resultado) {
        while ($row = mysqli_fetch_assoc($resultado)) {
            if ($row['nivel'] == 'Escolar Básica') {
                $basica[$row['curso']][] = $row;
            } else {
                $bach = $row['tipo_bachillerato'];
                if (in_array($bach, $lista_cientificos)) {
                    $cientifico[$bach][] = $row; 
                } else {
                    $tecnico[$bach][] = $row;
                }
            }
        }
    }
}

$titulo_pagina      = 'Horarios de Clases - Colegio Nacional EMD Ysaty';
$descripcion_pagina = 'Consultá en pantalla o descargá el horario oficial de clases del Colegio Nacional EMD Ysaty para todos los niveles y turnos.';
$url_canonica       = 'https://ysaty.com.py/horarios';
$css_pagina         = 'css/pages/horarios.css';

include __DIR__ . '/includes/head.php';
?>
<body>

<?php include __DIR__ . '/includes/header.php'; ?>

<section class="hero-mini">
    <h1 data-aos="fade-down">Horarios de Clases</h1>
    <p data-aos="fade-up">Consultá en pantalla o descargá el horario de tu curso.</p>
</section>

<main class="contenedor">

    <?php if (!empty($basica)): ?>
        <h2 class="titulo-nivel" data-aos="fade-right"><i class="fas fa-school"></i> Educación Escolar Básica</h2>
        <?php foreach (['7mo Grado', '8vo Grado', '9no Grado'] as $grado): ?>
            <?php if (isset($basica[$grado])): ?>
                <h3 class="titulo-curso" data-aos="fade-up"><i class="fas fa-book-open"></i> <?= htmlspecialchars($grado, ENT_QUOTES, 'UTF-8') ?></h3>
                <div class="grid-horarios">
                    <?php foreach ($basica[$grado] as $h): ?>
                        <div class="tarjeta" data-aos="fade-up">
                            <i class="fas fa-user-graduate icono"></i>
                            <div class="curso-nombre"><?= htmlspecialchars(str_replace(' Grado', '', $h['curso']), ENT_QUOTES, 'UTF-8') ?> "<?= htmlspecialchars($h['seccion'], ENT_QUOTES, 'UTF-8') ?>"</div>
                            <div class="turno-badge <?= ($h['turno'] == 'Mañana') ? 'turno-manana' : 'turno-tarde' ?>">
                                Turno <?= htmlspecialchars($h['turno'], ENT_QUOTES, 'UTF-8') ?>
                            </div>
                            
                            <div class="acciones-tarjeta">
                                <button type="button" class="btn-ver" data-ruta="<?= htmlspecialchars($h['ruta_archivo'], ENT_QUOTES, 'UTF-8') ?>" onclick="abrirVisor(this.getAttribute('data-ruta'))">
                                    <i class="fas fa-eye"></i> Ver en pantalla
                                </button>

                                <a href="<?= htmlspecialchars($h['ruta_archivo'], ENT_QUOTES, 'UTF-8') ?>" download class="btn-descargar">
                                    <i class="fas fa-file-download"></i> Descargar
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        <?php endforeach; ?>
    <?php endif; ?>

    <!-- BACHILLERATOS CIENTÍFICOS -->
    <?php if (!empty($cientifico)): ?>
        <h2 class="titulo-nivel" data-aos="fade-right" style="margin-top: 60px;"><i class="fas fa-flask"></i> Bachilleratos Científicos</h2>
        <?php foreach ($cientifico as $nombre_bach => $horarios_bach): ?>
            <h3 class="titulo-curso" data-aos="fade-up"><i class="fas fa-book-open"></i> <?= htmlspecialchars($nombre_bach, ENT_QUOTES, 'UTF-8') ?></h3>
            <div class="grid-horarios">
                <?php foreach ($horarios_bach as $h): ?>
                    <div class="tarjeta" data-aos="fade-up">
                        <i class="fas fa-user-graduate icono"></i>
                        <div class="curso-nombre"><?= htmlspecialchars($h['curso'], ENT_QUOTES, 'UTF-8') ?></div>
                        <div class="turno-badge <?= ($h['turno'] == 'Mañana') ? 'turno-manana' : 'turno-tarde' ?>">
                            Turno <?= htmlspecialchars($h['turno'], ENT_QUOTES, 'UTF-8') ?>
                        </div>
                        
                        <div class="acciones-tarjeta">
                            <button type="button" class="btn-ver" data-ruta="<?= htmlspecialchars($h['ruta_archivo'], ENT_QUOTES, 'UTF-8') ?>" onclick="abrirVisor(this.getAttribute('data-ruta'))">
                                <i class="fas fa-eye"></i> Ver en pantalla
                            </button>
                            <a href="<?= htmlspecialchars($h['ruta_archivo'], ENT_QUOTES, 'UTF-8') ?>" download class="btn-descargar">
                                <i class="fas fa-file-download"></i> Descargar
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>

    <!-- BACHILLERATOS TÉCNICOS -->
    <?php if (!empty($tecnico)): ?>
        <h2 class="titulo-nivel" data-aos="fade-right" style="margin-top: 60px;"><i class="fas fa-laptop-code"></i> Bachilleratos Técnicos</h2>
        <?php foreach ($tecnico as $nombre_bach => $horarios_bach): ?>
            <h3 class="titulo-curso" data-aos="fade-up"><i class="fas fa-tools"></i> <?= htmlspecialchars($nombre_bach, ENT_QUOTES, 'UTF-8') ?></h3>
            <div class="grid-horarios">
                <?php foreach ($horarios_bach as $h): ?>
                    <div class="tarjeta" data-aos="fade-up">
                        <i class="fas fa-user-graduate icono"></i>
                        <div class="curso-nombre"><?= htmlspecialchars($h['curso'], ENT_QUOTES, 'UTF-8') ?></div>
                        <div class="turno-badge <?= ($h['turno'] == 'Mañana') ? 'turno-manana' : 'turno-tarde' ?>">
                            Turno <?= htmlspecialchars($h['turno'], ENT_QUOTES, 'UTF-8') ?>
                        </div>
                        
                        <div class="acciones-tarjeta">
                            <button type="button" class="btn-ver" data-ruta="<?= htmlspecialchars($h['ruta_archivo'], ENT_QUOTES, 'UTF-8') ?>" onclick="abrirVisor(this.getAttribute('data-ruta'))">
                                <i class="fas fa-eye"></i> Ver en pantalla
                            </button>
                            <a href="<?= htmlspecialchars($h['ruta_archivo'], ENT_QUOTES, 'UTF-8') ?>" download class="btn-descargar">
                                <i class="fas fa-file-download"></i> Descargar
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>

</main>

<!-- VENTANA FLOTANTE PARA VER EL HORARIO EN PANTALLA -->
<div id="modalVisor" class="modal-visor">
    <div class="modal-contenido">
        <span class="cerrar-modal" onclick="cerrarVisor()">&times;</span>
        <iframe id="iframeHorario" class="visor-iframe" src="" title="Visor de horario"></iframe>
    </div>
</div>

<script>
function abrirVisor(ruta) {
    if (!ruta) return;
    document.getElementById('iframeHorario').src = ruta;
    document.getElementById('modalVisor').style.display = 'block';
}

function cerrarVisor() {
    document.getElementById('modalVisor').style.display = 'none';
    document.getElementById('iframeHorario').src = '';
}

window.addEventListener('click', function(event) {
    var modal = document.getElementById('modalVisor');
    if (event.target == modal) {
        cerrarVisor();
    }
});
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>