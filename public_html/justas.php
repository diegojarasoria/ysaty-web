<?php
require_once dirname(__DIR__) . '/ysaty_private/config.php';
require_once __DIR__ . '/includes/justas.php';

$conexion = ysaty_db_connect();
$justas = justas_get_config($conexion);
$visible = justas_esta_visible($justas);
$equipos = is_array($justas['equipos'] ?? null) ? $justas['equipos'] : [];
$modalidades = is_array($justas['modalidades'] ?? null) ? $justas['modalidades'] : [];
$galeria = is_array($justas['galeria'] ?? null) ? $justas['galeria'] : [];
$hero = justas_archivo_publico_existe($justas['imagen_hero'] ?? '') ? $justas['imagen_hero'] : 'assets/img/justas/2026/justas-inauguracion.png';
$inchada = justas_archivo_publico_existe($justas['imagen_inchada'] ?? '') ? $justas['imagen_inchada'] : 'assets/img/justas/2026/justas-inchada.png';
$historial = is_array($justas['historial'] ?? null) ? $justas['historial'] : [];

$titulo_pagina      = 'Las Justas - Colegio Nacional EMD Ysaty';
$descripcion_pagina = 'Conocé los equipos, modalidades y preparativos de Las Justas, el gran encuentro deportivo y cultural del Colegio Ysaty.';
$url_canonica       = 'https://ysaty.com.py/justas';
$imagen_og          = 'https://ysaty.com.py/' . ltrim($hero, '/');
$css_pagina         = 'css/pages/justas.css';

include __DIR__ . '/includes/head.php';

?>
<body class="pagina-justas">

<?php include __DIR__ . '/includes/header.php'; ?>

<?php if (!$visible): ?>
    <main class="justas-no-disponible">
        <i class="fas fa-trophy"></i>
        <p class="justas-kicker">Las Justas Ysaty</p>
        <h1>Próximamente volveremos a competir.</h1>
        <p>La sección se habilita desde el panel de profesores cuando comienzan los preparativos.</p>
        <a href="index" class="justas-boton"><i class="fas fa-arrow-left"></i> Volver al inicio</a>
    </main>
