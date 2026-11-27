<?php
$titulo_pagina      = 'Instalaciones - Colegio Nacional EMD Ysaty';
$descripcion_pagina = 'Conocé nuestras instalaciones: polideportivo, laboratorios de informática y ciencias, cancha sintética, biblioteca y más espacios modernos.';
$url_canonica       = 'https://ysaty.com.py/instalaciones';
$css_pagina         = 'css/pages/instalaciones.css';

include __DIR__ . '/includes/head.php';
?>
<body>
<?php include __DIR__ . '/includes/header.php'; ?>

    <section class="hero-instalaciones">
        <h1 data-aos="fade-down" data-aos-delay="100">Nuestras Instalaciones</h1>
        <p data-aos="fade-up" data-aos-delay="200">Espacios modernos pensados para el crecimiento y bienestar estudiantil</p>
    </section>

    <main class="contenedor">
        <!-- GRILLA PRINCIPAL -->
        <div class="grid-instalaciones">
            <div class="tarjeta-instalacion" data-aos="zoom-in" data-aos-delay="100">
                <div class="img-contenedor hover-slider">
                    <img src="assets/img/instalaciones/cantina.jpg" alt="Cantina 1" class="slide-img activa" loading="lazy">
                </div>
                <div class="info-instalacion">
                    <h3>Cantina</h3>
                    <p>Espacio amplio y cómodo para el descanso y la alimentación de nuestros alumnos.</p>
                </div>
            </div>

            <div class="tarjeta-instalacion" data-aos="zoom-in" data-aos-delay="200">
                <div class="img-contenedor hover-slider">
                    <img src="assets/img/instalaciones/polideportivo.jpg" alt="Polideportivo 1" class="slide-img activa" loading="lazy">
                </div>
                <div class="info-instalacion">
                    <h3>Polideportivo</h3>
                    <p>Disponemos de un polideportivo techado, adecuado para el desarrollo de diversas actividades deportivas.</p>
                </div>
            </div>
            
            <div class="tarjeta-instalacion" data-aos="zoom-in" data-aos-delay="300">
                <div class="img-contenedor hover-slider">
                    <img src="assets/img/instalaciones/sintetica.jpg" alt="Sintética 1" class="slide-img activa" loading="lazy">
                    <img src="assets/img/instalaciones/sintetica2.jpg" alt="Sintética 2" class="slide-img" loading="lazy">
                </div>
                <div class="info-instalacion">
                    <h3>Cancha Sintética</h3>
                    <p>Nuestra cancha de fútbol con pasto sintético de alta calidad para recreación y torneos.</p>
                </div>
            </div>

            <div class="tarjeta-instalacion" data-aos="zoom-in" data-aos-delay="400">
                <div class="img-contenedor hover-slider">
                    <img src="assets/img/instalaciones/informatica.jpg" alt="Informática 1" class="slide-img activa" loading="lazy">
                    <img src="assets/img/instalaciones/informatica2.jpg" alt="Informática 2" class="slide-img" loading="lazy">
                </div>
                <div class="info-instalacion">
                    <h3>Laboratorios de Informática</h3>
                    <p>Equipos modernos para el aprendizaje técnico y especializado en sistemas.</p>
                </div>
            </div>

            <div class="tarjeta-instalacion tarjeta-laboratorio" data-aos="zoom-in" data-aos-delay="450">
                <div class="img-contenedor hover-slider">
                    <img src="assets/img/instalaciones/laboratorio/IMG_9550.jpg" alt="Laboratorio de Ciencias Básicas" class="slide-img activa" loading="lazy">
                </div>
                <div class="info-instalacion">
                    <h3>Laboratorio de Ciencias Básicas</h3>
                    <p>Un espacio para aprender ciencias mediante la observación, la experimentación y el trabajo práctico.</p>
                    <a class="btn-ver-laboratorio" href="laboratorio">Ver laboratorio <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>

            <div class="tarjeta-instalacion" data-aos="zoom-in" data-aos-delay="500">
                <div class="img-contenedor hover-slider">
                    <img src="assets/img/instalaciones/patio.jpg" alt="Patio 1" class="slide-img activa" loading="lazy">
                </div>
                <div class="info-instalacion">
                    <h3>Patio de Honor</h3>
                    <p>El corazón del colegio, donde celebramos nuestros actos cívicos y encuentros culturales.</p>
                </div>
            </div>

            <div class="tarjeta-instalacion" data-aos="zoom-in" data-aos-delay="600">
                <div class="img-contenedor hover-slider">
                    <img src="assets/img/instalaciones/pabellones.jpg" alt="Pabellones 1" class="slide-img activa" loading="lazy">
                    <img src="assets/img/instalaciones/pabellones2.jpg" alt="Pabellones 2" class="slide-img" loading="lazy">
                </div>
                <div class="info-instalacion">
                    <h3>Pabellones de Clases</h3>
                    <p>Aulas ventiladas y seguras distribuidas en pabellones modernos para cada especialidad.</p>
                </div>
            </div>

            <div class="tarjeta-instalacion" data-aos="zoom-in" data-aos-delay="300">
                <div class="img-contenedor hover-slider">
                    <img src="assets/img/instalaciones/comedor.JPG" alt="Comedor" class="slide-img activa" loading="lazy">
                </div>
                <div class="info-instalacion">
                    <h3>Comedor</h3>
                    <p>Un ambiente limpio y acogedor donde los estudiantes pueden disfrutar de sus comidas y compartir momentos de esparcimiento.</p>
                </div>
            </div>

            <div class="tarjeta-instalacion" data-aos="zoom-in" data-aos-delay="300">
                <div class="img-contenedor hover-slider">
                    <img src="assets/img/instalaciones/Biblioteca.jpg" alt="Biblioteca" class="slide-img activa" loading="lazy">
                    <img src="assets/img/instalaciones/Biblioteca 2.jpg" alt="Biblioteca 2" class="slide-img" loading="lazy">
                </div>
                <div class="info-instalacion">
                    <h3>Biblioteca</h3>
                    <p>Un espacio tranquilo y climatizado, equipado con un amplio acervo de libros para la lectura, investigación y estudio.</p>
                </div>
            </div>
        </div>

        <div class="seccion-devocion" data-aos="fade-up">
            <div class="devocion-texto" data-aos="fade-right" data-aos-delay="200">
                <h2>Nuestra devoción a María Auxiliadora</h2>
                <p>Como comunidad educativa, somos devotos de la Virgen María Auxiliadora, nuestra Madre y protectora. Su imagen, ubicada en nuestra hermosa gruta y rodeada de la naturaleza, representa para nosotros un símbolo de fe, amor y esperanza.</p>
            </div>
            <div class="devocion-imagen-contenedor" data-aos="zoom-in" data-aos-delay="400">
                <!-- (Close-up de la virgen) - Se ve por defecto -->
                <img src="assets/img/instalaciones/virgenmaria.jpg" alt="Virgen María Auxiliadora" class="img-devocion img-principal" loading="lazy">
                <!-- (Gruta completa) - Aparece a los 5 segundos  -->
                <img src="assets/img/instalaciones/virgenmaria2.jpg" alt="Gruta de la Virgen María Auxiliadora" class="img-devocion img-secundaria" loading="lazy">
            </div>
        </div>


        <div class="servicios-extra" data-aos="fade-up">
            <h3><i class="fas fa-plus-circle" style="font-size: 1.2rem;"></i> Contamos también con:</h3>
            <ul class="lista-servicios">
                <li><i class="fas fa-user-md"></i> Servicio Médico</li>
                <li><i class="fas fa-tooth"></i> Odontología</li>
                <li><i class="fas fa-store"></i> Librería Escolar</li>
                <li><i class="fas fa-users"></i> Salón Multiuso</li>
            </ul>
        </div>

    </main>

    <script>         
        document.querySelectorAll('.tarjeta-instalacion').forEach(tarjeta => {
            let intervalo;
            const contenedor = tarjeta.querySelector('.hover-slider');
            if(!contenedor) return; 
            
            const imagenes = contenedor.querySelectorAll('.slide-img');
            if(imagenes.length <= 1) return; 
            
            let indice = 0;

            tarjeta.addEventListener('mouseenter', () => {
                intervalo = setInterval(() => {
                    imagenes[indice].classList.remove('activa');
                    indice = (indice + 1) % imagenes.length;
                    imagenes[indice].classList.add('activa');
                }, 3000);
            });

            tarjeta.addEventListener('mouseleave', () => {
                clearInterval(intervalo);
                imagenes[indice].classList.remove('activa');
                indice = 0;
                imagenes[0].classList.add('activa');
            });
        });
    </script>

<?php include __DIR__ . '/includes/footer.php'; ?>