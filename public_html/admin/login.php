<?php
require_once dirname(__DIR__, 2) . '/ysaty_private/config.php';
session_start();

// PERMITIR LIMPIEZA DE SESIÓN SI HAY UN BUCLE
if (isset($_GET['limpiar'])) {
    session_unset();
    session_destroy();
    session_start();
}

// 1. SI LA SESIÓN TIENE UN ROL VÁLIDO, REDIRIGIR A SU PANEL
$rol_actual = strtolower(trim($_SESSION['rol'] ?? ''));

if (!empty($rol_actual)) {
    if ($rol_actual === 'horarios') {
        header("Location: horarios.php");
        exit();
    } elseif ($rol_actual === 'noticias') {
        header("Location: noticias.php");
        exit();
    } elseif ($rol_actual === 'gestion') {
        header("Location: gestion.php");
        exit();
    } elseif ($rol_actual === 'admin') {
        header("Location: admin.php");
        exit();
    }
}

$error_login = "";

// Inicializar control de intentos fallidos (Rate Limiting)
if (!isset($_SESSION['intentos_login'])) {
    $_SESSION['intentos_login'] = 0;
    $_SESSION['bloqueo_hasta'] = 0;
}

// 2. PROCESAR EL INICIO DE SESIÓN
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['btn_login'])) {

    if (time() < $_SESSION['bloqueo_hasta']) {
        $restante = $_SESSION['bloqueo_hasta'] - time();
        $error_login = "<div class='alerta error'><i class='fas fa-clock'></i> Demasiados intentos fallidos. Aguardá {$restante} segundos.</div>";
    } else {
        $usuario_post = trim($_POST['usuario'] ?? '');
        $password_post = $_POST['password'] ?? '';

        // A. VERIFICAR PRIMERO CONTRA CONFIG.PHP (SuperAdmin)
        if (
            defined('YSATY_ADMIN_USER') && 
            defined('YSATY_ADMIN_PASSWORD_HASH') &&
            $usuario_post === YSATY_ADMIN_USER && 
            password_verify($password_post, YSATY_ADMIN_PASSWORD_HASH)
        ) {
            session_regenerate_id(true);
            $_SESSION['intentos_login'] = 0;
            $_SESSION['usuario_id'] = 0;
            $_SESSION['username']   = YSATY_ADMIN_USER;
            $_SESSION['rol']        = 'admin';

            header("Location: admin.php");
            exit();
        }

        // B. SI NO ES EL SUPERADMIN, BUSCAR EN LA BASE DE DATOS MYSQL CON CONSULTA PREPARADA
        $conexion = ysaty_db_connect();
        $login_exitoso = false;

        if ($conexion) {
            $stmt = $conexion->prepare("SELECT id, username, password, rol FROM usuarios WHERE username = ? LIMIT 1");
            if ($stmt) {
                $stmt->bind_param("s", $usuario_post);
                $stmt->execute();
                $resultado = $stmt->get_result();

                if ($resultado && $resultado->num_rows === 1) {
                    $usuario = $resultado->fetch_assoc();
                    $es_valida = password_verify($password_post, $usuario['password']) || ($password_post === $usuario['password']);

                    if ($es_valida) {
                        $login_exitoso = true;

                        // Si estaba en texto plano, actualizar automáticamente a hash seguro
                        if ($password_post === $usuario['password']) {
                            $nuevo_hash = password_hash($password_post, PASSWORD_DEFAULT);
                            $id_usr = (int)$usuario['id'];
                            $stmt_up = $conexion->prepare("UPDATE usuarios SET password = ? WHERE id = ?");
                            if ($stmt_up) {
                                $stmt_up->bind_param("si", $nuevo_hash, $id_usr);
                                $stmt_up->execute();
                                $stmt_up->close();
                            }
                        }

                        $rol_bd = strtolower(trim($usuario['rol'] ?? ''));

                        session_regenerate_id(true);
                        $_SESSION['intentos_login'] = 0;
                        $_SESSION['usuario_id'] = (int)$usuario['id'];
                        $_SESSION['username']   = $usuario['username'];
                        $_SESSION['rol']        = $rol_bd;

                        $stmt->close();

                        if ($rol_bd === 'horarios') {
                            header("Location: horarios.php");
                        } elseif ($rol_bd === 'noticias') {
                            header("Location: noticias.php");
                        } elseif ($rol_bd === 'gestion') {
                            header("Location: gestion.php");
                        } else {
                            header("Location: admin.php");
                        }
                        exit();
                    }
                }
                $stmt->close();
            }
        }

        if (!$login_exitoso) {
            $_SESSION['intentos_login']++;
            if ($_SESSION['intentos_login'] >= 5) {
                $_SESSION['bloqueo_hasta'] = time() + 60;
                $_SESSION['intentos_login'] = 0;
                $error_login = "<div class='alerta error'><i class='fas fa-lock'></i> Demasiados intentos fallidos. Bloqueado por 60 segundos.</div>";
            } else {
                $error_login = "<div class='alerta error'><i class='fas fa-exclamation-circle'></i> Usuario o contraseña incorrectos.</div>";
            }
        }
    }
}

$consejos = [
    "La educación es el arma más poderosa para cambiar el mundo.",
    "Recordatorio: Revisá siempre la ortografía de las noticias antes de subirlas al portal.",
    "Un buen maestro inspira esperanza, enciende la imaginación e inculca amor por el aprendizaje.",
    "Tip técnico: Mantené los horarios actualizados para evitar confusiones en los alumnos.",
    "El arte de enseñar es el arte de asistir el descubrimiento.",
    "¡Que tengas una excelente jornada! Recordá cerrar tu sesión al terminar."
];
$consejo_hoy = $consejos[array_rand($consejos)];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>Acceso Restringido - Ysaty</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="../css/pages/admin/adminfront.css?v=<?= @filemtime(__DIR__ . '/../css/pages/admin/adminfront.css') ?: time() ?>">
</head>
<body>
    <div class="split-container">
        <div class="split-izq">
            <div>
                <h1><span class="texto-fino">Sistema</span><br><span class="texto-grueso">Administrativo</span></h1>
                <div class="subtitulo-colegio">Colegio Nacional EMD Ysaty</div>
            </div>
            <div class="consejo-caja">
                <i class="fas fa-lightbulb consejo-icono"></i>
                <div class="consejo-texto"><strong>Consejo del Día</strong> <?php echo htmlspecialchars($consejo_hoy, ENT_QUOTES, 'UTF-8'); ?></div>
            </div>
        </div>
        <div class="split-der">
            <div class="login-caja">
                <img src="../assets/img/logoysaty.png" alt="Logo Ysaty">
                <h2>Panel del Sistema</h2>
                <?php echo $error_login; ?>
                <form action="login.php" method="POST">
                    <div class="grupo-input">
                        <input type="text" name="usuario" placeholder="Usuario" required autocomplete="off">
                        <i class="fas fa-user"></i>
                    </div>
                    <div class="grupo-input">
                        <input type="password" name="password" placeholder="Contraseña" required>
                        <i class="fas fa-lock"></i>
                    </div>
                    <button type="submit" name="btn_login">Ingresar al Sistema <i class="fas fa-arrow-right" style="margin-left: 5px;"></i></button>
                </form>
                <a href="../index" class="link-volver"><i class="fas fa-arrow-left"></i> Volver a la web</a>
            </div>
        </div>
    </div>
</body>
</html>