<?php else: ?>

    <div class="justas-intro" id="justas-intro" aria-hidden="true">
        <img class="justas-intro__fondo" src="<?php echo justas_e($hero); ?>" alt="" fetchpriority="high">
        <div class="justas-intro__luces"></div>
        <div class="justas-intro__cintas">
            <?php foreach ($equipos as $indice_cinta => $equipo_cinta):
                $color_cinta = preg_match('/^#[0-9a-fA-F]{6}$/', (string)($equipo_cinta['color'] ?? '')) ? $equipo_cinta['color'] : '#ffffff';
                $direccion_cinta = ((int)$indice_cinta % 2 === 0) ? 'desde-izquierda' : 'desde-derecha';
                $desplazamiento_cinta = (int)round(((int)$indice_cinta - ((count($equipos) - 1) / 2)) * 20);
            ?>
                <span class="justas-intro__cinta justas-intro__cinta--<?php echo $direccion_cinta; ?>" style="--cinta-color: <?php echo justas_e($color_cinta); ?>; --cinta-y: <?php echo $desplazamiento_cinta; ?>px; --cinta-delay: <?php echo (int)$indice_cinta * 90; ?>ms;"></span>
            <?php endforeach; ?>
        </div>
        <div class="justas-intro__presentacion">
            <div class="justas-intro__sello" aria-hidden="true">
                <svg viewBox="0 0 100 100" focusable="false">
                    <path d="M31 17h38v19c0 15-8 25-19 25S31 51 31 36V17Z" fill="currentColor"/>
                    <path d="M31 23H17v7c0 12 6 18 17 19m35-26h14v7c0 12-6 18-17 19" fill="none" stroke="currentColor" stroke-linecap="round" stroke-width="7"/>
                    <path d="M44 61v12H32v9h36v-9H56V61" fill="currentColor"/>
                    <path d="m50 23 2.2 5 5.4.5-4.1 3.5 1.2 5.2-4.7-2.8-4.7 2.8 1.2-5.2-4.1-3.5 5.4-.5Z" fill="#6d111b"/>
                </svg>
            </div>
            <div class="justas-intro__contenido">
                <p><span></span> Las Justas Ysaty <span></span></p>
                <strong><?php echo justas_e($justas['nombre']); ?></strong>
                <small>“<?php echo justas_e($justas['lema']); ?>”</small>
            </div>
            <div class="justas-intro__raya" aria-hidden="true"><span></span></div>
        </div>
    </div>

    <main>
        <section class="justas-hero">
            <img class="justas-hero__fondo" src="<?php echo justas_e($hero); ?>" alt="" fetchpriority="high">
            <div class="justas-hero__decoracion justas-hero__decoracion--uno"></div>
            <div class="justas-hero__decoracion justas-hero__decoracion--dos"></div>
            <div class="justas-hero__contenido">
                <a href="index" class="justas-volver" data-aos="fade-right"><i class="fas fa-arrow-left"></i> Volver al inicio</a>
                <p class="justas-kicker" data-aos="fade-up" data-aos-delay="100">El gran encuentro de nuestra comunidad</p>
                <h1 data-aos="fade-up" data-aos-delay="180"><?php echo justas_e($justas['nombre']); ?></h1>
                <p class="justas-lema" data-aos="fade-up" data-aos-delay="260">“<?php echo justas_e($justas['lema']); ?>”</p>
                <p class="justas-hero__texto" data-aos="fade-up" data-aos-delay="340"><?php echo justas_e($justas['intro']); ?></p>
                <a href="#equipos" class="justas-boton justas-boton--claro" data-aos="zoom-in" data-aos-delay="440">Conocé los equipos <i class="fas fa-arrow-down"></i></a>
            </div>
            <div class="justas-hero__balon"><?php echo justas_svg_pelota('justas-svg-pelota'); ?></div>
        </section>

        <section class="justas-fechas justas-contenedor" aria-label="Fechas principales" data-aos="fade-up">
            <div class="justas-fecha">
                <span class="justas-fecha__icono"><i class="fas fa-flag-checkered"></i></span>
                <div><small>Inauguración</small><strong><?php echo justas_e($justas['fecha_inauguracion']); ?></strong><span>Arranca la fiesta de los equipos</span></div>
            </div>
            <div class="justas-fecha-separador"><i class="fas fa-arrow-right"></i></div>
            <div class="justas-fecha">
                <span class="justas-fecha__icono justas-fecha__icono--dorado"><i class="fas fa-trophy"></i></span>
                <div><small>Clausura</small><strong><?php echo justas_e($justas['fecha_clausura']); ?></strong><span>Mister, Miss, coreografías y premiación</span></div>
            </div>
        </section>

        <section class="justas-seccion justas-contenedor" id="equipos">
            <div class="justas-encabezado" data-aos="fade-up">
                <p class="justas-kicker">Cuatro colores, una misma pasión</p>
                <h2>Conocé a los equipos</h2>
                <p>La energía, la creatividad y el compañerismo de cada color hacen que esta Copa sea inolvidable.</p>
            </div>
            <div class="equipos-grid">
                <?php foreach ($equipos as $indice => $equipo): ?>
                    <?php
                    $id_equipo = preg_replace('/[^a-z0-9-]/i', '', (string)($equipo['id'] ?? 'equipo-' . $indice));
                    $foto_equipo = justas_archivo_publico_existe($equipo['foto_inchada'] ?? '') ? $equipo['foto_inchada'] : $inchada;
                    $color_equipo = preg_match('/^#[0-9a-fA-F]{6}$/', (string)($equipo['color'] ?? '')) ? $equipo['color'] : '#8b1a21';
                    $suave_equipo = preg_match('/^#[0-9a-fA-F]{6}$/', (string)($equipo['suave'] ?? '')) ? $equipo['suave'] : '#fff4f4';
                    ?>
                    <article class="equipo-card" style="--equipo-color: <?php echo justas_e($color_equipo); ?>; --equipo-suave: <?php echo justas_e($suave_equipo); ?>;" data-aos="fade-up" data-aos-delay="<?php echo (int)($indice * 90); ?>">
                        <div class="equipo-card__foto"><img src="<?php echo justas_e($foto_equipo); ?>" alt="Inchada del equipo <?php echo justas_e($equipo['nombre'] ?? ''); ?>" loading="lazy"><span class="equipo-card__color"></span></div>
                        <div class="equipo-card__contenido">
                            <span class="equipo-card__nombre"><i class="fas fa-shield-halved"></i> Equipo <?php echo justas_e($equipo['nombre'] ?? ''); ?></span>
                            
                            <!-- PAÍS OPCIONAL: Se muestra solo si tiene contenido -->
                            <?php if (!empty($equipo['pais'])): ?>
                                <h3><?php echo justas_e($equipo['pais']); ?></h3>
                            <?php endif; ?>

                            <p>“<?php echo justas_e($equipo['lema'] ?? 'Un equipo, un objetivo'); ?>”</p>
                            <button type="button" class="equipo-card__boton" data-abrir-equipo="modal-<?php echo justas_e($id_equipo); ?>">Ver equipo <i class="fas fa-arrow-right"></i></button>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>

        <?php if (!empty($galeria)): ?>
        <section class="justas-seccion justas-contenedor" id="galeria-seccion">
            <div class="justas-encabezado" data-aos="fade-up">
                <p class="justas-kicker">Reviví la emoción</p>
                <h2>Galería de la Semana de las Justas</h2>
                <p>Las mejores postales, bailes, hinchadas y momentos inolvidables de nuestra competencia.</p>
                
                <div class="galeria-filtros">
                    <button type="button" class="galeria-filtro-btn activo" data-filtro="todos"><i class="fas fa-border-all"></i> Todos</button>
                    <button type="button" class="galeria-filtro-btn" data-filtro="foto"><i class="fas fa-camera"></i> Fotos</button>
                    <button type="button" class="galeria-filtro-btn" data-filtro="video"><i class="fas fa-video"></i> Videos</button>
                </div>
            </div>

            <div class="galeria-grid" id="galeria-grid">
                <?php foreach ($galeria as $i_gal => $item_gal): ?>
                    <?php 
                        $tipo_item = $item_gal['tipo'] ?? 'foto';
                        $titulo_item = $item_gal['titulo'] ?? 'Semana de las Justas';
                        $url_item = $item_gal['archivo'] ?? '';
                        $tiene_miniatura_propia = !empty($item_gal['miniatura']);
                        $thumb_item = $tiene_miniatura_propia ? $item_gal['miniatura'] : $url_item;
                    ?>
                    <div class="galeria-card" data-tipo="<?php echo justas_e($tipo_item); ?>" data-index="<?php echo (int)$i_gal; ?>" data-src="<?php echo justas_e($url_item); ?>" data-titulo="<?php echo justas_e($titulo_item); ?>" data-aos="fade-up" data-aos-delay="<?php echo (int)(($i_gal % 4) * 80); ?>">
                        <div class="galeria-card__thumb">
                            <?php if ($tipo_item === 'video' && !$tiene_miniatura_propia && !str_starts_with($url_item, 'http')): ?>
                                <video src="<?php echo justas_e($url_item); ?>#t=0.5" preload="metadata" muted style="width:100%; height:100%; object-fit:cover; pointer-events:none;"></video>
                            <?php else: ?>
                                <img src="<?php echo justas_e($thumb_item); ?>" alt="<?php echo justas_e($titulo_item); ?>" loading="lazy">
                            <?php endif; ?>
                            <span class="galeria-card__badge">
                                <i class="fas <?php echo $tipo_item === 'video' ? 'fa-play' : 'fa-magnifying-glass-plus'; ?>"></i>
                            </span>
                        </div>
                        <?php if (!empty($titulo_item)): ?>
                            <div class="galeria-card__info">
                                <p><?php echo justas_e($titulo_item); ?></p>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>

        <div class="galeria-modal" id="modal-galeria-visor" aria-hidden="true" role="dialog" aria-modal="true">
            <div class="galeria-modal__overlay" id="galeria-cerrar-overlay"></div>
            <div class="galeria-modal__contenedor">
                <button type="button" class="galeria-modal__cerrar" id="galeria-cerrar-btn" aria-label="Cerrar visor"><i class="fas fa-xmark"></i></button>
                <button type="button" class="galeria-modal__nav galeria-modal__nav--prev" id="galeria-btn-prev" aria-label="Anterior"><i class="fas fa-chevron-left"></i></button>
                <button type="button" class="galeria-modal__nav galeria-modal__nav--next" id="galeria-btn-next" aria-label="Siguiente"><i class="fas fa-chevron-right"></i></button>
                
                <div class="galeria-modal__body" id="galeria-contenido-visor"></div>
                <div class="galeria-modal__pie">
                    <h3 id="galeria-modal-titulo"></h3>
                    <span id="galeria-modal-contador"></span>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <section class="justas-historia">
            <div class="justas-contenedor justas-historia__grid">
                <div class="justas-historia__texto" data-aos="fade-right">
                    <p class="justas-kicker">Mucho más que competir</p>
                    <h2>Una celebración de nuestra identidad</h2>
                    <p>Durante la semana, cada equipo transforma el colegio con sus colores, su música, sus ideas y una hinchada que acompaña cada desafío.</p>
                    <div class="justas-hitos">
                        <span><i class="fas fa-music"></i> Coreografías</span>
                        <span><i class="fas fa-crown"></i> Mister y Miss</span>
                        <span><i class="fas fa-people-group"></i> Mejor hinchada</span>
                    </div>
                </div>
                <figure class="justas-historia__imagen" data-aos="fade-left"><img src="<?php echo justas_e($inchada); ?>" alt="Comunidad del Colegio Ysaty durante las Justas" loading="lazy"><figcaption>La hinchada es parte de la historia.</figcaption></figure>
            </div>
        </section>

        <section class="justas-seccion justas-contenedor" id="modalidades">
            <div class="justas-encabezado" data-aos="fade-up">
                <p class="justas-kicker">El desafío está servido</p>
                <h2>Modalidades a competir</h2>
                <p>Explorá cada propuesta y descargá sus bases y condiciones oficiales.</p>
            </div>
            <div class="modalidades-grid">
                <?php foreach ($modalidades as $indice => $modalidad): ?>
                    <?php $tiene_pdf = justas_archivo_publico_existe($modalidad['pdf'] ?? ''); ?>
                    <article class="modalidad-card" data-aos="fade-up" data-aos-delay="<?php echo (int)(($indice % 3) * 70); ?>">
                        <span class="modalidad-card__icono"><i class="fas <?php echo justas_e($modalidad['icono'] ?? 'fa-star'); ?>"></i></span>
                        <div><h3><?php echo justas_e($modalidad['nombre'] ?? 'Modalidad'); ?></h3><p><?php echo justas_e($modalidad['descripcion'] ?? 'Conocé esta propuesta de las Justas.'); ?></p></div>
                        <?php if ($tiene_pdf): ?>
                            <a class="modalidad-card__pdf" href="<?php echo justas_e($modalidad['pdf']); ?>" target="_blank" rel="noopener"><i class="fas fa-file-pdf"></i> Descargar bases</a>
                        <?php else: ?>
                            <span class="modalidad-card__pendiente"><i class="fas fa-clock"></i> Bases próximamente</span>
                        <?php endif; ?>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>

        <?php if (!empty($historial)): ?>
        <section class="justas-seccion justas-contenedor" id="historial-seccion">
            <div class="justas-encabezado" data-aos="fade-up">
                <p class="justas-kicker">Cuadro de Honor</p>
                <h2>Historial de Campeones</h2>
                <p>Reviví a los colores, reyes y talentos galardonados en las ediciones históricas de Las Justas.</p>
            </div>

            <div class="historial-grid" id="historial-grid">
                <?php foreach ($historial as $index_h => $item_h): 
                    $es_oculto = $index_h >= 4;
                    $anio_h = $item_h['anio'] ?? '';
                    $ganador_h = $item_h['ganador'] ?? 'No especificado';
                    $mister_h = $item_h['mister'] ?? '-';
                    $miss_h = $item_h['miss'] ?? '-';
                    $hinchada_h = $item_h['hinchada'] ?? '-';
                    $coreo_h = $item_h['coreografia'] ?? '-';
                ?>
                    <article class="historial-card <?php echo $es_oculto ? 'historial-card--oculto' : ''; ?>" data-aos="fade-up" data-aos-delay="<?php echo (int)(($index_h % 4) * 80); ?>">
                        <div class="historial-card__cabecera" onclick="toggleDetalleHistorial(this)">
                            <div class="historial-card__titular">
                                <span class="historial-card__badge-anio">Justas <?php echo justas_e($anio_h); ?></span>
                                <div class="historial-card__ganador">
                                    <i class="fas fa-trophy"></i> Campeón: <strong><?php echo justas_e($ganador_h); ?></strong>
                                </div>
                            </div>
                            <button type="button" class="historial-card__toggle" aria-label="Desplegar detalles">
                                <i class="fas fa-chevron-down"></i>
                            </button>
                        </div>

                        <div class="historial-card__cuerpo">
                            <div class="historial-premios-grid">
                                <div class="historial-premio">
                                    <span class="historial-premio__icono mister"><i class="fas fa-crown"></i></span>
                                    <div>
                                        <small>Mister Justas</small>
                                        <strong><?php echo justas_e($mister_h); ?></strong>
                                    </div>
                                </div>

                                <div class="historial-premio">
                                    <span class="historial-premio__icono miss"><i class="fas fa-crown"></i></span>
                                    <div>
                                        <small>Miss Justas</small>
                                        <strong><?php echo justas_e($miss_h); ?></strong>
                                    </div>
                                </div>

                                <div class="historial-premio">
                                    <span class="historial-premio__icono hinchada"><i class="fas fa-bullhorn"></i></span>
                                    <div>
                                        <small>Mejor Hinchada</small>
                                        <strong><?php echo justas_e($hinchada_h); ?></strong>
                                    </div>
                                </div>

                                <div class="historial-premio">
                                    <span class="historial-premio__icono coreografia"><i class="fas fa-music"></i></span>
                                    <div>
                                        <small>Mejor Coreografía</small>
                                        <strong><?php echo justas_e($coreo_h); ?></strong>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>

            <?php if (count($historial) > 4): ?>
                <div class="historial-acciones" data-aos="fade-up">
                    <button type="button" class="justas-boton justas-boton--claro" id="btn-ver-mas-historial" onclick="toggleVerMasHistorial()">
                        <span>Ver Más Ediciones</span> <i class="fas fa-chevron-down"></i>
                    </button>
                </div>
            <?php endif; ?>
        </section>
        <?php endif; ?>

        <section class="justas-cierre justas-contenedor" data-aos="zoom-in">
            <div class="justas-cierre__sello"><i class="fas fa-trophy"></i></div>
            <div><p class="justas-kicker">El momento de celebrar</p><h2>¿Qué equipo levantará la Copa?</h2><p>La mejor hinchada, las coreografías, el talento y los puntos de cada modalidad definirán al gran ganador de <?php echo justas_e($justas['nombre']); ?>.</p></div>
        </section>
    </main>

    <?php foreach ($equipos as $indice => $equipo): ?>
        <?php
        $id_equipo = preg_replace('/[^a-z0-9-]/i', '', (string)($equipo['id'] ?? 'equipo-' . $indice));
        $color_equipo = preg_match('/^#[0-9a-fA-F]{6}$/', (string)($equipo['color'] ?? '')) ? $equipo['color'] : '#8b1a21';
        ?>
        <div class="equipo-modal" id="modal-<?php echo justas_e($id_equipo); ?>" aria-hidden="true" role="dialog" aria-modal="true" aria-labelledby="titulo-<?php echo justas_e($id_equipo); ?>">
            <div class="equipo-modal__fondo" data-cerrar-modal></div>
            <div class="equipo-modal__contenido" style="--equipo-color: <?php echo justas_e($color_equipo); ?>;">
                <button type="button" class="equipo-modal__cerrar" data-cerrar-modal aria-label="Cerrar"><i class="fas fa-xmark"></i></button>
                
                <div class="equipo-modal__cabecera">
    <span class="equipo-modal__escudo"><i class="fas fa-shield-halved"></i></span>
    <div>
        <?php if (!empty($equipo['pais'])): ?>
            <p class="justas-kicker">Equipo <?php echo justas_e($equipo['nombre'] ?? ''); ?></p>
            <h2 id="titulo-<?php echo justas_e($id_equipo); ?>"><?php echo justas_e($equipo['pais']); ?></h2>
        <?php else: ?>
            <h2 id="titulo-<?php echo justas_e($id_equipo); ?>">Equipo <?php echo justas_e($equipo['nombre'] ?? ''); ?></h2>
        <?php endif; ?>
    </div>
