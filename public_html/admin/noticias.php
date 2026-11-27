<?php
require_once __DIR__ . '/auth_admin.php';
$rol_actual = admin_requerir_rol(['noticias', 'admin']);

// -- LÓGICA PARA PUBLICAR NOTICIAS --
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['btn_publicar'])) {
    if (!admin_csrf_valido($_POST['csrf_token'] ?? '')) {
        $mensaje = "<div class='alerta error'><i class='fas fa-shield-halved'></i> La solicitud no pudo validarse. Volvé a intentarlo.</div>";
    } else {
        $titulo = trim($_POST['titulo'] ?? '');
        $descripcion = trim($_POST['descripcion'] ?? '');
        $categoria = trim($_POST['categoria'] ?? '');
        $fecha = date("Y-m-d");

        $stmt_not = $conexion->prepare("INSERT INTO noticias (titulo, descripcion, categoria, fecha_publicacion, imagen) VALUES (?, ?, ?, ?, '')");
        if ($stmt_not) {
            $stmt_not->bind_param("ssss", $titulo, $descripcion, $categoria, $fecha);
            if ($stmt_not->execute()) {
                $noticia_id = (int)$conexion->insert_id;
                $stmt_not->close();
                
                // Crear subcarpeta para noticias con permisos seguros 0755
                $carpeta_relativa = 'uploads/noticias/';
                $directorio_absoluto = dirname(__DIR__) . '/' . $carpeta_relativa;
                if (!is_dir($directorio_absoluto)) {
                    mkdir($directorio_absoluto, 0755, true);
                }

                $ext_permitidas = ['jpg', 'jpeg', 'png', 'webp'];
                $primera_imagen_guardada = false;

                if (isset($_FILES['imagenes']) && is_array($_FILES['imagenes']['name'])) {
                    $total_fotos = count($_FILES['imagenes']['name']);
                    for ($i = 0; $i < $total_fotos; $i++) {
                        if ($_FILES['imagenes']['error'][$i] === UPLOAD_ERR_OK) {
                            $nombre_img = $_FILES['imagenes']['name'][$i];
                            $ruta_temp = $_FILES['imagenes']['tmp_name'][$i];
                            $tamano = (int)$_FILES['imagenes']['size'][$i];
                            $ext = strtolower(pathinfo($nombre_img, PATHINFO_EXTENSION));
                            
                            // Validar extensión y tamaño máximo (10MB por foto)
                            if (in_array($ext, $ext_permitidas, true) && $tamano <= 10 * 1024 * 1024) {
                                $nuevo_nombre = uniqid('not_', true) . "_$i." . $ext;
                                $ruta_bd = $carpeta_relativa . $nuevo_nombre;
                                $destino_fisico = $directorio_absoluto . $nuevo_nombre;
                                
                                if (move_uploaded_file($ruta_temp, $destino_fisico)) {
                                    $stmt_img = $conexion->prepare("INSERT INTO noticias_imagenes (noticia_id, ruta) VALUES (?, ?)");
                                    if ($stmt_img) {
                                        $stmt_img->bind_param("is", $noticia_id, $ruta_bd);
                                        $stmt_img->execute();
                                        $stmt_img->close();
                                    }
                                    if (!$primera_imagen_guardada) { 
                                        $stmt_main = $conexion->prepare("UPDATE noticias SET imagen = ? WHERE id = ?");
                                        if ($stmt_main) {
                                            $stmt_main->bind_param("si", $ruta_bd, $noticia_id);
                                            $stmt_main->execute();
                                            $stmt_main->close();
                                        }
                                        $primera_imagen_guardada = true;
                                    }
                                }
                            }
                        }
                    }
                }
                $mensaje = "<div class='alerta exito'><i class='fas fa-check-circle'></i> ¡Noticia publicada con éxito!</div>";
            } else {
                error_log("Error al guardar noticia: " . $conexion->error);
                $stmt_not->close();
                $mensaje = "<div class='alerta error'><i class='fas fa-exclamation-triangle'></i> Error al guardar la noticia en la base de datos.</div>";
            }
        }
    }
}

