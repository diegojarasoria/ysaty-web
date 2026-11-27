# Sitio Web Institucional - Colegio Nacional E.M.D. Ysaty

Plataforma web institucional y panel de administración desarrollados para el **Colegio Nacional E.M.D. Ysaty** (Asunción, Paraguay).

- **Sitio en producción:** [ysaty.com.py](https://ysaty.com.py)
- **Stack:** PHP 8+, MySQL (MySQLi), HTML5, CSS3, JavaScript.

## Funcionalidades principales

- **Portal público:** Noticias dinámicas, oferta académica, horarios en PDF, calendario escolar y módulo de admisiones configurable según la etapa lectiva (oculto, pre-inscripción o inscripción).
- **Selector de idioma:** Cambio rápido Español / Inglés (ES/EN) persistido mediante cookies.
- **Módulo de "Las Justas":** Sección dinámica del evento anual con gestión de equipos, modalidades en PDF, galería multimedia (fotos/videos) e historial de ganadores.
- **Panel administrativo (`admin/`):** Acceso por roles (`admin`, `gestion`, etc.), protección CSRF en formularios, carga validada de imágenes/PDFs y edición de configuración general sin tocar código.
- **Seguridad básica:** Separación de credenciales fuera del directorio público (`ysaty_private/`), saneamiento de salidas con `htmlspecialchars` y limpieza de archivos físicos al eliminar registros.

## Estructura del proyecto

├── admin/                 # Panel de gestión por roles (equipo, admisiones, justas)
├── assets/                # Imágenes, documentos y recursos estáticos
├── css/                   # Estilos globales y hojas modulares por página
├── database/
│   ├── schema.sql         # Estructura de tablas (sin datos reales)
│   └── seed_demo.sql      # Registros de prueba para entorno local
├── includes/              # Componentes reutilizables (head, header, footer, justas)
├── ysaty_private/
│   └── config.example.php # Plantilla de conexión a base de datos
└── index.php              # Portada institucional

## Instalación en entorno local (XAMPP)

1. Cloná el repositorio dentro de `htdocs/`:
   git clone https://github.com/TU_USUARIO/ysaty-web.git
2. Creá una base de datos llamada `ysaty_demo` en phpMyAdmin e importá `database/schema.sql` y luego `database/seed_demo.sql`.
3. Copiá `ysaty_private/config.example.php` como `ysaty_private/config.php` y completá tus credenciales de MySQL local.
4. Abrí `http://localhost/ysaty-web/` en tu navegador.

## Nota de privacidad

Por motivos de seguridad institucional, este repositorio contiene únicamente el código fuente y datos ficticios de demostración. Las credenciales de producción y los datos reales de la comunidad educativa fueron excluidos.