</div>

                <p class="equipo-modal__lema">“<?php echo justas_e($equipo['lema'] ?? ''); ?>”</p>
                <?php if (justas_archivo_publico_existe($equipo['foto_inchada'] ?? '')): ?><img class="equipo-modal__foto" src="<?php echo justas_e($equipo['foto_inchada']); ?>" alt="Inchada del equipo <?php echo justas_e($equipo['nombre'] ?? ''); ?>" loading="lazy"><?php endif; ?>
                <h3>Representantes del equipo</h3>
                <div class="representantes-grid">
    <?php foreach ([
        ['cargo' => 'Capitán del equipo', 'detalle' => '', 'campo' => 'capitan'], 
        ['cargo' => 'Vicecapitán', 'detalle' => 'Turno mañana', 'campo' => 'vice_manana'], 
        ['cargo' => 'Vicecapitán', 'detalle' => 'Turno tarde', 'campo' => 'vice_tarde']
    ] as $persona): ?>
        <div class="representante">
            <div class="representante__foto">
                <?php if (justas_archivo_publico_existe($equipo[$persona['campo']] ?? '')): ?>
                    <img src="<?php echo justas_e($equipo[$persona['campo']]); ?>" alt="<?php echo justas_e($persona['cargo']); ?>" loading="lazy">
                <?php else: ?>
                    <i class="fas fa-user"></i>
                <?php endif; ?>
            </div>
            <strong><?php echo justas_e($persona['cargo']); ?></strong>
            <?php if (!empty($persona['detalle'])): ?>
                <span><?php echo justas_e($persona['detalle']); ?></span>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>