// -- LÓGICA PARA BORRAR NOTICIAS Y SUS IMÁGENES FÍSICAS --
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['borrar_id'])) {
    if (!admin_csrf_valido($_POST['csrf_token'] ?? '')) {
        $mensaje = "<div class='alerta error'><i class='fas fa-shield-halved'></i> La solicitud no pudo validarse. Volvé a intentarlo.</div>";
    } else {
        $id_borrar = (int)$_POST['borrar_id'];
        
        // 1. Eliminar archivos físicos del carrete de fotos secundarias
        $q_imgs = mysqli_query($conexion, "SELECT ruta FROM noticias_imagenes WHERE noticia_id = $id_borrar");
        if ($q_imgs) {
            while ($img = mysqli_fetch_assoc($q_imgs)) {
                $r_sec = $img['ruta'];
                if (!empty($r_sec)) {
                    if (file_exists($r_sec)) { @unlink($r_sec); }
                    elseif (file_exists('../' . $r_sec)) { @unlink('../' . $r_sec); }
                }
            }
        }
        
        // 2. Eliminar archivo físico de la imagen principal
        $q_main = mysqli_query($conexion, "SELECT imagen FROM noticias WHERE id = $id_borrar");
        if ($q_main && $f_main = mysqli_fetch_assoc($q_main)) {
            $r_main = $f_main['imagen'];
            if (!empty($r_main)) {
                if (file_exists($r_main)) { @unlink($r_main); }
                elseif (file_exists('../' . $r_main)) { @unlink('../' . $r_main); }
            }
        }

        // 3. Borrar registros de la base de datos
        mysqli_query($conexion, "DELETE FROM noticias_imagenes WHERE noticia_id = $id_borrar");
        if (mysqli_query($conexion, "DELETE FROM noticias WHERE id = $id_borrar")) { 
            $mensaje = "<div class='alerta exito'><i class='fas fa-trash-alt'></i> Noticia y sus fotos eliminadas correctamente.</div>"; 
        } else {
            error_log("Error al eliminar noticia: " . mysqli_error($conexion));
            $mensaje = "<div class='alerta error'><i class='fas fa-exclamation-triangle'></i> Error al eliminar la noticia.</div>";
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
    <title>Gestionar Noticias - Ysaty</title>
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
            <a href="noticias.php?salir=true" class="btn-salir"><i class="fas fa-sign-out-alt"></i> Cerrar Sesión</a>
        </div>
    </div>

    <div class="contenedor">
        <?php echo $mensaje; ?>

        <h1><span class="texto-fino">Gestionar</span><br><span class="texto-grueso">NOTICIAS Y NOVEDADES</span></h1>
        <p class="subtitulo">Publicá nuevas noticias para la comunidad educativa o administrá las existentes.</p>

        <!-- FORMULARIO DE PUBLICACIÓN -->
        <form action="noticias.php" method="POST" enctype="multipart/form-data" class="animar-cascada retraso-1" style="background: white; padding: 30px; border-radius: 12px; box-shadow: 0 5px 20px rgba(0,0,0,0.05); margin-bottom: 40px;">
            <input type="hidden" name="csrf_token" value="<?php echo $admin_csrf_html; ?>">
            <h3 style="margin-top: 0; color: var(--bordo); margin-bottom: 20px;"><i class="fas fa-bullhorn"></i> Publicar Nueva Noticia</h3>

            <div class="grid-2-col">
                <div class="grupo-form">
                    <label>Título de la Noticia:</label>
                    <input type="text" name="titulo" required placeholder="Ej: Inauguración del nuevo laboratorio de informática">
                </div>
                <div class="grupo-form">
                    <label>Categoría:</label>
                    <select name="categoria" required>
                        <option value="Eventos">Eventos</option>
                        <option value="Académico">Académico</option>
                        <option value="Novedades">Novedades</option>
                        <option value="Taller">Taller</option>
                    </select>
                </div>
            </div>

            <div class="grupo-form">
                <label>Seleccionar fotos (JPG, PNG o WEBP - Podés seleccionar varias a la vez):</label>
                <input type="file" name="imagenes[]" accept="image/jpeg,image/png,image/webp" multiple required>
            </div>

            <div class="grupo-form">
                <label>Descripción detallada:</label>
                <textarea name="descripcion" rows="5" required placeholder="Escribí aquí el contenido completo de la noticia..."></textarea>
            </div>

            <button type="submit" name="btn_publicar" class="btn-publicar"><i class="fas fa-upload"></i> Subir Noticia al Portal</button>
        </form>

        <!-- TABLA DE NOTICIAS PUBLICADAS -->
        <h3 style="color: var(--bordo);" class="animar-cascada retraso-2"><i class="fas fa-newspaper"></i> Noticias Publicadas en el Portal</h3>
        <div class="tabla-contenedor animar-cascada retraso-3">
            <table>
                <thead>
                    <tr>
                        <th>Imagen</th>
                        <th>Título</th>
                        <th>Categoría</th>
                        <th>Fecha</th>
                        <th>Acción</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $query_lista = mysqli_query($conexion, "SELECT * FROM noticias ORDER BY id DESC");
                    if ($query_lista && mysqli_num_rows($query_lista) > 0) {
                        while ($fila = mysqli_fetch_assoc($query_lista)) {
                            $fecha = date("d/m/Y", strtotime($fila['fecha_publicacion']));
                            
                            $ruta_db = $fila['imagen'] ?? '';
                            if (!empty($ruta_db) && file_exists("../" . $ruta_db)) {
                                $img_src = "../" . htmlspecialchars($ruta_db);
                            } elseif (!empty($ruta_db) && file_exists($ruta_db)) {
                                $img_src = htmlspecialchars($ruta_db);
                            } else {
                                $img_src = "../assets/img/logoysaty.png";
                            }

                            echo "<tr>";
                            echo "<td><img src='" . $img_src . "' class='img-cuadrada' style='width:60px; height:60px; object-fit:cover; border-radius:8px;'></td>";
                            echo "<td><strong>" . htmlspecialchars($fila['titulo']) . "</strong></td>";
                            echo "<td><span style='background:#f0f0f0; padding:4px 8px; border-radius:4px; font-size:0.85rem;'>" . htmlspecialchars($fila['categoria']) . "</span></td>";
                            echo "<td>" . $fecha . "</td>";
                            echo "<td>
                                    <form method='POST' action='noticias.php' class='form-borrar' onsubmit=\"return confirm('¿Seguro que querés borrar esta noticia?');\">
                                        <input type='hidden' name='csrf_token' value='" . $admin_csrf_html . "'>
                                        <input type='hidden' name='borrar_id' value='" . (int)$fila['id'] . "'>
                                        <button type='submit' class='btn-borrar-item'><i class='fas fa-trash'></i> Borrar</button>
                                    </form>
                                  </td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='5' style='text-align: center; padding: 30px;'>No hay noticias publicadas en el portal.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>

    </div>
</body>
</html>