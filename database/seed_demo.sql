
INSERT INTO `configuracion` (`clave`, `valor`) VALUES
('anio_admision', '2027'),
('admision_estado', 'preinscripcion'),
('admision_fechas', 'Del 1 al 15 de diciembre');

INSERT INTO `directivos` (`nombre`, `cargo`, `categoria`, `foto`) VALUES
('Prof. Juan Pérez', 'Director General (Demo)', 'Equipo Directivo', 'assets/img/logoysaty.png'),
('Lic. María González', 'Coordinadora Pedagógica (Demo)', 'Equipo Técnico', 'assets/img/logoysaty.png'),
('Lic. Carlos Benítez', 'Secretario General (Demo)', 'Equipo Administrativo', 'assets/img/logoysaty.png');

INSERT INTO `horarios` (`nivel`, `curso`, `seccion`, `turno`, `tipo_bachillerato`, `ruta_archivo`) VALUES
('Nivel Medio', '3er Curso', 'A', 'Mañana', 'BTI', 'assets/docs/horario_demo.pdf'),
('Nivel Medio', '2do Curso', 'B', 'Tarde', 'Ciencias Sociales', 'assets/docs/horario_demo.pdf');

INSERT INTO `noticias` (`titulo`, `descripcion`, `imagen`, `categoria`, `fecha_publicacion`) VALUES
('Inicio del periodo lectivo', 'Damos la bienvenida a estudiantes, docentes y familias al nuevo año escolar.', 'assets/img/logoysaty.png', 'Institucional', '2026-02-20'),
('Feria de Proyectos del BTI', 'Estudiantes de Informática presentaron sitios web, bases de datos y prototipos técnicos.', 'assets/img/logoysaty.png', 'Académico', '2026-09-15'),
('Preparativos de las Justas Estudiantiles', 'Ya están disponibles las modalidades y bases para los equipos de esta edición.', 'assets/img/logoysaty.png', 'Eventos', '2026-10-05');

INSERT INTO `palmares` (`anio`, `ganador_general`, `mister`, `miss`, `hinchada`, `coreografia`) VALUES
(2025, 'Color Celeste', 'Celeste', 'Amarillo', 'Amarillo', 'Verde'),
(2024, 'Color Verde', 'Rojo', 'Celeste', 'Verde', 'Celeste');

INSERT INTO `mensajes_contacto` (`nombre`, `email`, `mensaje`, `fecha`) VALUES
('Usuario de Prueba', 'demo@ejemplo.com', 'Consulta de demostración sobre requisitos de inscripción.', '2026-11-01 09:30:00');

-- Usuario de prueba (usuario: admin_demo | contraseña: password)
INSERT INTO `usuarios` (`username`, `password`, `rol`) VALUES
('admin_demo', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');