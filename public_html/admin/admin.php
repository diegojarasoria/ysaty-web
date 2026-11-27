<?php
require_once __DIR__ . '/auth_admin.php';
$rol_actual = admin_requerir_rol(['admin']);
$roles_permitidos = ['admin', 'gestion', 'horarios', 'noticias'];

// -- PROCESAR: CREAR NUEVO USUARIO --
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['btn_crear_usuario'])) {
    if (!admin_csrf_valido($_POST['csrf_token'] ?? '')) {
        $mensaje = "<div class='alerta error'><i class='fas fa-shield-halved'></i> Solicitud no válida.</div>";
    } else {
        $usuario = trim($_POST['nuevo_usuario'] ?? '');
        $password = trim($_POST['nueva_password'] ?? '');
        $rol = trim($_POST['nuevo_rol'] ?? 'gestion');

        if (!in_array($rol, $roles_permitidos, true)) {
            $rol = 'gestion';
        }

        if (empty($usuario) || empty($password)) {
            $mensaje = "<div class='alerta error'><i class='fas fa-exclamation-triangle'></i> Debes completar todos los campos.</div>";
        } else {
            $stmt_check = $conexion->prepare("SELECT id FROM usuarios WHERE username = ?");
            $stmt_check->bind_param("s", $usuario);
            $stmt_check->execute();
            $res_check = $stmt_check->get_result();

            if ($res_check->num_rows > 0 || (defined('YSATY_ADMIN_USER') && $usuario === YSATY_ADMIN_USER)) {
                $mensaje = "<div class='alerta error'><i class='fas fa-user-xmark'></i> El nombre de usuario <strong>" . htmlspecialchars($usuario) . "</strong> ya existe.</div>";
            } else {
                $pass_hash = password_hash($password, PASSWORD_DEFAULT);
                $stmt_add = $conexion->prepare("INSERT INTO usuarios (username, password, rol) VALUES (?, ?, ?)");
                $stmt_add->bind_param("sss", $usuario, $pass_hash, $rol);

                if ($stmt_add->execute()) {
                    $mensaje = "<div class='alerta exito'><i class='fas fa-user-check'></i> Usuario <strong>" . htmlspecialchars($usuario) . "</strong> creado correctamente.</div>";
                } else {
                    $mensaje = "<div class='alerta error'><i class='fas fa-times-circle'></i> Error al crear el usuario en la base de datos.</div>";
                }
            }
        }
    }
}

// -- PROCESAR: CAMBIAR CONTRASEÑA --
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['btn_cambiar_pass'])) {
    if (!admin_csrf_valido($_POST['csrf_token'] ?? '')) {
        $mensaje = "<div class='alerta error'><i class='fas fa-shield-halved'></i> Solicitud no válida.</div>";
    } else {
        $id_user = (int)($_POST['user_id'] ?? 0);
        $nueva_pass = trim($_POST['pass_reset'] ?? '');

        if ($id_user > 0 && !empty($nueva_pass)) {
            $pass_hash = password_hash($nueva_pass, PASSWORD_DEFAULT);
            $stmt_pass = $conexion->prepare("UPDATE usuarios SET password = ? WHERE id = ?");
            $stmt_pass->bind_param("si", $pass_hash, $id_user);

            if ($stmt_pass->execute()) {
                $mensaje = "<div class='alerta exito'><i class='fas fa-key'></i> Contraseña actualizada con éxito.</div>";
            } else {
                $mensaje = "<div class='alerta error'><i class='fas fa-times-circle'></i> Error al cambiar la contraseña.</div>";
            }
        }
    }
}

// -- PROCESAR: CAMBIAR ROL DE UN USUARIO --
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['btn_cambiar_rol'])) {
    if (!admin_csrf_valido($_POST['csrf_token'] ?? '')) {
        $mensaje = "<div class='alerta error'><i class='fas fa-shield-halved'></i> Solicitud no válida.</div>";
    } else {
        $id_user = (int)($_POST['user_id'] ?? 0);
        $nuevo_rol = trim($_POST['rol_update'] ?? '');

        if ($id_user > 0 && in_array($nuevo_rol, $roles_permitidos, true)) {
            $stmt_rol = $conexion->prepare("UPDATE usuarios SET rol = ? WHERE id = ?");
            $stmt_rol->bind_param("si", $nuevo_rol, $id_user);

            if ($stmt_rol->execute()) {
                $mensaje = "<div class='alerta exito'><i class='fas fa-user-gear'></i> Rol actualizado a <strong>" . htmlspecialchars($nuevo_rol) . "</strong>.</div>";
            } else {
                $mensaje = "<div class='alerta error'><i class='fas fa-times-circle'></i> Error al cambiar el rol.</div>";
            }
        }
    }
}

