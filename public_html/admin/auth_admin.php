<?php
// Bloquear acceso directo si alguien escribe /admin/auth_admin.php en el navegador
if (basename($_SERVER['PHP_SELF']) === 'auth_admin.php') {
    http_response_code(403);
    exit('Acceso prohibido.');
}

// Cargar configuración privada fuera de public_html (sube 2 niveles: de /admin a /public_html y luego a la raíz)
require_once dirname(__DIR__, 2) . '/ysaty_private/config.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 1. CERRAR SESIÓN
if (isset($_GET['salir'])) {
    session_unset();
    session_destroy();
    header("Location: login.php");
    exit();
}

// 2. FUNCIÓN PARA EXIGIR ROLES PERMITIDOS EN CADA PANTALLA
function admin_requerir_rol(array $roles_autorizados) {
    $rol_actual = strtolower(trim($_SESSION['rol'] ?? ''));
    if (empty($rol_actual) || !in_array($rol_actual, $roles_autorizados, true)) {
        header("Location: login.php");
        exit();
    }
    return $rol_actual;
}

// 3. GENERACIÓN Y VALIDACIÓN DE TOKEN CSRF
if (empty($_SESSION['admin_csrf'])) {
    $_SESSION['admin_csrf'] = bin2hex(random_bytes(32));
}
$admin_csrf = $_SESSION['admin_csrf'];
$admin_csrf_html = htmlspecialchars($admin_csrf, ENT_QUOTES, 'UTF-8');

if (!function_exists('admin_csrf_valido')) {
    function admin_csrf_valido($token) {
        return is_string($token) && isset($_SESSION['admin_csrf']) && hash_equals($_SESSION['admin_csrf'], $token);
    }
}

// 4. CONEXIÓN GLOBAL PARA EL ADMIN
$conexion = ysaty_db_connect();
$mensaje = "";