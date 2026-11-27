<?php
require_once __DIR__ . '/auth_admin.php';
$rol_actual = admin_requerir_rol(['horarios', 'admin']);

// -- LÓGICA PARA PUBLICAR HORARIOS --
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['btn_publicar_horario'])) {
    if (!admin_csrf_valido($_POST['csrf_token'] ?? '')) {
        $mensaje = "<div class='alerta error'><i class='fas fa-shield-halved'></i> Solicitud no válida. Recargá la página.</div>";
    } else {
        $nivel = trim($_POST['nivel'] ?? '');
        $curso = trim($_POST['curso'] ?? '');
        $seccion = trim($_POST['seccion'] ?? '');
        $turno = trim($_POST['turno'] ?? '');
        $tipo_bachillerato = trim($_POST['tipo_bachillerato'] ?? '');

        if (isset($_FILES['archivo_horario']) && $_FILES['archivo_horario']['error'] === UPLOAD_ERR_OK) {
            $nombre_original = $_FILES['archivo_horario']['name'];
            $ruta_temp = $_FILES['archivo_horario']['tmp_name'];
            $tamano = (int)$_FILES['archivo_horario']['size'];
            $ext = strtolower(pathinfo($nombre_original, PATHINFO_EXTENSION));

            $extensiones_permitidas = ['pdf', 'jpg', 'jpeg', 'png', 'webp'];
            if (!in_array($ext, $extensiones_permitidas, true) || $tamano > 15 * 1024 * 1024) {
                $mensaje = "<div class='alerta error'><i class='fas fa-exclamation-triangle'></i> Formato no permitido o archivo mayor a 15MB. Subí un PDF o imagen.</div>";
            } else {
                $nuevo_nombre = "horario_" . time() . "_" . bin2hex(random_bytes(4)) . "." . $ext;
                $directorio_destino = dirname(__DIR__) . '/uploads/horarios/';
                
                if (!is_dir($directorio_destino)) {
                    mkdir($directorio_destino, 0755, true);
                }

                $ruta_absoluta_destino = $directorio_destino . $nuevo_nombre;
                $ruta_bd = 'uploads/horarios/' . $nuevo_nombre;

                if (move_uploaded_file($ruta_temp, $ruta_absoluta_destino)) {
                    $stmt = $conexion->prepare("INSERT INTO horarios (nivel, curso, seccion, turno, tipo_bachillerato, ruta_archivo) VALUES (?, ?, ?, ?, ?, ?)");
                    if ($stmt) {
                        $stmt->bind_param("ssssss", $nivel, $curso, $seccion, $turno, $tipo_bachillerato, $ruta_bd);
                        if ($stmt->execute()) {
                            $mensaje = "<div class='alerta exito'><i class='fas fa-check-circle'></i> Horario cargado exitosamente.</div>";
                        } else {
                            error_log("Error BD en admin/horarios.php: " . $conexion->error);
                            $mensaje = "<div class='alerta error'><i class='fas fa-exclamation-triangle'></i> Error al registrar el horario en la base de datos.</div>";
                        }
                        $stmt->close();
                    }
                } else {
                    $mensaje = "<div class='alerta error'><i class='fas fa-exclamation-triangle'></i> Error al guardar el archivo en el servidor.</div>";
                }
            }
        } else {
            $mensaje = "<div class='alerta error'><i class='fas fa-exclamation-triangle'></i> Por favor seleccioná un archivo válido.</div>";
        }
    }
}

