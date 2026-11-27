
<?php

date_default_timezone_set('America/Asuncion');

setlocale(LC_TIME, 'es_PY.UTF-8', 'es_ES.UTF-8', 'spanish');

// Detecta el nombre de la página actual sin la extensión .php
$pagina_actual = basename($_SERVER['PHP_SELF'], '.php');
?>

<div class="top-bar">
    <div class="contenido-top-bar">
        <div class="top-bar-info">
            <span><i class="fas fa-phone-alt"></i> (021) 552 042</span>
            <span class="separador">|</span>
            <span><i class="far fa-clock"></i> Lun - Vie: 07:00 a 18:00hs</span>
            <span class="separador">|</span>
            <span><i class="fas fa-map-marker-alt"></i> Av. Rep. Argentina 2865, Asunción</span>
        </div>
        <div class="top-bar-sociales">
            <span>Seguinos:</span>
            <a href="https://facebook.com/" target="_blank" rel="noopener noreferrer" title="Facebook"><i class="fab fa-facebook-f"></i></a>
            <a href="https://instagram.com/" target="_blank" rel="noopener noreferrer" title="Instagram"><i class="fab fa-instagram"></i></a>
            <a href="https://www.tiktok.com/" target="_blank" rel="noopener noreferrer" title="TikTok"><i class="fab fa-tiktok"></i></a>
            <span class="separador">|</span>
            <div class="selector-idioma notranslate" aria-label="Cambiar idioma">
                <i class="fas fa-globe"></i>
                <button type="button" class="btn-idioma" data-lang="es" onclick="cambiarIdioma('es')">ES</button>
                <span>/</span>
                <button type="button" class="btn-idioma" data-lang="en" onclick="cambiarIdioma('en')">EN</button>
            </div>
        </div>
    </div>
</div>

<header class="header">
    <div class="contenido-header">
        <div class="header__izquierda">
            <button type="button" class="menu-toggle" onclick="toggleMenu()" aria-label="Abrir menú"><i class="fas fa-bars" id="icono-menu"></i></button>
            <a href="index" class="header__logo">
                <img src="assets/img/logoysaty.png" alt="Logo Ysaty" class="header__logo--imagen">
                <div>
                    <span class="header__logo--titulo">Colegio Ysaty</span>
                    <span class="header__logo--subtitulo">Asunción - Paraguay</span>
                </div>
            </a>
        </div>
        <nav class="navegacion" id="nav-principal">
            <ul class="navegacion__links">
                <li>
                    <a href="index" class="links <?php echo ($pagina_actual == 'index') ? 'activo' : ''; ?>">Inicio</a>
                </li>
                <li>
                    <a href="nosotros" class="links <?php echo ($pagina_actual == 'nosotros') ? 'activo' : ''; ?>">Nosotros</a>
                </li>
                <li class="dropdown">

                    <a href="#" class="links <?php echo in_array($pagina_actual, ['academico', 'horarios', 'calendario']) ? 'activo' : ''; ?>">
                        Académico <i class="fas fa-chevron-down"></i>
                    </a>
                    <div class="dropdown-content">
                        <a href="academico">Niveles</a>
                        <a href="horarios">Horarios de Clase</a>
                        <a href="calendario">Calendario Escolar</a>
                    </div>
                </li>
                <li>
                    <a href="instalaciones" class="links <?php echo in_array($pagina_actual, ['instalaciones', 'laboratorio']) ? 'activo' : ''; ?>">Instalaciones</a>
                </li>
                <li>
                    <a href="noticias" class="links <?php echo in_array($pagina_actual, ['noticias', 'articulo']) ? 'activo' : ''; ?>">Noticias</a>
                </li>
                <li>
                    <a href="contacto" class="links <?php echo ($pagina_actual == 'contacto') ? 'activo' : ''; ?>">Contacto</a>
                </li>
            </ul>
        </nav>
    </div>
</header>