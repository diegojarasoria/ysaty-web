<?php
// Plantilla de configuración privada.

const YSATY_DB_HOST = 'localhost';
const YSATY_DB_NAME = 'ysaty_demo';
const YSATY_DB_USER = 'root';
const YSATY_DB_PASS = '';

// Credenciales de respaldo del administrador 
const YSATY_ADMIN_USER = 'admin_demo';
const YSATY_ADMIN_PASSWORD_HASH = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi';

// Credenciales SMTP para envío de correos
const YSATY_SMTP_HOST = 'mail.ejemplo.com';
const YSATY_SMTP_USER = 'no-responder@ejemplo.com';
const YSATY_SMTP_PASS = 'TU_CLAVE_SMTP_AQUI';
const YSATY_SMTP_PORT = 465;

// Destinatario del formulario web
const YSATY_DESTINATARIO = 'contacto@ejemplo.com';

function ysaty_db_connect(): mysqli
{
    mysqli_report(MYSQLI_REPORT_OFF);
    $conexion = mysqli_connect(
        YSATY_DB_HOST,
        YSATY_DB_USER,
        YSATY_DB_PASS,
        YSATY_DB_NAME
    );

    if (!$conexion) {
        error_log('Ysaty: no se pudo conectar a la base de datos.');
        http_response_code(503);
        exit('Estamos realizando tareas de mantenimiento. Volvé a intentarlo más tarde.');
    }

    mysqli_set_charset($conexion, 'utf8mb4');
    return $conexion;
}