// -- LÓGICA PARA BORRAR HORARIOS Y SU ARCHIVO FÍSICO --
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['borrar_horario_id'])) {
    if (!admin_csrf_valido($_POST['csrf_token'] ?? '')) {
        $mensaje = "<div class='alerta error'><i class='fas fa-shield-halved'></i> Solicitud no válida.</div>";
    } else {
        $id_borrar_h = (int)$_POST['borrar_horario_id'];
        $query_ruta = mysqli_query($conexion, "SELECT ruta_archivo FROM horarios WHERE id = $id_borrar_h");
        
        if ($query_ruta && $fila_ruta = mysqli_fetch_assoc($query_ruta)) { 
            $archivo = $fila_ruta['ruta_archivo'];
            if (!empty($archivo)) {
                if (file_exists($archivo)) { 
                    @unlink($archivo); 
                } elseif (file_exists('../' . $archivo)) {
                    @unlink('../' . $archivo);
                }
            }
        }

        if (mysqli_query($conexion, "DELETE FROM horarios WHERE id = $id_borrar_h")) { 
            $mensaje = "<div class='alerta exito'><i class='fas fa-trash-alt'></i> Horario eliminado del sistema y de la carpeta.</div>"; 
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
    <title>Gestionar Horarios - Ysaty</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="../css/pages/admin/admin.css?v=<?= @filemtime(__DIR__ . '/../css/pages/admin/admin.css') ?: time() ?>">
</head>
<body>

    <div class="barra-admin">
        <span><i class="fas fa-user-circle"></i> Sesión iniciada como: <?php echo htmlspecialchars($_SESSION['username'] ?? 'Usuario'); ?> (<?php echo htmlspecialchars($rol_actual); ?>)</span>
        <div>
            <?php if ($rol_actual === 'admin'): ?>
                <a href="admin.php" class="btn-volver" style="margin-right: 15px; color: #fff; text-decoration: none;"><i class="fas fa-arrow-left"></i> Volver al Menú Principal</a>
            <?php endif; ?>
            <a href="horarios.php?salir=true" class="btn-salir"><i class="fas fa-sign-out-alt"></i> Cerrar Sesión</a>
        </div>
    </div>

    <div class="contenedor">
        <?php echo $mensaje; ?>

        <h1><span class="texto-fino">Gestionar</span><br><span class="texto-grueso">HORARIOS ESCOLARES</span></h1>
        <p class="subtitulo">Cargá o eliminá los horarios por nivel, curso, sección y turno.</p>

        <!-- FORMULARIO DE CARGA -->
        <form action="horarios.php" method="POST" enctype="multipart/form-data" class="animar-cascada retraso-1" style="background: white; padding: 30px; border-radius: 12px; box-shadow: 0 5px 20px rgba(0,0,0,0.05); margin-bottom: 40px;">
            <input type="hidden" name="csrf_token" value="<?php echo $admin_csrf_html; ?>">
            <h3 style="margin-top: 0; color: var(--bordo); margin-bottom: 20px;"><i class="fas fa-plus-circle"></i> Cargar Nuevo Horario</h3>
            
            <div class="grid-2-col">
                <div class="grupo-form">
                    <label>Nivel:</label>
                    <select name="nivel" required>
                        <option value="Escolar Básica">Escolar Básica</option>
                        <option value="Nivel Medio">Nivel Medio</option>
                    </select>
                </div>
                <div class="grupo-form">
                    <label>Turno:</label>
                    <select name="turno" required>
                        <option value="Mañana">Mañana</option>
                        <option value="Tarde">Tarde</option>
                        <option value="Noche">Noche</option>
                    </select>
                </div>
            </div>

            <div class="grid-2-col">
                <div class="grupo-form">
                    <label>Curso / Grado:</label>
                    <select name="curso" required>
                        <option value="7mo Grado">7mo Grado</option>
                        <option value="8vo Grado">8vo Grado</option>
                        <option value="9no Grado">9no Grado</option>
                        <option value="1er Curso">1er Curso</option>
                        <option value="2do Curso">2do Curso</option>
                        <option value="3er Curso">3er Curso</option>
                    </select>
                </div>
                <div class="grupo-form">
                    <label>Sección (Solo para Básica):</label>
                    <select name="seccion" required>
                        <option value="1ra">1ra</option>
                        <option value="2da">2da</option>
                        <option value="3ra">3ra</option>
                        <option value="4ta">4ta</option>
                        <option value="5ta">5ta</option>
                        <option value="6ta">6ta</option>
                    </select>
                </div>
            </div>

            <div class="grupo-form">
                <label>Bachillerato (Solo para Nivel Medio):</label>
                <select name="tipo_bachillerato">
                    <option value="No aplica (Escolar Básica)">No aplica (Escolar Básica)</option>
                    <option value="Diseño Gráfico (DGP)">Diseño Gráfico (DGP)</option>
                    <option value="Informática (BTI)">Informática (BTI)</option>
                    <option value="Mercadotecnia (BTM)">Mercadotecnia (BTM)</option>
                    <option value="Administración de Negocios (BATAN)">Administración de Negocios (BATAN)</option>
                    <option value="Ciencias Sociales">Ciencias Sociales</option>
                    <option value="Asistencia Deportiva">Asistencia Deportiva</option>
                    <option value="Letras y Artes">Letras y Artes</option>
                    <option value="Ciencias Básicas">Ciencias Básicas</option>
                </select>
            </div>

            <div class="grupo-form">
                <label>Subir Horario (PDF o Imagen):</label>
                <input type="file" name="archivo_horario" accept="image/*, application/pdf" required>
            </div>

            <button type="submit" name="btn_publicar_horario" class="btn-publicar"><i class="fas fa-save"></i> Guardar Horario en la Web</button>
        </form>

        <!-- TABLA DE HORARIOS CARGADOS -->
        <h3 style="color: var(--bordo);" class="animar-cascada retraso-2"><i class="fas fa-list-ul"></i> Horarios Cargados en el Sistema</h3>
        <div class="tabla-contenedor animar-cascada retraso-3">
            <table>
                <thead>
                    <tr>
                        <th>Ver</th>
                        <th>Nivel / Turno</th>
                        <th>Curso / Sección</th>
                        <th>Bachillerato</th>
                        <th>Acción</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $query_h = mysqli_query($conexion, "SELECT * FROM horarios ORDER BY nivel, curso, seccion");
                    if ($query_h && mysqli_num_rows($query_h) > 0) {
                        while ($h = mysqli_fetch_assoc($query_h)) {
                            $ext = strtolower(pathinfo($h['ruta_archivo'], PATHINFO_EXTENSION));
                            $icono = ($ext === 'pdf') ? 'fa-file-pdf' : 'fa-file-image';
                            
                            $ruta_ver = (file_exists("../" . $h['ruta_archivo'])) ? "../" . $h['ruta_archivo'] : $h['ruta_archivo'];

                            if ($h['nivel'] == 'Escolar Básica') {
                                $display_curso = htmlspecialchars(str_replace(' Grado', '', $h['curso'])) . ' Sec. ' . htmlspecialchars($h['seccion']);
                            } else {
                                $display_curso = htmlspecialchars($h['curso']);
                            }

                            echo "<tr>";
                            echo "<td><a href='" . htmlspecialchars($ruta_ver) . "' target='_blank' rel='noopener' style='color:var(--bordo); font-size:1.4rem;'><i class='fas " . $icono . "'></i></a></td>";
                            echo "<td><strong>" . htmlspecialchars($h['nivel']) . "</strong><br><small style='color:#666;'>" . htmlspecialchars($h['turno']) . "</small></td>";
                            echo "<td>" . $display_curso . "</td>";
                            echo "<td>" . htmlspecialchars($h['tipo_bachillerato']) . "</td>";
                            echo "<td><form method='POST' action='horarios.php' class='form-borrar' onsubmit=\"return confirm('¿Borrar este horario?');\"><input type='hidden' name='csrf_token' value='" . $admin_csrf_html . "'><input type='hidden' name='borrar_horario_id' value='" . (int)$h['id'] . "'><button type='submit' class='btn-borrar-item'><i class='fas fa-trash'></i> Borrar</button></form></td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='5' style='text-align: center; padding: 30px;'>No hay horarios registrados.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>

    </div>
</body>
</html>