// -- PROCESAR: BORRAR USUARIO --
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['btn_borrar_usuario'])) {
    if (!admin_csrf_valido($_POST['csrf_token'] ?? '')) {
        $mensaje = "<div class='alerta error'><i class='fas fa-shield-halved'></i> Solicitud no válida.</div>";
    } else {
        $id_user = (int)($_POST['user_id_borrar'] ?? 0);

        $stmt_get = $conexion->prepare("SELECT username FROM usuarios WHERE id = ?");
        $stmt_get->bind_param("i", $id_user);
        $stmt_get->execute();
        $u_res = $stmt_get->get_result()->fetch_assoc();

        if ($u_res && $u_res['username'] === $_SESSION['username']) {
            $mensaje = "<div class='alerta error'><i class='fas fa-hand'></i> No podés borrar tu propia cuenta.</div>";
        } elseif ($id_user > 0) {
            $stmt_del = $conexion->prepare("DELETE FROM usuarios WHERE id = ?");
            $stmt_del->bind_param("i", $id_user);

            if ($stmt_del->execute()) {
                $mensaje = "<div class='alerta exito'><i class='fas fa-user-minus'></i> Usuario eliminado del sistema.</div>";
            } else {
                $mensaje = "<div class='alerta error'><i class='fas fa-times-circle'></i> Error al eliminar el usuario.</div>";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>Administración de Usuarios - Ysaty</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="../css/pages/admin/admin.css?v=<?php echo @filemtime(__DIR__ . '/../css/pages/admin/admin.css') ?: time(); ?>">
</head>
<body>

    <div class="barra-admin">
        <span><i class="fas fa-user-shield"></i> Sesión iniciada como SuperAdmin: <strong><?php echo htmlspecialchars($_SESSION['username'] ?? 'Admin'); ?></strong></span>
        <div>
            <a href="gestion.php" class="btn-volver" style="margin-right: 15px; color: #fff; text-decoration: none;"><i class="fas fa-sliders"></i> Ir a Gestión General</a>
            <a href="admin.php?salir=true" class="btn-salir"><i class="fas fa-sign-out-alt"></i> Cerrar Sesión</a>
        </div>
    </div>

    <div class="contenedor">
        <?php echo $mensaje; ?>

        <h1><span class="texto-fino">Panel de Control</span><br><span class="texto-grueso">GESTIÓN DE USUARIOS</span></h1>
        <p class="subtitulo">Administrá los accesos, roles y contraseñas para los directivos, profesores y encargados.</p>

        <!-- FORMULARIO CREAR USUARIO -->
        <form action="admin.php" method="POST" class="animar-cascada retraso-1" style="background: white; padding: 30px; border-radius: 12px; box-shadow: 0 5px 20px rgba(0,0,0,0.05); margin-bottom: 40px;">
            <input type="hidden" name="csrf_token" value="<?php echo $admin_csrf_html; ?>">
            <h3 style="margin-top: 0; color: var(--bordo); margin-bottom: 20px;"><i class="fas fa-user-plus"></i> Crear Nuevo Usuario</h3>
            
            <div class="grid-2-col">
                <div class="grupo-form">
                    <label>Nombre de usuario / Identificador:</label>
                    <input type="text" name="nuevo_usuario" placeholder="Ej: Profe_Gonzalez" required autocomplete="off">
                </div>
                <div class="grupo-form">
                    <label>Contraseña inicial:</label>
                    <input type="password" name="nueva_password" placeholder="••••••••••••" required>
                </div>
            </div>

            <div class="grupo-form" style="max-width: 400px;">
                <label>Rol asignado:</label>
                <select name="nuevo_rol" required>
                    <option value="gestion">Gestión General (Directivos / Editores de la Web)</option>
                    <option value="horarios">Gestión de Horarios</option>
                    <option value="noticias">Gestión de Noticias</option>
                    <option value="admin">Administrador / Control Total</option>
                </select>
            </div>

            <button type="submit" name="btn_crear_usuario" class="btn-publicar" style="max-width: 250px;"><i class="fas fa-plus-circle"></i> Crear Usuario</button>
        </form>

        <!-- LISTA DE USUARIOS -->
        <h3 style="color: var(--bordo);" class="animar-cascada retraso-2"><i class="fas fa-users"></i> Usuarios Registrados en el Sistema</h3>
        
        <div class="tabla-contenedor animar-cascada retraso-3" style="background: white; padding: 20px; border-radius: 12px; box-shadow: 0 5px 20px rgba(0,0,0,0.05);">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Usuario</th>
                        <th>Rol Actual</th>
                        <th>Cambiar Contraseña</th>
                        <th>Cambiar Rol</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if (defined('YSATY_ADMIN_USER')) {
                        echo "<tr style='background-color: #fcf8e3;'>";
                        echo "<td><strong>0</strong></td>";
                        echo "<td><strong>" . htmlspecialchars(YSATY_ADMIN_USER, ENT_QUOTES, 'UTF-8') . "</strong> <small style='color:#666;'>(Config.php)</small></td>";
                        echo "<td><span class='badge-rol badge-admin'>SUPERADMIN</span></td>";
                        echo "<td colspan='3' style='color: #7f8c8d; font-size: 0.85rem;'><em>Cuenta principal definida en archivo privado.</em></td>";
                        echo "</tr>";
                    }

                    $query_users = mysqli_query($conexion, "SELECT id, username, rol FROM usuarios ORDER BY id ASC");
                    if ($query_users && mysqli_num_rows($query_users) > 0) {
                        while ($u = mysqli_fetch_assoc($query_users)) {
                            $is_current = ($u['username'] === $_SESSION['username']);
                            $rol_limpio = strtolower(trim($u['rol'] ?? ''));
                            $badge_class = 'badge-' . (in_array($rol_limpio, $roles_permitidos, true) ? $rol_limpio : 'gestion');
                            
                            echo "<tr>";
                            echo "<td>" . (int)$u['id'] . "</td>";
                            echo "<td><strong>" . htmlspecialchars($u['username'], ENT_QUOTES, 'UTF-8') . "</strong>" . ($is_current ? " <small style='color:var(--bordo);'>(Tú)</small>" : "") . "</td>";
                            echo "<td><span class='badge-rol {$badge_class}'>" . htmlspecialchars($u['rol'], ENT_QUOTES, 'UTF-8') . "</span></td>";
                            
                            echo "<td>
                                <form method='POST' action='admin.php' class='form-inline'>
                                    <input type='hidden' name='csrf_token' value='{$admin_csrf_html}'>
                                    <input type='hidden' name='user_id' value='{$u['id']}'>
                                    <input type='password' name='pass_reset' placeholder='Nueva clave' class='input-inline' required>
                                    <button type='submit' name='btn_cambiar_pass' class='btn-inline btn-update'><i class='fas fa-key'></i> Guardar</button>
                                </form>
                            </td>";

                            echo "<td>
                                <form method='POST' action='admin.php' class='form-inline'>
                                    <input type='hidden' name='csrf_token' value='{$admin_csrf_html}'>
                                    <input type='hidden' name='user_id' value='{$u['id']}'>
                                    <select name='rol_update' class='input-inline'>
                                        <option value='gestion' " . ($rol_limpio === 'gestion' ? 'selected' : '') . ">gestion</option>
                                        <option value='horarios' " . ($rol_limpio === 'horarios' ? 'selected' : '') . ">horarios</option>
                                        <option value='noticias' " . ($rol_limpio === 'noticias' ? 'selected' : '') . ">noticias</option>
                                        <option value='admin' " . ($rol_limpio === 'admin' ? 'selected' : '') . ">admin</option>
                                    </select>
                                    <button type='submit' name='btn_cambiar_rol' class='btn-inline btn-update'><i class='fas fa-sync'></i></button>
                                </form>
                            </td>";

                            echo "<td>";
                            if (!$is_current) {
                                echo "<form method='POST' action='admin.php' onsubmit=\"return confirm('¿Seguro que querés eliminar al usuario {$u['username']}?');\">
                                    <input type='hidden' name='csrf_token' value='{$admin_csrf_html}'>
                                    <input type='hidden' name='user_id_borrar' value='{$u['id']}'>
                                    <button type='submit' name='btn_borrar_usuario' class='btn-borrar-item'><i class='fas fa-trash-alt'></i> Borrar</button>
                                </form>";
                            } else {
                                echo "<span style='color:#aaa; font-size:0.8rem;'>En uso</span>";
                            }
                            echo "</td>";

                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='6' style='text-align: center; padding: 20px;'>No hay otros usuarios registrados en la base de datos.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>