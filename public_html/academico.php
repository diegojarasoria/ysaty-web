<?php
$titulo_pagina      = 'Académico - Colegio Nacional EMD Ysaty';
$descripcion_pagina = 'Conocé nuestra oferta académica. Formación integral desde el 7mo grado hasta la especialización técnica y científica.';
$url_canonica       = 'https://ysaty.com.py/academico';
$css_pagina         = 'css/pages/academico.css';

include __DIR__ . '/includes/head.php';
?>
<body>
<?php include __DIR__ . '/includes/header.php'; ?>

    <section class="hero-academico">
        <h1 data-aos="fade-down" data-aos-delay="100">Nuestra Oferta Académica</h1>
        <p data-aos="fade-up" data-aos-delay="200">Formación integral desde el 7mo grado hasta la especialización técnica y científica</p>
    </section>

    <main class="contenedor">
        <h2 class="titulo-seccion" data-aos="fade-up">Educación Escolar Básica (EEB)</h2>
        <p class="descripcion-nivel" data-aos="fade-up" data-aos-delay="100">
            El tercer ciclo de la Educación Escolar Básica consolida los conocimientos del Plan Común Nacional. Fomentamos el pensamiento crítico, la disciplina y preparamos a los estudiantes para la toma de decisiones hacia el bachillerato.
        </p>

        <div class="grid-academico">
            <div class="tarjeta-curso" data-aos="fade-up" data-aos-delay="100">
                <i class="fas fa-compass icono-curso"></i>
                <h3>7mo Grado</h3>
                <p>Etapa de transición y adaptación al nivel secundario. Afianzamos hábitos de estudio y responsabilidad.</p>
                <div class="caja-materias">
                    <h4>Ejes de Estudio</h4>
                    <ul class="lista-materias">
                        <li>Matemática Básica</li>
                        <li>Lengua Castellana y Guaraní</li>
                        <li>Ciencias de la Naturaleza</li>
                        <li>Trabajo y Tecnología</li>
                    </ul>
                </div>
            </div>

            <div class="tarjeta-curso" data-aos="fade-up" data-aos-delay="200">
                <i class="fas fa-book-open icono-curso"></i>
                <h3>8vo Grado</h3>
                <p>Desarrollo profundo del pensamiento lógico, la comprensión lectora y la integración social escolar.</p>
                <div class="caja-materias">
                    <h4>Ejes de Estudio</h4>
                    <ul class="lista-materias">
                        <li>Álgebra Inicial</li>
                        <li>Historia y Geografía</li>
                        <li>Ciencias Experimentales</li>
                        <li>Educación Artística</li>
                    </ul>
                </div>
            </div>

            <div class="tarjeta-curso" data-aos="fade-up" data-aos-delay="300">
                <i class="fas fa-graduation-cap icono-curso"></i>
                <h3>9no Grado</h3>
                <p>Cierre de ciclo. Enfocados en la orientación vocacional para la elección correcta del bachillerato.</p>
                <div class="caja-materias">
                    <h4>Ejes de Estudio</h4>
                    <ul class="lista-materias">
                        <li>Geometría y Física Básica</li>
                        <li>Formación Ética y Ciudadana</li>
                        <li>Orientación Educacional</li>
                        <li>Proyectos de Investigación</li>
                    </ul>
                </div>
            </div>
        </div>

        <h2 class="titulo-seccion" style="margin-top: 80px;" data-aos="fade-up">Educación Media (Bachilleratos)</h2>
        <p class="descripcion-nivel" data-aos="fade-up" data-aos-delay="100">
            Nuestros bachilleratos están diseñados para brindarte las mejores herramientas, ya sea que busques una salida laboral inmediata o la preparación óptima para la universidad.
        </p>

        <h3 class="subtitulo-bachillerato" data-aos="fade-right">Bachilleratos Científicos</h3>
        <div class="grid-academico">
            <div class="tarjeta-curso" data-aos="fade-up" data-aos-delay="100">
                <i class="fas fa-microscope icono-curso"></i>
                <h3>Ciencias Básicas</h3>
                <p>Formación enfocada en comprender nuestro entorno mediante el método científico. Aprenderá a resolver problemas reales aplicando las leyes de la Física, la Química y las Ciencias Naturales.</p>
                <div class="caja-materias">
                    <h4>Plan Específico</h4>
                    <ul class="lista-materias">
                        <li>Física</li>
                        <li>Química</li>
                        <li>Antropología Social</li>
                        <li>Filosofía</li>
                        <li>Artes</li>
                        <li>Biología</li>
                        <li>Lógica Matemática</li>
                        <li>Estadística</li>
                        <li>Geología</li>
                        <li>Educación Ambiental y Salud</li>
                    </ul>
                </div>
                <button type="button" class="btn-perfil" onclick="abrirModal('modal-basicas')">Ver Perfil del Alumno</button>
            </div>

            <div class="tarjeta-curso" data-aos="fade-up" data-aos-delay="200">
                <i class="fas fa-landmark icono-curso"></i>
                <h3>Ciencias Sociales</h3>
                <p>Formación enfocada en la comprensión crítica de nuestra realidad nacional. Aprenderás a utilizar la investigación social y la estadística para proponer soluciones a los problemas del entorno, promoviendo una sociedad más justa y respetuosa de la diversidad.</p>
                <div class="caja-materias">
                    <h4>Plan Específico</h4>
                    <ul class="lista-materias">
                        <li>Antropología Social</li>
                        <li>Filosofía</li>
                        <li>Artes</li>
                        <li>Antropología Cultural</li>
                        <li>Estadística</li>
                        <li>Educación para la Seguridad Vial</li>
                        <li>Investigación Social</li>
                        <li>Política</li>
                        <li>Sociología</li>
                        <li>Educación Económica y Financiera</li>
                    </ul>
                </div>
                <button type="button" class="btn-perfil" onclick="abrirModal('modal-sociales')">Ver Perfil del Alumno</button>
            </div>

            <div class="tarjeta-curso" data-aos="fade-up" data-aos-delay="300">
                <i class="fas fa-palette icono-curso"></i>
                <h3>Letras y Artes</h3>
                <p>Formación enfocada en el desarrollo de la competencia comunicativa, la sensibilidad estética y la apreciación de la cultura. Aprenderás a expresarte a través de la literatura y diversas disciplinas artísticas, promoviendo el patrimonio cultural nacional y universal.</p>
                <div class="caja-materias">
                    <h4>Plan Específico</h4>
                    <ul class="lista-materias">
                        <li>Análisis del Discurso</li>
                        <li>Comunicación Oral</li>
                        <li>Comunicación Escrita</li>
                        <li>Música</li>
                        <li>Artes Plásticas</li>
                        <li>Danza</li>
                        <li>Teatro</li>
                    </ul>
                </div>
                <button type="button" class="btn-perfil" onclick="abrirModal('modal-letras')">Ver Perfil del Alumno</button>
            </div>
        </div>

        <h3 class="subtitulo-bachillerato" data-aos="fade-right">Bachilleratos Técnicos</h3>
        <div class="grid-academico">
            <div class="tarjeta-curso" style="border-top-color: #2c3e50;" data-aos="fade-up" data-aos-delay="100">
                <i class="fas fa-laptop-code icono-curso" style="color: #2c3e50;"></i>
                <h3>Informática (BTI)</h3>
                <p>Desarrollo integral de habilidades tecnológicas. Preparación centrada en la programación de aplicaciones, la instalación de hardware y software, y la asistencia técnica a usuarios, aplicando siempre criterios de calidad en cada proyecto.</p>
                <div class="caja-materias">
                    <h4>Materias Técnicas</h4>
                    <ul class="lista-materias">
                        <li>Dibujo Técnico</li>
                        <li>Gabinete de Informática - Software</li>
                        <li>Gabinete de Informática - Laboratorio</li>
                        <li>Gabinete de Informática - Hardware</li>
                        <li>Algoritmia</li>
                        <li>Administración Financiera</li>
                        <li>Matemática Aplicada a la Informática</li>
                    </ul>
                </div>
                <button type="button" class="btn-perfil" onclick="abrirModal('modal-info')">Ver Perfil del Alumno</button>
            </div>

            <div class="tarjeta-curso" style="border-top-color: #2c3e50;" data-aos="fade-up" data-aos-delay="200">
                <i class="fas fa-calculator icono-curso" style="color: #2c3e50;"></i>
                <h3>Administración de Negocios (BATAN)</h3>
                <p>Preparación orientada a comprender el funcionamiento de las organizaciones dentro del mercado económico nacional. Te capacitamos para ejecutar trabajos administrativos y contables con responsabilidad, destreza y el uso de la tecnología.</p>
                <div class="caja-materias">
                    <h4>Materias Técnicas</h4>
                    <ul class="lista-materias">
                        <li>Mercadotecnia</li>
                        <li>Contabilidad y Gabinete de Gestión</li>
                        <li>Informática</li>
                        <li>Administración de Empresas</li>
                        <li>Economía</li>
                    </ul>
                </div>
                <button type="button" class="btn-perfil" onclick="abrirModal('modal-admin')">Ver Perfil del Alumno</button>
            </div>

            <div class="tarjeta-curso" style="border-top-color: #2c3e50;" data-aos="fade-up" data-aos-delay="300">
                <i class="fas fa-cogs icono-curso" style="color: #2c3e50;"></i>
                <h3>Mercadotecnia (BTM)</h3>
                <p>Formación especializada en entender al consumidor y el comportamiento del mercado. Aprenderás a diseñar investigaciones, formular estrategias comerciales y crear campañas publicitarias, preparándote para impulsar ventas y liderar proyectos de microemprendimiento con ética y responsabilidad.</p>
                <div class="caja-materias">
                    <h4>Materias Técnicas</h4>
                    <ul class="lista-materias">
                        <li>Contabilidad</li>
                        <li>Administración de Empresas</li>
                        <li>Mercadotecnia y Gabinete (Informática)</li>
                        <li>Publicidad</li>
                    </ul>
                </div>
                <button type="button" class="btn-perfil" onclick="abrirModal('modal-merca')">Ver Perfil del Alumno</button>
            </div>

            <div class="tarjeta-curso" style="border-top-color: #2c3e50;" data-aos="fade-up" data-aos-delay="400">
                <i class="fas fa-pen-nib icono-curso" style="color: #2c3e50;"></i>
                <h3>Diseño Gráfico y Publicidad (DGP)</h3>
                <p>Formación especializada en comunicación visual y conceptualización creativa. Aprenderás a desarrollar marcas corporativas, diseñar piezas publicitarias y diagramar material editorial, dominando tanto la estética del diseño como los procesos técnicos de producción e impresión gráfica.</p>
                <div class="caja-materias">
                    <h4>Materias Técnicas</h4>
                    <ul class="lista-materias">
                        <li>Técnica y Tecnología</li>
                        <li>Ilustración</li>
                        <li>Fotografía</li>
                        <li>Industria Gráfica</li>
                        <li>Gráfica Computarizada</li>
                        <li>Publicidad</li>
                        <li>Taller de Diseño</li>
                        <li>Historia del Diseño</li>
                    </ul>
                </div>
                <button type="button" class="btn-perfil" onclick="abrirModal('modal-diseno')">Ver Perfil del Alumno</button>
            </div>

            <div class="tarjeta-curso" style="border-top-color: #2c3e50;" data-aos="fade-up" data-aos-delay="500">
                <i class="fas fa-running icono-curso" style="color: #2c3e50;"></i>
                <h3>Asistencia Deportiva (BTAD)</h3>
                <p>Formación integral en gestión y práctica deportiva. Aprenderás a brindar asistencia en educación física, periodismo deportivo, administración de clubes y masajes terapéuticos, liderando grupos con un fuerte dominio técnico y táctico.</p>
                <div class="caja-materias">
                    <h4>Materias Técnicas</h4>
                    <ul class="lista-materias">
                        <li>Periodismo Deportivo</li>
                        <li>Nutrición del Deportista</li>
                        <li>Teoría de la Educación Física</li>
                        <li>Práctica de la Educación Física</li>
                        <li>Anatomía, Fisioterapia y Primeros Auxilios</li>
                        <li>Economía, Gestión y Legislación Deportiva</li>
                        <li>Metodología de la Investigación</li>
                        <li>Pasantía Laboral</li>
                    </ul>
                </div>
                <button type="button" class="btn-perfil" onclick="abrirModal('modal-deporte')">Ver Perfil del Alumno</button>
            </div> 
        </div>
    </main>

    <!-- ===== MODALES ===== -->
    <div id="modal-info" class="modal-fondo">
        <div class="modal-caja modal-animar-zoom">
            <span class="cerrar-modal" onclick="cerrarModal('modal-info')">&times;</span>
            <h3 class="modal-titulo">Competencias del Egresado: Informática (BTI)</h3>
            <p class="modal-texto">Al término de los cursos de formación, el alumno/a será capaz de:</p>
            <ul class="modal-lista">
                <li><i class="fas fa-check-circle"></i> Emplear conocimientos científicos, humanísticos y tecnológicos en la práctica laboral de su especialidad y la posibilidad de proseguir con sus estudios superiores.</li>
                <li><i class="fas fa-check-circle"></i> Realizar mantenimiento técnico preventivo y correctivo a equipos, insumos, productos y sistemas informáticos básicos.</li>
                <li><i class="fas fa-check-circle"></i> Aplicar criterios de calidad en los procesos para elaborar trabajos de producción de software.</li>
                <li><i class="fas fa-check-circle"></i> Desarrollar programas de aplicación de complejidad básica utilizando diversos paradigmas de programación.</li>
                <li><i class="fas fa-check-circle"></i> Instalar y configurar sistemas informáticos básicos (hardware y software).</li>
                <li><i class="fas fa-check-circle"></i> Brindar asistencia técnica a usuarios y asesorar en la compra-venta de equipos informáticos</li>
                <li><i class="fas fa-check-circle"></i> Aplicar con eficiencia y eficacia los conocimientos tecnológicos e informáticos adquiridos, para la ejecución de trabajos de calidad, que garanticen la información veraz para la toma de decisiones.</li>
            </ul>
        </div>
    </div>

    <div id="modal-admin" class="modal-fondo">
        <div class="modal-caja modal-animar-zoom">
            <span class="cerrar-modal" onclick="cerrarModal('modal-admin')">&times;</span>
            <h3 class="modal-titulo">Perfil del Egresado: Administración de Negocios</h3>
            <p class="modal-texto">Al término de los cursos de formación, el alumno/a será capaz de:</p>
            <ul class="modal-lista">
                <li><i class="fas fa-check-circle"></i> Aplicar herramientas administrativas y contables básicas en situaciones propias de una organización.</li>
                <li><i class="fas fa-check-circle"></i> Comprender y describir las funciones administrativas que permiten el funcionamiento y desarrollo de las empresas dentro del mercado económico nacional.</li>
                <li><i class="fas fa-check-circle"></i> Aplicar habilidades y destrezas específicas en la ejecución de trabajos administrativos y contables, utilizando procesos tecnológicos y prácticos con responsabilidad y ética profesional.</li>
            </ul>
        </div>
    </div>

    <div id="modal-merca" class="modal-fondo">
        <div class="modal-caja modal-animar-zoom">
            <span class="cerrar-modal" onclick="cerrarModal('modal-merca')">&times;</span>
            <h3 class="modal-titulo">Perfil del Egresado: Mercadotecnia</h3>
            <p class="modal-texto">Al término de los cursos de formación, el alumno/a será capaz de:</p>
            <ul class="modal-lista">
                <li><i class="fas fa-check-circle"></i> Analizar las necesidades, deseos y comportamiento de los consumidores.</li>
                <li><i class="fas fa-check-circle"></i> Identificar y aplicar las bases de segmentación, selección del mercado objetivo y posicionamiento empresarial.</li>
                <li><i class="fas fa-check-circle"></i> Analizar el sistema de información de mercadotecnia de una empresa.</li>
                <li><i class="fas fa-check-circle"></i> Diseñar y ejecutar investigaciones de mercado mediante encuestas, entrevistas, muestreo y análisis de datos.</li>
                <li><i class="fas fa-check-circle"></i> Formular estrategias relacionadas con productos, precios, promoción y canales de distribución.</li>
                <li><i class="fas fa-check-circle"></i> Diseñar acciones publicitarias y de comunicación adaptadas al público objetivo.</li>
                <li><i class="fas fa-check-circle"></i> Aplicar técnicas de ventas, atención al cliente, merchandising, promoción y relaciones públicas.</li>
                <li><i class="fas fa-check-circle"></i> Utilizar herramientas informáticas para procesar, presentar y comunicar información comercial.</li>
                <li><i class="fas fa-check-circle"></i> Participar en la creación y desarrollo de proyectos de microemprendimiento.</li>
                <li><i class="fas fa-check-circle"></i> Analizar oportunidades de comercialización en mercados nacionales e internacionales.</li>
                <li><i class="fas fa-check-circle"></i> Tomar decisiones empresariales con pensamiento crítico, responsabilidad, ética y respeto hacia los consumidores.</li>
            </ul>
        </div>
    </div>

    <div id="modal-diseno" class="modal-fondo">
        <div class="modal-caja modal-animar-zoom">
            <span class="cerrar-modal" onclick="cerrarModal('modal-diseno')">&times;</span>
            <h3 class="modal-titulo">Perfil del Egresado: Diseño Gráfico y Publicidad</h3>
            <p class="modal-texto">Al término de los cursos de formación, el alumno/a será capaz de:</p>
            <ul class="modal-lista">
                <li><i class="fas fa-check-circle"></i> Participar en equipos de programación y conceptualización creativa de piezas y campañas de comunicación visual.</li>
                <li><i class="fas fa-check-circle"></i> Desarrollar la implementación de información didáctica, como libros, revistas, periódicos, esquemas y diagramas.</li>
                <li><i class="fas fa-check-circle"></i> Diagramar y armar piezas de información persuasiva, como avisos publicitarios para prensa, volantes, afiches y carteles de vía pública.</li>
                <li><i class="fas fa-check-circle"></i> Desarrollar signos de identidad de empresas, instituciones o eventos, como marcas, símbolos o logotipos y sus aplicaciones básicas.</li>
                <li><i class="fas fa-check-circle"></i> Supervisar procesos de producción de boletos, cartelería de vía pública y procesos de pre-impresión.</li>
                <li><i class="fas fa-check-circle"></i> Evaluar la calidad comunicativa y de resolución de ilustraciones, material fotográfico, originales y materiales de impresión.</li>
                <li><i class="fas fa-check-circle"></i> Acopiar y procesar la información requerida por la dirección creativa para el desarrollo gráfico de las soluciones.</li>
                <li><i class="fas fa-check-circle"></i> Manejar con solvencia técnica mínima los aspectos funcionales y estéticos de la comunicación textual, abstracta e icónica.</li>
                <li><i class="fas fa-check-circle"></i> Diseñar piezas gráficas y producir los correspondientes originales de impresión, considerando los sistemas de reproducción gráfica y materiales de soporte adecuados.</li>
            </ul>
        </div>
    </div>

    <div id="modal-deporte" class="modal-fondo">
        <div class="modal-caja modal-animar-zoom">
            <span class="cerrar-modal" onclick="cerrarModal('modal-deporte')">&times;</span>
            <h3 class="modal-titulo">Perfil del Egresado: Asistencia Deportiva</h3>
            <p class="modal-texto">Al término de los cursos de formación, el alumno/a será capaz de:</p>
            <ul class="modal-lista">
                <li><i class="fas fa-check-circle"></i> Asistir en medios periodísticos escritos, radiales y televisivos.</li>
                <li><i class="fas fa-check-circle"></i> Dar apoyo administrativo en clubes e instituciones deportivas.</li>
                <li><i class="fas fa-check-circle"></i> Promover asistencia práctica e integral en el área de Educación Física.</li>
                <li><i class="fas fa-check-circle"></i> Dar apoyo técnico y táctico como ayudante de campo, con amplio dominio de reglamentos.</li>
                <li><i class="fas fa-check-circle"></i> Aplicar técnicas de masajes deportivos y recuperación física.</li>
                <li><i class="fas fa-check-circle"></i> Conducir grupos juveniles con ética profesional y una base sólida para el arbitraje.</li>
            </ul>
        </div>
    </div>

    <div id="modal-basicas" class="modal-fondo">
        <div class="modal-caja modal-animar-zoom">
            <span class="cerrar-modal" onclick="cerrarModal('modal-basicas')">&times;</span>
            <h3 class="modal-titulo">Perfil del Egresado: Ciencias Básicas</h3>
            <p class="modal-texto">Al término del curso, el alumno/a tendrá una sólida base científica y será capaz de:</p>
            <ul class="modal-lista">
                <li><i class="fas fa-check-circle"></i> Aplicar los procesos del método científico en la comprensión y en la solución de situaciones problemáticas del entorno.</li>
                <li><i class="fas fa-check-circle"></i> Emprender acciones tendientes a la conservación y a la preservación del ambiente, así como a la promoción de estilos de vida saludable.</li>
                <li><i class="fas fa-check-circle"></i> Resolver situaciones problemáticas referidas a fenómenos del entorno que requieran de los principios y de las leyes de la Física.</li>
                <li><i class="fas fa-check-circle"></i> Aplicar los fundamentos de la química en la solución de problemas relacionados a las transformaciones que sufren la materia.</li>
            </ul>
        </div>
    </div>

    <div id="modal-sociales" class="modal-fondo">
        <div class="modal-caja modal-animar-zoom">
            <span class="cerrar-modal" onclick="cerrarModal('modal-sociales')">&times;</span>
            <h3 class="modal-titulo">Perfil del Egresado: Ciencias Sociales</h3>
            <p class="modal-texto">Al término del curso, el alumno/a tendrá una fuerte comprensión de la sociedad y será capaz de:</p>
            <ul class="modal-lista">
                <li><i class="fas fa-check-circle"></i> Asumir actitud de respeto y comprensión hacia la diversidad cultural y étnica de los habitantes del Paraguay.</li>
                <li><i class="fas fa-check-circle"></i> Aplicar el cálculo de medidas estadísticas y los métodos aprendidos en la disciplina en el estudio de la realidad social.</li>
                <li><i class="fas fa-check-circle"></i> Practicar las normas de seguridad vial con miras al cuidado de su propia vida y la de los demás.</li>
                <li><i class="fas fa-check-circle"></i> Utilizar la metodología de la investigación social en la búsqueda de soluciones a problemas del entorno social.</li>
                <li><i class="fas fa-check-circle"></i> Aplicar los principios de la política en los espacios de participación, contribuyendo al logro de una sociedad más justa e igualitaria.</li>
                <li><i class="fas fa-check-circle"></i> Manifestar actitud crítica respecto a la realidad nacional a partir de la interpretación de los fenómenos sociales que influyen en la conformación de la sociedad actual.</li>
                <li><i class="fas fa-check-circle"></i> Aplicar los conocimientos de la educación económica en la toma de decisiones financieras para beneficio personal, comunitario y nacional.</li>
            </ul>
        </div>
    </div>

    <!-- ===== MODAL: LETRAS Y ARTES ===== -->
    <div id="modal-letras" class="modal-fondo">
        <div class="modal-caja modal-animar-zoom">
            <span class="cerrar-modal" onclick="cerrarModal('modal-letras')">&times;</span>
            <h3 class="modal-titulo">Perfil del Egresado: Letras y Artes</h3>
            <p class="modal-texto">Al término del curso, el alumno/a será capaz de:</p>
            <ul class="modal-lista">
                <li><i class="fas fa-check-circle"></i> Afianzar la competencia comunicativa en las dos lenguas oficiales y en lenguas extranjeras para el relacionamiento y la producción de conocimientos.</li>
                <li><i class="fas fa-check-circle"></i> Desarrollar la sensibilidad, el goce estético y el pensamiento divergente y autónomo para participar activamente de la vida cultural.</li>
                <li><i class="fas fa-check-circle"></i> Producir y analizar textos literarios y no literarios, demostrando capacidad de comprensión, argumentación e inferencia crítica.</li>
                <li><i class="fas fa-check-circle"></i> Manifestar amor, respeto y valoración hacia la propia cultura, enmarcados en los principios de equidad, como miembros de un país pluriétnico y pluricultural.</li>
                <li><i class="fas fa-check-circle"></i> Promover actitudes de valoración, conservación y difusión del patrimonio cultural e histórico, tanto nacional como universal.</li>
                <li><i class="fas fa-check-circle"></i> Utilizar sus saberes artísticos y literarios para proteger el entorno natural y cultural como contextos para el desarrollo humano.</li>
            </ul>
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

        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                document.querySelectorAll('.modal-fondo').forEach(function(modal) {
                    modal.style.display = 'none';
                });
            }
        });
    </script>

<?php include __DIR__ . '/includes/footer.php'; ?>