</div>
            </div>
        </div>
    <?php endforeach; ?>

<?php endif; ?>


<script>

    // MODALES EQUIPOS
    document.querySelectorAll('[data-abrir-equipo]').forEach(function (boton) {
        boton.addEventListener('click', function () {
            var modal = document.getElementById(boton.getAttribute('data-abrir-equipo'));
            if (!modal) return;
            modal.classList.add('abierto');
            modal.setAttribute('aria-hidden', 'false');
            document.body.classList.add('modal-abierto');
        });
    });

    document.querySelectorAll('[data-cerrar-modal]').forEach(function (elemento) {
        elemento.addEventListener('click', function () {
            var modal = elemento.closest('.equipo-modal');
            if (!modal) return;
            modal.classList.remove('abierto');
            modal.setAttribute('aria-hidden', 'true');
            document.body.classList.remove('modal-abierto');
        });
    });

    // GALERÍA Y LIGHTBOX VISOR
    var itemsGaleria = Array.from(document.querySelectorAll('.galeria-card'));
    var itemsFiltrados = itemsGaleria.slice();
    var indiceActual = 0;

    var modalVisor = document.getElementById('modal-galeria-visor');
    var visorContenido = document.getElementById('galeria-contenido-visor');
    var visorTitulo = document.getElementById('galeria-modal-titulo');
    var visorContador = document.getElementById('galeria-modal-contador');

    // FILTROS
    document.querySelectorAll('.galeria-filtro-btn').forEach(function(btn) {
        btn.addEventListener('click', function() {
            document.querySelectorAll('.galeria-filtro-btn').forEach(function(b) { b.classList.remove('activo'); });
            btn.classList.add('activo');
            var filtro = btn.getAttribute('data-filtro');

            itemsFiltrados = [];
            itemsGaleria.forEach(function(card) {
                var tipo = card.getAttribute('data-tipo');
                if (filtro === 'todos' || tipo === filtro) {
                    card.style.display = 'block';
                    itemsFiltrados.push(card);
                } else {
                    card.style.display = 'none';
                }
            });
        });
    });

    // ABRIR VISOR
    itemsGaleria.forEach(function(card) {
        card.addEventListener('click', function() {
            var pos = itemsFiltrados.indexOf(card);
            if (pos !== -1) {
                abrirVisor(pos);
            }
        });
    });

    function abrirVisor(index) {
        if (!itemsFiltrados[index] || !modalVisor) return;
        indiceActual = index;
        mostrarItemVisor(itemsFiltrados[indiceActual]);
        modalVisor.classList.add('abierto');
        modalVisor.setAttribute('aria-hidden', 'false');
        document.body.classList.add('modal-abierto');
    }

    function mostrarItemVisor(card) {
        var tipo = card.getAttribute('data-tipo');
        var src = card.getAttribute('data-src') || '';
        var titulo = card.getAttribute('data-titulo') || '';

        visorContenido.textContent = '';

        if (tipo === 'video') {
            var ytMatch = src.match(/(?:youtu\.be\/|youtube\.com\/(?:embed\/|v\/|watch\?v=|watch\?.+&v=))([\w-]{11})/);
            if (ytMatch && ytMatch[1]) {
                var iframe = document.createElement('iframe');
                iframe.src = 'https://www.youtube.com/embed/' + ytMatch[1] + '?autoplay=1';
                iframe.setAttribute('allow', 'accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture');
                iframe.setAttribute('allowfullscreen', 'true');
                visorContenido.appendChild(iframe);
            } else {
                var video = document.createElement('video');
                video.src = src;
                video.controls = true;
                video.autoplay = true;
                visorContenido.appendChild(video);
            }
        } else {
            var img = document.createElement('img');
            img.src = src;
            img.alt = titulo;
            visorContenido.appendChild(img);
        }

        visorTitulo.textContent = titulo;
        visorContador.textContent = (indiceActual + 1) + ' / ' + itemsFiltrados.length;
    }

    function cerrarVisor() {
        if (!modalVisor) return;
        modalVisor.classList.remove('abierto');
        modalVisor.setAttribute('aria-hidden', 'true');
        document.body.classList.remove('modal-abierto');
        if (visorContenido) visorContenido.innerHTML = '';
    }

    var cerrarOverlay = document.getElementById('galeria-cerrar-overlay');
    var cerrarBtn = document.getElementById('galeria-cerrar-btn');
    if (cerrarOverlay) cerrarOverlay.addEventListener('click', cerrarVisor);
    if (cerrarBtn) cerrarBtn.addEventListener('click', cerrarVisor);

    var btnPrev = document.getElementById('galeria-btn-prev');
    var btnNext = document.getElementById('galeria-btn-next');

    if (btnPrev) {
        btnPrev.addEventListener('click', function() {
            if (itemsFiltrados.length === 0) return;
            indiceActual = (indiceActual - 1 + itemsFiltrados.length) % itemsFiltrados.length;
            mostrarItemVisor(itemsFiltrados[indiceActual]);
        });
    }

    if (btnNext) {
        btnNext.addEventListener('click', function() {
            if (itemsFiltrados.length === 0) return;
            indiceActual = (indiceActual + 1) % itemsFiltrados.length;
            mostrarItemVisor(itemsFiltrados[indiceActual]);
        });
    }

    document.addEventListener('keydown', function (evento) {
        if (evento.key === 'Escape') {
            document.querySelectorAll('.equipo-modal.abierto [data-cerrar-modal]').forEach(function (el) { el.click(); });
            cerrarVisor();
        }
        if (modalVisor && modalVisor.classList.contains('abierto')) {
            if (evento.key === 'ArrowLeft' && btnPrev) btnPrev.click();
            if (evento.key === 'ArrowRight' && btnNext) btnNext.click();
        }
    });

    window.setTimeout(function () {
        var intro = document.getElementById('justas-intro');
        if (intro) { intro.classList.add('justas-intro--salir'); window.setTimeout(function () { intro.remove(); }, 700); }
    }, 2350);

    AOS.init({ duration: 780, easing: 'ease-out-cubic', once: true, offset: 80 });

    // TOGGLE DESPLEGAR DETALLES DE CADA AÑO
    function toggleDetalleHistorial(elementoCabecera) {
        var tarjeta = elementoCabecera.closest('.historial-card');
        if (!tarjeta) return;
        tarjeta.classList.toggle('abierto');
    }

    // TOGGLE BOTÓN "VER MÁS EDICIONES"
    function toggleVerMasHistorial() {
        var grid = document.getElementById('historial-grid');
        var btn = document.getElementById('btn-ver-mas-historial');
        if (!grid || !btn) return;

        var estaExpandido = grid.classList.toggle('expandido');
        
        if (estaExpandido) {
            btn.querySelector('span').textContent = 'Ver Menos';
            btn.querySelector('i').className = 'fas fa-chevron-up';
        } else {
            btn.querySelector('span').textContent = 'Ver Más Ediciones';
            btn.querySelector('i').className = 'fas fa-chevron-down';
        }
    }
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>