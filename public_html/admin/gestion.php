<?php
require_once __DIR__ . '/auth_admin.php';
require_once dirname(__DIR__) . '/includes/justas.php';
$rol_actual = admin_requerir_rol(['gestion', 'admin']);

function admin_justas_archivo_subido($archivo, $directorio, $prefijo, $permitidos, $tamano_maximo)
{
    if (!$archivo || !isset($archivo['error']) || (int)$archivo['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    if ((int)$archivo['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($archivo['tmp_name'])) {
        return false;
    }
    if ((int)$archivo['size'] > $tamano_maximo) {
        return false;
    }
    $extension = strtolower(pathinfo($archivo['name'], PATHINFO_EXTENSION));
    if (!in_array($extension, $permitidos, true)) {
        return false;
    }
    if (!is_dir($directorio) && !mkdir($directorio, 0775, true)) {
        return false;
    }
    
    $nombre = $prefijo . '_' . bin2hex(random_bytes(6)) . '.' . $extension;
    
    $ruta_absoluta = $directorio . DIRECTORY_SEPARATOR . $nombre;
    $raiz_proyecto = dirname(__DIR__); 
    $ruta_relativa = str_replace($raiz_proyecto . DIRECTORY_SEPARATOR, '', $ruta_absoluta);
    $ruta_relativa = str_replace('\\', '/', $ruta_relativa);

    return move_uploaded_file($archivo['tmp_name'], $ruta_absoluta) ? $ruta_relativa : false;
}

function admin_justas_archivo_en_indice($archivos, $indice)
{
    if (!is_array($archivos) || !isset($archivos['error'][$indice])) {
        return null;
    }
    return [
        'name' => $archivos['name'][$indice] ?? '',
        'type' => $archivos['type'][$indice] ?? '',
        'tmp_name' => $archivos['tmp_name'][$indice] ?? '',
        'error' => $archivos['error'][$indice] ?? UPLOAD_ERR_NO_FILE,
        'size' => $archivos['size'][$indice] ?? 0
    ];
}

function admin_justas_eliminar_archivo_fisico($ruta_relativa) {
    if (empty($ruta_relativa)) return;
    $raiz_proyecto = dirname(__DIR__);
    $ruta_absoluta = $raiz_proyecto . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $ruta_relativa);
    if (file_exists($ruta_absoluta) && is_file($ruta_absoluta)) {
        @unlink($ruta_absoluta);
    }
}

// -- GUARDAR EQUIPO DIRECTIVO --
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['btn_guardar_directivo'])) {
    if (!admin_csrf_valido($_POST['csrf_token'] ?? '')) {
        $mensaje = "<div class='alerta error'><i class='fas fa-shield-halved'></i> Solicitud no válida.</div>";
    } else {
        $nombre = mysqli_real_escape_string($conexion, trim($_POST['nombre'] ?? ''));
        $cargo = mysqli_real_escape_string($conexion, trim($_POST['cargo'] ?? ''));
        $categoria = mysqli_real_escape_string($conexion, trim($_POST['categoria'] ?? ''));
        
        $directorio_equipo = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'assets' . DIRECTORY_SEPARATOR . 'img' . DIRECTORY_SEPARATOR . 'equipo';
        $ruta_final = admin_justas_archivo_subido($_FILES['foto_directivo'] ?? null, $directorio_equipo, 'directivo', ['jpg', 'jpeg', 'png', 'webp'], 8 * 1024 * 1024);

        if ($ruta_final) {
            $sql_directivo = "INSERT INTO directivos (nombre, cargo, categoria, foto) VALUES ('$nombre', '$cargo', '$categoria', '$ruta_final')";
            if (mysqli_query($conexion, $sql_directivo)) { 
                $mensaje = "<div class='alerta exito'><i class='fas fa-check-circle'></i> Miembro del equipo guardado con éxito.</div>"; 
            }
        } else {
            $mensaje = "<div class='alerta error'><i class='fas fa-exclamation-triangle'></i> Formato de imagen no válido o mayor a 8MB (solo JPG, PNG o WEBP).</div>";
        }
    }
}


// -- BORRAR EQUIPO DIRECTIVO --
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['borrar_directivo_id'])) {
    if (!admin_csrf_valido($_POST['csrf_token'] ?? '')) {
        $mensaje = "<div class='alerta error'><i class='fas fa-shield-halved'></i> Solicitud no válida.</div>";
    } else {
        $id_dir = (int) $_POST['borrar_directivo_id'];
        $q_foto = mysqli_query($conexion, "SELECT foto FROM directivos WHERE id = $id_dir");
        if ($f_foto = mysqli_fetch_assoc($q_foto)) { 
            if (file_exists("../" . $f_foto['foto'])) { unlink("../" . $f_foto['foto']); }
        }
        if (mysqli_query($conexion, "DELETE FROM directivos WHERE id = $id_dir")) { 
            $mensaje = "<div class='alerta exito'><i class='fas fa-trash-alt'></i> Miembro eliminado del sistema.</div>"; 
        }
    }
}

// -- GUARDAR CONFIGURACIÓN GENERAL --
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['btn_guardar_config'])) {
    if (!admin_csrf_valido($_POST['csrf_token'] ?? '')) {
        $mensaje = "<div class='alerta error'><i class='fas fa-shield-halved'></i> Solicitud no válida.</div>";
    } else {
        $guardar_clave = function($conexion, $clave, $valor) {
            $c = mysqli_real_escape_string($conexion, $clave);
            $v = mysqli_real_escape_string($conexion, $valor);
            $existe = mysqli_query($conexion, "SELECT 1 FROM configuracion WHERE clave = '$c' LIMIT 1");
            if ($existe && mysqli_num_rows($existe) > 0) {
                return mysqli_query($conexion, "UPDATE configuracion SET valor = '$v' WHERE clave = '$c'");
            }
            return mysqli_query($conexion, "INSERT INTO configuracion (clave, valor) VALUES ('$c', '$v')");
        };

        $anio = trim($_POST['anio_admision'] ?? '2027');
        $estado_admision = in_array($_POST['admision_estado'] ?? '', ['oculto', 'preinscripcion', 'inscripcion'], true)
            ? $_POST['admision_estado']
            : 'oculto';
        $fechas_admision = trim($_POST['admision_fechas'] ?? '');

        $exito_db = $guardar_clave($conexion, 'anio_admision', $anio)
                 && $guardar_clave($conexion, 'admision_estado', $estado_admision)
                 && $guardar_clave($conexion, 'admision_fechas', $fechas_admision);

        $mensaje_pdf = "";
        if (isset($_FILES['archivo_requisitos']) && $_FILES['archivo_requisitos']['error'] === UPLOAD_ERR_OK) {
            $ext_req = strtolower(pathinfo($_FILES['archivo_requisitos']['name'], PATHINFO_EXTENSION));
            if ($ext_req === 'pdf' && $_FILES['archivo_requisitos']['size'] <= 15 * 1024 * 1024) {
                if (!is_dir('../assets/fichainscripciones/')) { 
                    mkdir('../assets/fichainscripciones/', 0755, true); 
                }
                $ruta_temp = $_FILES['archivo_requisitos']['tmp_name'];
                $ruta_final = "../assets/fichainscripciones/requisitos_inscripcion.pdf";
                if (move_uploaded_file($ruta_temp, $ruta_final)) {
                    $mensaje_pdf = " y documento de requisitos actualizado";
                }
            } else {
                $mensaje_pdf = " (el archivo adjunto fue ignorado por no ser un PDF válido)";
            }
        }

        if ($exito_db) {
            $mensaje = "<div class='alerta exito'><i class='fas fa-check-circle'></i> Configuración guardada" . $mensaje_pdf . " con éxito.</div>";
        }
    }
}


// -- SUBIR FOTOS/VIDEOS A LA GALERÍA DE JUSTAS --
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['btn_subir_galeria'])) {
    if (!admin_csrf_valido($_POST['csrf_token'] ?? '')) {
        $mensaje = "<div class='alerta error'><i class='fas fa-shield-halved'></i> Solicitud no válida.</div>";
    } else {
        $justas_config = justas_get_config($conexion);
        if (!isset($justas_config['galeria']) || !is_array($justas_config['galeria'])) {
            $justas_config['galeria'] = [];
        }

        $titulo_galeria = trim((string)($_POST['galeria_titulo'] ?? ''));
        $directorio_galeria = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'assets' . DIRECTORY_SEPARATOR . 'img' . DIRECTORY_SEPARATOR . 'justas' . DIRECTORY_SEPARATOR . 'galeria';

        if (isset($_FILES['galeria_fotos']) && is_array($_FILES['galeria_fotos']['name'])) {
            $total_archivos = count($_FILES['galeria_fotos']['name']);
            for ($i = 0; $i < $total_archivos; $i++) {
                $archivo_indiv = admin_justas_archivo_en_indice($_FILES['galeria_fotos'], $i);
                if ($archivo_indiv && $archivo_indiv['error'] === UPLOAD_ERR_OK) {
                    $ruta = admin_justas_archivo_subido($archivo_indiv, $directorio_galeria, 'galeria_foto', ['jpg', 'jpeg', 'png', 'webp'], 10 * 1024 * 1024);
                    if ($ruta) {
                        $justas_config['galeria'][] = [
                            'tipo' => 'foto',
                            'archivo' => $ruta,
                            'titulo' => $titulo_galeria
                        ];
                    }
                }
            }
        }

        if (isset($_FILES['galeria_video']) && $_FILES['galeria_video']['error'] === UPLOAD_ERR_OK) {
            $ruta_video = admin_justas_archivo_subido($_FILES['galeria_video'], $directorio_galeria, 'galeria_video', ['mp4', 'webm', 'mov', 'avi'], 50 * 1024 * 1024);
            if ($ruta_video) {
                $justas_config['galeria'][] = [
                    'tipo' => 'video',
                    'archivo' => $ruta_video,
                    'titulo' => $titulo_galeria ?: 'Video de las Justas'
                ];
            }
        }

        justas_save_config($conexion, $justas_config);
        $mensaje = "<div class='alerta exito'><i class='fas fa-check-circle'></i> Archivo(s) agregado(s) a la galería con éxito.</div>";
    }
}

// -- BORRAR UN ÍTEM INDIVIDUAL DE LA GALERÍA --
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['btn_borrar_item_galeria'])) {
    if (!admin_csrf_valido($_POST['csrf_token'] ?? '')) {
        $mensaje = "<div class='alerta error'><i class='fas fa-shield-halved'></i> Solicitud no válida.</div>";
    } else {
        $index_borrar = (int)$_POST['galeria_item_index'];
        $justas_config = justas_get_config($conexion);

        if (isset($justas_config['galeria'][$index_borrar])) {
            $item = $justas_config['galeria'][$index_borrar];
            if (!empty($item['archivo']) && !str_starts_with($item['archivo'], 'http')) {
                admin_justas_eliminar_archivo_fisico($item['archivo']);
            }
            array_splice($justas_config['galeria'], $index_borrar, 1);
            justas_save_config($conexion, $justas_config);
            $mensaje = "<div class='alerta exito'><i class='fas fa-trash-alt'></i> Elemento eliminado de la galería.</div>";
        }
    }
}

// -- BORRAR TODAS LAS FOTOS Y VIDEOS DE LA GALERÍA --
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['btn_vaciar_galeria_completa'])) {
    if (!admin_csrf_valido($_POST['csrf_token'] ?? '')) {
        $mensaje = "<div class='alerta error'><i class='fas fa-shield-halved'></i> Solicitud no válida.</div>";
    } else {
        $justas_config = justas_get_config($conexion);
        if (!empty($justas_config['galeria']) && is_array($justas_config['galeria'])) {
            foreach ($justas_config['galeria'] as $item) {
                if (!empty($item['archivo']) && !str_starts_with($item['archivo'], 'http')) {
                    admin_justas_eliminar_archivo_fisico($item['archivo']);
                }
            }
        }
        $justas_config['galeria'] = [];
        justas_save_config($conexion, $justas_config);
        $mensaje = "<div class='alerta exito'><i class='fas fa-broom'></i> La galería se vació por completo para las nuevas Justas.</div>";
    }
}

// -- CONFIGURAR JUSTAS --
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['btn_guardar_justas'])) {
    if (!admin_csrf_valido($_POST['csrf_token'] ?? '')) {
        $mensaje = "<div class='alerta error'><i class='fas fa-shield-halved'></i> Solicitud no válida.</div>";
    } else {
        $justas_config = justas_get_config($conexion);
        $justas_config['habilitadas'] = isset($_POST['justas_habilitadas']) ? '1' : '0';
        $justas_config['fecha_inicio'] = preg_match('/^\d{4}-\d{2}-\d{2}$/', $_POST['justas_fecha_inicio'] ?? '') ? $_POST['justas_fecha_inicio'] : '';
        $justas_config['fecha_fin'] = preg_match('/^\d{4}-\d{2}-\d{2}$/', $_POST['justas_fecha_fin'] ?? '') ? $_POST['justas_fecha_fin'] : '';
        $justas_config['nombre'] = trim((string)($_POST['justas_nombre'] ?? '')) ?: 'Copa Mundial Ysaty 2026';
        $justas_config['lema'] = trim((string)($_POST['justas_lema'] ?? '')) ?: 'Uniendo Culturas y Talentos';
        $justas_config['intro'] = trim((string)($_POST['justas_intro'] ?? ''));
        $justas_config['fecha_inauguracion'] = trim((string)($_POST['justas_fecha_inauguracion'] ?? ''));
        $justas_config['fecha_clausura'] = trim((string)($_POST['justas_fecha_clausura'] ?? ''));

        $directorio_imagenes = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'assets' . DIRECTORY_SEPARATOR . 'img' . DIRECTORY_SEPARATOR . 'justas';
        $directorio_documentos = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'assets' . DIRECTORY_SEPARATOR . 'docs' . DIRECTORY_SEPARATOR . 'justas';
        $subida_justas_fallida = false;

        $foto_hero = admin_justas_archivo_subido($_FILES['justas_imagen_hero'] ?? null, $directorio_imagenes, 'justas_hero', ['jpg', 'jpeg', 'png', 'webp'], 8 * 1024 * 1024);
        if ($foto_hero === false) { 
            $subida_justas_fallida = true; 
        } elseif ($foto_hero) { 
            admin_justas_eliminar_archivo_fisico($justas_config['imagen_hero'] ?? '');
            $justas_config['imagen_hero'] = $foto_hero; 
        }

        $foto_inchada = admin_justas_archivo_subido($_FILES['justas_imagen_inchada'] ?? null, $directorio_imagenes, 'justas_inchada', ['jpg', 'jpeg', 'png', 'webp'], 8 * 1024 * 1024);
        if ($foto_inchada === false) { 
            $subida_justas_fallida = true; 
        } elseif ($foto_inchada) { 
            admin_justas_eliminar_archivo_fisico($justas_config['imagen_inchada'] ?? '');
            $justas_config['imagen_inchada'] = $foto_inchada; 
        }

        $equipos_formulario = is_array($_POST['equipo'] ?? null) ? $_POST['equipo'] : [];
        if (isset($justas_config['equipos']) && is_array($justas_config['equipos'])) {
            foreach ($justas_config['equipos'] as $indice => &$equipo) {
                $id_equipo = $equipo['id'] ?? ('equipo-' . $indice);
                $datos = is_array($equipos_formulario[$id_equipo] ?? null) ? $equipos_formulario[$id_equipo] : [];
                $equipo['nombre'] = trim((string)($datos['nombre'] ?? $equipo['nombre'] ?? ''));
                $equipo['pais'] = trim((string)($datos['pais'] ?? $equipo['pais'] ?? ''));
                $equipo['lema'] = trim((string)($datos['lema'] ?? $equipo['lema'] ?? ''));
                $equipo['color'] = preg_match('/^#[0-9a-fA-F]{6}$/', (string)($datos['color'] ?? '')) ? $datos['color'] : ($equipo['color'] ?? '#8b1a21');

                foreach (['foto_inchada' => 'equipo_foto_inchada', 'capitan' => 'equipo_capitan', 'vice_manana' => 'equipo_vice_manana', 'vice_tarde' => 'equipo_vice_tarde'] as $campo_equipo => $campo_archivo) {
                    $archivo = admin_justas_archivo_en_indice($_FILES[$campo_archivo] ?? null, $id_equipo);
                    if ($archivo === null) continue;
                    $ruta_archivo = admin_justas_archivo_subido($archivo, $directorio_imagenes, 'equipo_' . $id_equipo . '_' . $campo_equipo, ['jpg', 'jpeg', 'png', 'webp'], 8 * 1024 * 1024);
                    if ($ruta_archivo === false) { 
                        $subida_justas_fallida = true; 
                    } elseif ($ruta_archivo) { 
                        admin_justas_eliminar_archivo_fisico($equipo[$campo_equipo] ?? '');
                        $equipo[$campo_equipo] = $ruta_archivo; 
                    }
                }
            }
            unset($equipo);
        }

        $nombres_modalidades = is_array($_POST['modalidad_nombre'] ?? null) ? $_POST['modalidad_nombre'] : [];
        $descripciones_modalidades = is_array($_POST['modalidad_descripcion'] ?? null) ? $_POST['modalidad_descripcion'] : [];
        $modalidades_a_eliminar = is_array($_POST['eliminar_modalidad'] ?? null) ? $_POST['eliminar_modalidad'] : [];

        $nuevas_modalidades = [];

        if (isset($justas_config['modalidades']) && is_array($justas_config['modalidades'])) {
            foreach ($justas_config['modalidades'] as $modalidad) {
                $slug_modalidad = $modalidad['slug'] ?? '';

                if (in_array($slug_modalidad, $modalidades_a_eliminar, true)) {
                    admin_justas_eliminar_archivo_fisico($modalidad['pdf'] ?? '');
                    continue;
                }

                if (isset($nombres_modalidades[$slug_modalidad])) {
                    $modalidad['nombre'] = trim((string)$nombres_modalidades[$slug_modalidad]);
                }
                if (isset($descripciones_modalidades[$slug_modalidad])) {
                    $modalidad['descripcion'] = trim((string)$descripciones_modalidades[$slug_modalidad]);
                }

                $pdf = admin_justas_archivo_en_indice($_FILES['modalidad_pdf'] ?? null, $slug_modalidad);
                if ($pdf !== null) {
                    $ruta_pdf = admin_justas_archivo_subido($pdf, $directorio_documentos, 'modalidad_' . $slug_modalidad, ['pdf'], 15 * 1024 * 1024);
                    if ($ruta_pdf === false) { 
                        $subida_justas_fallida = true; 
                    } elseif ($ruta_pdf) { 
                        admin_justas_eliminar_archivo_fisico($modalidad['pdf'] ?? '');
                        $modalidad['pdf'] = $ruta_pdf; 
                    }
                }

                $nuevas_modalidades[] = $modalidad;
            }
        }

        $nuevo_nombre = trim((string)($_POST['nueva_modalidad_nombre'] ?? ''));
        $nueva_desc = trim((string)($_POST['nueva_modalidad_descripcion'] ?? ''));

        if ($nuevo_nombre !== '') {
            $nuevo_slug = strtolower(preg_replace('/[^a-zA-Z0-9]+/', '_', $nuevo_nombre));
            $nuevo_slug = trim($nuevo_slug, '_') ?: ('mod_' . time());

            $ruta_nuevo_pdf = '';
            if (isset($_FILES['nueva_modalidad_pdf']) && $_FILES['nueva_modalidad_pdf']['error'] === UPLOAD_ERR_OK) {
                $subida = admin_justas_archivo_subido($_FILES['nueva_modalidad_pdf'], $directorio_documentos, 'modalidad_' . $nuevo_slug, ['pdf'], 15 * 1024 * 1024);
                if ($subida === false) {
                    $subida_justas_fallida = true;
                } elseif ($subida) {
                    $ruta_nuevo_pdf = $subida;
                }
            }

            $nuevas_modalidades[] = [
                'slug' => $nuevo_slug,
                'nombre' => $nuevo_nombre,
                'descripcion' => $nueva_desc,
                'pdf' => $ruta_nuevo_pdf
            ];
        }

        $justas_config['modalidades'] = $nuevas_modalidades;

        justas_save_config($conexion, $justas_config);
        $mensaje = "<div class='alerta " . ($subida_justas_fallida ? 'error' : 'exito') . "'><i class='fas fa-" . ($subida_justas_fallida ? 'triangle-exclamation' : 'check-circle') . "'></i> Configuración de Justas guardada con éxito.</div>";
    }
}

// -- AGREGAR / EDITAR HISTORIAL DE JUSTAS --
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['btn_guardar_historial'])) {
    if (!admin_csrf_valido($_POST['csrf_token'] ?? '')) {
        $mensaje = "<div class='alerta error'><i class='fas fa-shield-halved'></i> Solicitud no válida.</div>";
    } else {
        $justas_config = justas_get_config($conexion);
        if (!isset($justas_config['historial']) || !is_array($justas_config['historial'])) {
            $justas_config['historial'] = [];
        }

        $anio_ingresado = trim((string)($_POST['hist_anio'] ?? ''));

        if (!empty($anio_ingresado)) {
            $nuevo_registro = [
                'anio' => $anio_ingresado,
                'ganador' => trim((string)($_POST['hist_ganador'] ?? '')),
                'mister' => trim((string)($_POST['hist_mister'] ?? '')),
                'miss' => trim((string)($_POST['hist_miss'] ?? '')),
                'hinchada' => trim((string)($_POST['hist_hinchada'] ?? '')),
                'coreografia' => trim((string)($_POST['hist_coreografia'] ?? ''))
            ];

            $actualizado = false;
            foreach ($justas_config['historial'] as $i => $item) {
                // Se convierten ambos a string para evitar fallos de tipo
                if ((string)($item['anio'] ?? '') === (string)$anio_ingresado) {
                    $justas_config['historial'][$i] = $nuevo_registro;
                    $actualizado = true;
                    break;
                }
            }
            if (!$actualizado) {
                $justas_config['historial'][] = $nuevo_registro;
            }

            usort($justas_config['historial'], function($a, $b) {
                return (int)($b['anio'] ?? 0) - (int)($a['anio'] ?? 0);
            });

            justas_save_config($conexion, $justas_config);
            $mensaje = "<div class='alerta exito'><i class='fas fa-check-circle'></i> Historial de Justas " . htmlspecialchars($anio_ingresado) . " guardado con éxito.</div>";
        }
    }
}

// -- BORRAR REGISTRO DEL HISTORIAL --
if ($_SERVER["REQUEST_METHOD"] == "POST" && (isset($_POST['btn_borrar_historial_item']) || isset($_POST['btn_borrar_item_historial']))) {
    if (!admin_csrf_valido($_POST['csrf_token'] ?? '')) {
        $mensaje = "<div class='alerta error'><i class='fas fa-shield-halved'></i> Solicitud no válida.</div>";
    } else {
        $index_borrar = (int)$_POST['historial_item_index'];
        $justas_config = justas_get_config($conexion);

        if (isset($justas_config['historial'][$index_borrar])) {
            array_splice($justas_config['historial'], $index_borrar, 1);
            justas_save_config($conexion, $justas_config);
            $mensaje = "<div class='alerta exito'><i class='fas fa-trash-alt'></i> Registro del historial eliminado.</div>";
        }
    }
}

$pantalla = isset($_GET['accion']) ? $_GET['accion'] : 'inicio';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión General - Ysaty</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="../css/pages/admin/admin.css?v=<?php echo filemtime(__DIR__ . '/../css/pages/admin/admin.css'); ?>">
</head>
<body>

    <div class="barra-admin">
        <span><i class="fas fa-user-circle"></i> Sesión iniciada como: <?php echo htmlspecialchars($_SESSION['username'] ?? 'Usuario'); ?> (Gestión General)</span>
        <div>
            <?php if ($_SESSION['rol'] === 'admin'): ?>
                <a href="admin.php" class="btn-volver" style="margin-right: 15px; color: #fff; text-decoration: none;"><i class="fas fa-arrow-left"></i> Menú SuperAdmin</a>
            <?php endif; ?>
            <a href="gestion.php?salir=true" class="btn-salir"><i class="fas fa-sign-out-alt"></i> Cerrar Sesión</a>
        </div>
    </div>

    <div class="contenedor">
        <?php echo $mensaje; ?>

        <?php if ($pantalla == 'inicio'): ?>
            <h1><span class="texto-fino">Panel de</span><br><span class="texto-grueso">GESTIÓN GENERAL</span></h1>
            <p class="subtitulo">Seleccione el área que desea administrar.</p>
            <div class="grid-botones">
                <a href="gestion.php?accion=equipo" class="btn-menu animar-cascada retraso-1">
                    <div class="icono-bg"><i class="fas fa-users-cog"></i></div><span>Equipo de Gestión</span>
                </a>
                <a href="gestion.php?accion=justas" class="btn-menu animar-cascada retraso-2">
                    <div class="icono-bg"><i class="fas fa-trophy"></i></div><span>Gestionar Justas</span>
                </a>
                <a href="gestion.php?accion=config" class="btn-menu animar-cascada retraso-3">
                    <div class="icono-bg"><i class="fas fa-cogs"></i></div><span>Configuración Web</span>
                </a>
            </div>

        <?php elseif ($pantalla == 'equipo'): ?>
            <a href="gestion.php" class="btn-volver"><i class="fas fa-arrow-left"></i> Volver al Menú</a>
            <h1><span class="texto-fino">Gestionar</span> <span class="texto-grueso">Equipo</span></h1>
            
            <form action="gestion.php?accion=equipo" method="POST" enctype="multipart/form-data" class="animar-cascada retraso-1" style="background: white; padding: 30px; border-radius: 12px; box-shadow: 0 5px 20px rgba(0,0,0,0.05); margin-bottom: 40px;">
                <input type="hidden" name="csrf_token" value="<?php echo $admin_csrf_html; ?>">
                <h3 style="margin-top: 0; color: var(--bordo); margin-bottom: 20px;"><i class="fas fa-user-plus"></i> Agregar Directivo / Técnico</h3>
                <div class="grid-2-col">
                    <div class="grupo-form"><label>Nombre Completo:</label><input type="text" name="nombre" placeholder="Ej: Dra. Lorena Martínez" required></div>
                    <div class="grupo-form"><label>Cargo Específico:</label><input type="text" name="cargo" placeholder="Ej: Directora General" required></div>
                </div>
                <div class="grid-2-col">
                    <div class="grupo-form">
                        <label>Categoría (Área):</label>
                        <select name="categoria" required>
                            <option value="Equipo Directivo">Equipo Directivo</option>
                            <option value="Equipo Técnico">Equipo Técnico</option>
                            <option value="Equipo Administrativo">Equipo Administrativo</option>
                        </select>
                    </div>
                    <div class="grupo-form"><label>Foto sin fondo (PNG / JPG):</label><input type="file" name="foto_directivo" accept="image/*" required></div>
                </div>
                <button type="submit" name="btn_guardar_directivo" class="btn-publicar"><i class="fas fa-save"></i> Guardar en la Web</button>
            </form>
            
            <h3 style="color: var(--bordo);" class="animar-cascada retraso-2"><i class="fas fa-list"></i> Plantel Actual</h3>
            <div class="tabla-contenedor animar-cascada retraso-3">
                <table>
                    <thead><tr><th>Foto</th><th>Nombre</th><th>Cargo / Área</th><th>Acción</th></tr></thead>
                    <tbody>
                        <?php
                        $query_eq = mysqli_query($conexion, "SELECT * FROM directivos ORDER BY categoria, nombre");
                        if (mysqli_num_rows($query_eq) > 0) {
                            while ($eq = mysqli_fetch_assoc($query_eq)) {
                                $img_dir = (!empty($eq['foto']) && file_exists("../" . $eq['foto'])) ? "../" . $eq['foto'] : "../assets/img/logoysaty.png";
                                echo "<tr>";
                                echo "<td><img src='" . htmlspecialchars($img_dir) . "' class='img-miniatura' style='width:50px; height:50px; object-fit:cover; border-radius:50%;'></td>";
                                echo "<td><strong>" . htmlspecialchars($eq['nombre']) . "</strong></td>";
                                echo "<td>" . htmlspecialchars($eq['cargo']) . "<br><small style='color:#888;'>" . htmlspecialchars($eq['categoria']) . "</small></td>";
                                echo "<td><form method='POST' action='gestion.php?accion=equipo' class='form-borrar' onsubmit=\"return confirm('¿Borrar?');\"><input type='hidden' name='csrf_token' value='" . $admin_csrf_html . "'><input type='hidden' name='borrar_directivo_id' value='" . (int)$eq['id'] . "'><button type='submit' class='btn-borrar-item'><i class='fas fa-trash'></i> Borrar</button></form></td>";
                                echo "</tr>";
                            }
                        } else { 
                            echo "<tr><td colspan='4' style='text-align: center; padding: 30px;'>No hay miembros cargados.</td></tr>"; 
                        }
                        ?>
                    </tbody>
                </table>
            </div>

        <?php elseif ($pantalla == 'config'):
            $config_actual = [
                'anio_admision' => '2027',
                'admision_estado' => 'oculto',
                'admision_fechas' => ''
            ];
            $q_conf = mysqli_query($conexion, "SELECT clave, valor FROM configuracion WHERE clave IN ('anio_admision', 'admision_estado', 'admision_fechas')");
            if ($q_conf) {
                while ($fila_c = mysqli_fetch_assoc($q_conf)) {
                    $config_actual[$fila_c['clave']] = $fila_c['valor'];
                }
            }
        ?>
            <a href="gestion.php" class="btn-volver"><i class="fas fa-arrow-left"></i> Volver al Menú</a>
            <h1><span class="texto-fino">Configuración</span> <span class="texto-grueso">General</span></h1>
            
            <form action="gestion.php?accion=config" method="POST" enctype="multipart/form-data" class="animar-cascada retraso-1" style="background: white; padding: 40px; border-radius: 12px; box-shadow: 0 5px 20px rgba(0,0,0,0.05); margin-top: 30px;">
                <input type="hidden" name="csrf_token" value="<?php echo $admin_csrf_html; ?>">
                <h3 style="margin-top: 0; color: var(--bordo); margin-bottom: 20px;"><i class="fas fa-calendar-check"></i> Período de Admisiones</h3>
                
                <div class="grid-2-col">
                    <div class="grupo-form">
                        <label>Año de admisiones en la página principal:</label>
                        <input type="number" name="anio_admision" value="<?php echo htmlspecialchars($config_actual['anio_admision']); ?>" required style="font-size: 1.2rem; font-weight: bold; color: var(--bordo);">
                    </div>

                    <div class="grupo-form">
                        <label>Etapa habilitada en la web:</label>
                        <select name="admision_estado" required>
                            <option value="oculto" <?php echo $config_actual['admision_estado'] === 'oculto' ? 'selected' : ''; ?>>Oculto (No mostrar sección)</option>
                            <option value="preinscripcion" <?php echo $config_actual['admision_estado'] === 'preinscripcion' ? 'selected' : ''; ?>>Pre-inscripciones Habilitadas</option>
                            <option value="inscripcion" <?php echo $config_actual['admision_estado'] === 'inscripcion' ? 'selected' : ''; ?>>Inscripciones Habilitadas</option>
                        </select>
                    </div>
                </div>

                <div class="grid-2-col">
                    <div class="grupo-form">
                        <label>Fechas del período activo (Opcional):</label>
                        <input type="text" name="admision_fechas" value="<?php echo htmlspecialchars($config_actual['admision_fechas']); ?>" placeholder="Ej: Del 15 de octubre al 20 de noviembre">
                    </div>

                    <div class="grupo-form">
                        <label>PDF de Requisitos de Inscripción (Opcional):</label>
                        <input type="file" name="archivo_requisitos" accept="application/pdf">
                    </div>
                </div>

                <button type="submit" name="btn_guardar_config" class="btn-publicar" style="max-width: 300px; margin-top: 15px;"><i class="fas fa-sync-alt"></i> Guardar Cambios</button>
            </form>

        <?php elseif ($pantalla == 'justas'): 
            $justas_panel = justas_get_config($conexion);
            $galeria_panel = is_array($justas_panel['galeria'] ?? null) ? $justas_panel['galeria'] : [];
            $historial_panel = is_array($justas_panel['historial'] ?? null) ? $justas_panel['historial'] : [];
        ?>
            <a href="gestion.php" class="btn-volver"><i class="fas fa-arrow-left"></i> Volver al Menú Principal</a>
            <h1><span class="texto-fino">Gestionar</span> <span class="texto-grueso">Las Justas</span></h1>
            <p class="subtitulo">Prepará la página del evento, actualizá fotos, videos y administrá la galería anual.</p>

            <!-- 1, 2 Y 3. CONFIGURACIÓN GENERAL, EQUIPOS Y MODALIDADES -->
            <form action="gestion.php?accion=justas" method="POST" enctype="multipart/form-data" class="animar-cascada retraso-1" style="background: white; padding: 34px; border-radius: 14px; box-shadow: 0 5px 20px rgba(0,0,0,0.05); margin-top: 30px;">
                <input type="hidden" name="csrf_token" value="<?php echo $admin_csrf_html; ?>">
                
                <h3 style="margin-top: 0; color: var(--bordo);"><i class="fas fa-sliders"></i> Visibilidad y presentación</h3>
                <div class="grupo-form" style="display:flex; align-items:center; gap:12px; margin-bottom:22px;">
                    <input type="checkbox" id="justas_habilitadas" name="justas_habilitadas" value="1" <?php echo ($justas_panel['habilitadas'] ?? '') === '1' ? 'checked' : ''; ?> style="width:20px; height:20px; accent-color:var(--bordo);">
                    <label for="justas_habilitadas" style="margin:0;">Mostrar la sección de Justas en la web</label>
                </div>
                
                <div class="grid-2-col">
                    <div class="grupo-form"><label>Nombre de las Justas:</label><input type="text" name="justas_nombre" value="<?php echo justas_e($justas_panel['nombre'] ?? ''); ?>" required></div>
                    <div class="grupo-form"><label>Lema general:</label><input type="text" name="justas_lema" value="<?php echo justas_e($justas_panel['lema'] ?? ''); ?>" required></div>
                </div>
                
                <div class="grupo-form"><label>Presentación breve:</label><textarea name="justas_intro" rows="3"><?php echo justas_e($justas_panel['intro'] ?? ''); ?></textarea></div>
                
                <div class="grid-2-col">
                    <div class="grupo-form"><label>Mostrar desde:</label><input type="date" name="justas_fecha_inicio" value="<?php echo justas_e($justas_panel['fecha_inicio'] ?? ''); ?>"></div>
                    <div class="grupo-form"><label>Mostrar hasta:</label><input type="date" name="justas_fecha_fin" value="<?php echo justas_e($justas_panel['fecha_fin'] ?? ''); ?>"></div>
                </div>
                
                <div class="grid-2-col">
                    <div class="grupo-form"><label>Texto de inauguración:</label><input type="text" name="justas_fecha_inauguracion" value="<?php echo justas_e($justas_panel['fecha_inauguracion'] ?? ''); ?>"></div>
                    <div class="grupo-form"><label>Texto de clausura:</label><input type="text" name="justas_fecha_clausura" value="<?php echo justas_e($justas_panel['fecha_clausura'] ?? ''); ?>"></div>
                </div>
                
                <div class="grid-2-col">
                    <div class="grupo-form">
                        <label>Foto principal del evento:</label>
                        <input type="file" name="justas_imagen_hero" accept="image/jpeg,image/png,image/webp">
                        <?php if (function_exists('justas_archivo_publico_existe') && justas_archivo_publico_existe($justas_panel['imagen_hero'] ?? '')): ?>
                            <small style="display:block; margin-top:7px;"><a href="<?php echo justas_e($justas_panel['imagen_hero']); ?>" target="_blank">Ver foto actual</a></small>
                        <?php endif; ?>
                    </div>
                    <div class="grupo-form">
                        <label>Foto de ambiente / hinchada:</label>
                        <input type="file" name="justas_imagen_inchada" accept="image/jpeg,image/png,image/webp">
                        <?php if (function_exists('justas_archivo_publico_existe') && justas_archivo_publico_existe($justas_panel['imagen_inchada'] ?? '')): ?>
                            <small style="display:block; margin-top:7px;"><a href="<?php echo justas_e($justas_panel['imagen_inchada']); ?>" target="_blank">Ver foto actual</a></small>
                        <?php endif; ?>
                    </div>
                </div>

                <hr style="margin:34px 0; border:0; border-top:1px solid #ececef;">
                <h3 style="color: var(--bordo);"><i class="fas fa-flag"></i> Equipos, países y representantes</h3>

                <?php if (!empty($justas_panel['equipos']) && is_array($justas_panel['equipos'])): ?>
                    <?php foreach ($justas_panel['equipos'] as $indice_equipo => $equipo): ?>
                        <?php $id_equipo_admin = $equipo['id'] ?? ''; ?>
                        <div style="margin:22px 0; padding:22px; border:1px solid #ececef; border-left:5px solid var(--bordo); border-radius:12px; background:#fcfcfd;">
                            <h4 style="margin:0 0 17px; color:var(--bordo); text-transform:uppercase; letter-spacing:.08em;">Equipo <?php echo (int)$indice_equipo + 1; ?></h4>
                            <div class="grid-2-col">
                                <div class="grupo-form"><label>Nombre del color:</label><input type="text" name="equipo[<?php echo justas_e($id_equipo_admin); ?>][nombre]" value="<?php echo justas_e($equipo['nombre'] ?? ''); ?>" required></div>
				<div class="grupo-form"><label>País que representa (Opcional):</label><input type="text" name="equipo[<?php echo justas_e($id_equipo_admin); ?>][pais]" value="<?php echo justas_e($equipo['pais'] ?? ''); ?>"></div>                            </div>
                            <div class="grid-2-col">
                                <div class="grupo-form"><label>Lema del equipo:</label><input type="text" name="equipo[<?php echo justas_e($id_equipo_admin); ?>][lema]" value="<?php echo justas_e($equipo['lema'] ?? ''); ?>"></div>
                                <div class="grupo-form"><label>Color:</label><input type="color" name="equipo[<?php echo justas_e($id_equipo_admin); ?>][color]" value="<?php echo justas_e($equipo['color'] ?? '#8b1a21'); ?>" style="height:44px; padding:4px;"></div>
                            </div>
                            <div class="grid-2-col">
                                <div class="grupo-form"><label>Foto de la hinchada:</label><input type="file" name="equipo_foto_inchada[<?php echo justas_e($id_equipo_admin); ?>]" accept="image/jpeg,image/png,image/webp"></div>
                                <div class="grupo-form"><label>Capitán del equipo:</label><input type="file" name="equipo_capitan[<?php echo justas_e($id_equipo_admin); ?>]" accept="image/jpeg,image/png,image/webp"></div>
                            </div>
                            <div class="grid-2-col">
                                <div class="grupo-form"><label>Vicecapitán · turno mañana:</label><input type="file" name="equipo_vice_manana[<?php echo justas_e($id_equipo_admin); ?>]" accept="image/jpeg,image/png,image/webp"></div>
                                <div class="grupo-form"><label>Vicecapitán · turno tarde:</label><input type="file" name="equipo_vice_tarde[<?php echo justas_e($id_equipo_admin); ?>]" accept="image/jpeg,image/png,image/webp"></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>

                <hr style="margin:34px 0; border:0; border-top:1px solid #ececef;">
                <h3 style="color: var(--bordo);"><i class="fas fa-file-pdf"></i> Modalidades y bases</h3>

                <?php if (!empty($justas_panel['modalidades']) && is_array($justas_panel['modalidades'])): ?>
                    <?php foreach ($justas_panel['modalidades'] as $modalidad): ?>
                        <?php $slug_admin = $modalidad['slug'] ?? ''; ?>
                        <div style="margin:16px 0; padding:18px; border:1px solid #ececef; border-radius:12px; background:#ffffff;">
                            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:12px;">
                                <span style="font-weight:600; color:var(--bordo);"><i class="fas fa-trophy"></i> Modalidad actual</span>
                                <label style="color:#c0392b; font-size:0.88rem; cursor:pointer; display:flex; align-items:center; gap:6px;">
                                    <input type="checkbox" name="eliminar_modalidad[]" value="<?php echo justas_e($slug_admin); ?>" style="accent-color:#c0392b; width:16px; height:16px;">
                                    <i class="fas fa-trash-alt"></i> Eliminar esta modalidad
                                </label>
                            </div>
                            <div class="grid-2-col">
                                <div class="grupo-form"><label>Nombre:</label><input type="text" name="modalidad_nombre[<?php echo justas_e($slug_admin); ?>]" value="<?php echo justas_e($modalidad['nombre'] ?? ''); ?>"></div>
                                <div class="grupo-form">
                                    <label>Subir / reemplazar bases (PDF):</label>
                                    <input type="file" name="modalidad_pdf[<?php echo justas_e($slug_admin); ?>]" accept="application/pdf">
                                    <?php if (function_exists('justas_archivo_publico_existe') && justas_archivo_publico_existe($modalidad['pdf'] ?? '')): ?>
                                        <small style="display:block; margin-top:7px;"><a href="<?php echo justas_e($modalidad['pdf']); ?>" target="_blank"><i class="fas fa-file-pdf"></i> Ver PDF actual</a></small>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div class="grupo-form"><label>Descripción:</label><input type="text" name="modalidad_descripcion[<?php echo justas_e($slug_admin); ?>]" value="<?php echo justas_e($modalidad['descripcion'] ?? ''); ?>"></div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>

                <div style="margin:25px 0 16px; padding:20px; border:2px dashed #8b1a21; border-radius:12px; background:#fffcfc;">
                    <h4 style="margin:0 0 15px; color:var(--bordo); font-size:1.05rem;"><i class="fas fa-plus-circle"></i> Agregar nueva modalidad</h4>
                    <div class="grid-2-col">
                        <div class="grupo-form">
                            <label>Nombre de la nueva modalidad:</label>
                            <input type="text" name="nueva_modalidad_nombre" placeholder="Ej: Voleibol, Canto, Robótica...">
                        </div>
                        <div class="grupo-form">
                            <label>Bases en PDF (Opcional):</label>
                            <input type="file" name="nueva_modalidad_pdf" accept="application/pdf">
                        </div>
                    </div>
                    <div class="grupo-form">
                        <label>Descripción breve:</label>
                        <input type="text" name="nueva_modalidad_descripcion" placeholder="Ej: Reglas de la competencia, criterios de evaluación...">
                    </div>
                </div>

                <div style="margin-top:30px;">
                    <button type="submit" name="btn_guardar_justas" style="width: 100%; background-color: #5c0f16; color: #ffffff; border: none; padding: 15px; border-radius: 8px; font-size: 16px; font-weight: bold; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 10px;">
                        <i class="fas fa-save"></i> Guardar configuración de Justas
                    </button>
                </div>
            </form>

            <!-- 4. BLOQUE GALERÍA -->
            <div style="background: white; padding: 30px; border-radius: 14px; box-shadow: 0 5px 20px rgba(0,0,0,0.05); margin-top: 25px;">
                <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:15px; margin-bottom:20px;">
                    <h3 style="margin:0; color: var(--bordo);"><i class="fas fa-images"></i> Galería de la Semana de las Justas</h3>
                    <?php if (!empty($galeria_panel)): ?>
                        <form method="POST" action="gestion.php?accion=justas" onsubmit="return confirm('¿Estás seguro de BORRAR TODAS LAS FOTOS Y VIDEOS de la galería? Esto liberará espacio para iniciar las Justas del próximo año.');">
                            <input type="hidden" name="csrf_token" value="<?php echo $admin_csrf_html; ?>">
                            <button type="submit" name="btn_vaciar_galeria_completa" style="background:#c0392b; color:#fff; border:none; padding:10px 16px; border-radius:6px; font-weight:600; cursor:pointer;">
                                <i class="fas fa-broom"></i> Borrar TODAS las fotos (Nuevas Justas)
                            </button>
                        </form>
                    <?php endif; ?>
                </div>

                <form action="gestion.php?accion=justas" method="POST" enctype="multipart/form-data" style="background:#fcfcfd; padding:20px; border:1px solid #ececef; border-radius:10px; margin-bottom:25px;">
                    <input type="hidden" name="csrf_token" value="<?php echo $admin_csrf_html; ?>">
                    <h4 style="margin-top:0; color:var(--bordo);"><i class="fas fa-plus-circle"></i> Agregar Fotos o Videos a la Galería</h4>
                    
                    <div class="grupo-form">
                        <label>Título o Descripción de la foto/video (Opcional):</label>
                        <input type="text" name="galeria_titulo" placeholder="Ej: Apertura de hinchadas, Partido de Vóley, Premiación...">
                    </div>

                    <div class="grid-2-col">
                        <div class="grupo-form">
                            <label><i class="fas fa-camera"></i> Subir Fotos (Podés seleccionar varias):</label>
                            <input type="file" name="galeria_fotos[]" accept="image/jpeg,image/png,image/webp" multiple>
                        </div>
                        <div class="grupo-form">
                            <label><i class="fas fa-video"></i> Subir Video (Desde galería/dispositivo):</label>
                            <input type="file" name="galeria_video" accept="video/mp4,video/webm,video/quicktime">
                        </div>
                    </div>

                    <button type="submit" name="btn_subir_galeria" class="btn-publicar" style="max-width:250px; margin-top:10px;"><i class="fas fa-upload"></i> Cargar a la Galería</button>
                </form>

                <h4 style="color:var(--bordo);"><i class="fas fa-photo-film"></i> Fotos y Videos cargados actualmente (<?php echo count($galeria_panel); ?>)</h4>
                <?php if (!empty($galeria_panel)): ?>
                    <div style="display:grid; grid-template-columns: repeat(auto-fill, minmax(140px, 1fr)); gap:15px; margin-top:15px;">
                        <?php foreach ($galeria_panel as $idx_gal => $item_panel): ?>
                            <div style="border:1px solid #ddd; border-radius:8px; overflow:hidden; background:#fff; text-align:center; position:relative;">
                                <?php if (($item_panel['tipo'] ?? '') === 'video'): ?>
                                    <?php if (str_starts_with($item_panel['archivo'] ?? '', 'http')): ?>
                                        <div style="height:100px; background:#222; color:#fff; display:flex; align-items:center; justify-content:center; font-size:1.8rem;"><i class="fab fa-youtube"></i></div>
                                    <?php else: ?>
                                        <video src="../<?php echo htmlspecialchars($item_panel['archivo'] ?? ''); ?>" style="width:100%; height:100px; object-fit:cover;" muted preload="metadata"></video>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <img src="../<?php echo htmlspecialchars($item_panel['archivo'] ?? ''); ?>" style="width:100%; height:100px; object-fit:cover;">
                                <?php endif; ?>
                                <p style="font-size:0.75rem; margin:5px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;"><?php echo htmlspecialchars($item_panel['titulo'] ?? 'Sin título'); ?></p>
                                <form method="POST" action="gestion.php?accion=justas" onsubmit="return confirm('¿Borrar esta imagen/video?');">
                                    <input type="hidden" name="csrf_token" value="<?php echo $admin_csrf_html; ?>">
                                    <input type="hidden" name="galeria_item_index" value="<?php echo (int)$idx_gal; ?>">
                                    <button type="submit" name="btn_borrar_item_galeria" style="width:100%; background:#c0392b; color:#fff; border:none; padding:4px; font-size:0.75rem; cursor:pointer;"><i class="fas fa-trash"></i> Borrar</button>
                                </form>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <p style="color:#888; font-size:0.9rem;">Aún no hay fotos o videos cargados en la galería.</p>
                <?php endif; ?>
            </div>

            <!-- 5. BLOQUE HISTORIAL ANUAL -->
            <div style="background: white; padding: 30px; border-radius: 14px; box-shadow: 0 5px 20px rgba(0,0,0,0.05); margin-top: 25px;">
                <h3 style="margin-top:0; color: var(--bordo);"><i class="fas fa-history"></i> Historial Anual de Ganadores (Palmarés)</h3>
                <p style="color:#666; font-size:0.9rem;">Cargá el ganador general y las categorías de cada edición histórica de las Justas.</p>

                <form action="gestion.php?accion=justas" method="POST" style="background:#fcfcfd; padding:20px; border:1px solid #ececef; border-radius:10px; margin-bottom:25px;">
                    <input type="hidden" name="csrf_token" value="<?php echo $admin_csrf_html; ?>">
                    <h4 style="margin-top:0; color:var(--bordo);"><i class="fas fa-plus-circle"></i> Cargar o Modificar Año</h4>
                    
                    <div class="grid-2-col">
                        <div class="grupo-form">
                            <label>Año de la Edición:</label>
                            <input type="number" name="hist_anio" placeholder="Ej: 2026" min="2000" max="2099" required style="font-weight:bold;">
                        </div>
                        <div class="grupo-form">
                            <label><i class="fas fa-trophy" style="color:#d4af37;"></i> Ganador General (Copa):</label>
                            <input type="text" name="hist_ganador" placeholder="Ej: Color Celeste" required>
                        </div>
                    </div>

                    <div class="grid-2-col">
                        <div class="grupo-form">
                            <label><i class="fas fa-crown" style="color:#3498db;"></i> Mister Justas:</label>
                            <input type="text" name="hist_mister" placeholder="Ej: Celeste">
                        </div>
                        <div class="grupo-form">
                            <label><i class="fas fa-crown" style="color:#e74c3c;"></i> Miss Justas:</label>
                            <input type="text" name="hist_miss" placeholder="Ej: Amarillo">
                        </div>
                    </div>

                    <div class="grid-2-col">
                        <div class="grupo-form">
                            <label><i class="fas fa-bullhorn" style="color:#f1c40f;"></i> Mejor Hinchada:</label>
                            <input type="text" name="hist_hinchada" placeholder="Ej: Amarillo">
                        </div>
                        <div class="grupo-form">
                            <label><i class="fas fa-music" style="color:#2ecc71;"></i> Mejor Coreografía:</label>
                            <input type="text" name="hist_coreografia" placeholder="Ej: Verde">
                        </div>
                    </div>

                    <button type="submit" name="btn_guardar_historial" class="btn-publicar" style="max-width:250px; margin-top:10px;">
                        <i class="fas fa-save"></i> Guardar Año
                    </button>
                </form>

                <h4 style="color:var(--bordo);"><i class="fas fa-list-ol"></i> Ediciones Registradas (<?php echo count($historial_panel); ?>)</h4>
                <?php if (!empty($historial_panel)): ?>
                    <div class="tabla-contenedor">
                        <table>
                            <thead>
                                <tr>
                                    <th>Año</th>
                                    <th>Ganador General</th>
                                    <th>Mister</th>
                                    <th>Miss</th>
                                    <th>Hinchada</th>
                                    <th>Coreografía</th>
                                    <th>Acción</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($historial_panel as $idx_h => $h_item): ?>
                                    <tr>
                                        <td><strong><?php echo htmlspecialchars($h_item['anio'] ?? ''); ?></strong></td>
                                        <td><span style="background:#fff3cd; color:#856404; padding:3px 8px; border-radius:12px; font-weight:bold; font-size:0.85rem;"><?php echo htmlspecialchars($h_item['ganador'] ?? '-'); ?></span></td>
                                        <td><?php echo htmlspecialchars($h_item['mister'] ?? '-'); ?></td>
                                        <td><?php echo htmlspecialchars($h_item['miss'] ?? '-'); ?></td>
                                        <td><?php echo htmlspecialchars($h_item['hinchada'] ?? '-'); ?></td>
                                        <td><?php echo htmlspecialchars($h_item['coreografia'] ?? '-'); ?></td>
                                        <td>
                                            <form method="POST" action="gestion.php?accion=justas" onsubmit="return confirm('¿Eliminar el registro de <?php echo htmlspecialchars($h_item['anio'] ?? ''); ?>?');">
                                                <input type="hidden" name="csrf_token" value="<?php echo $admin_csrf_html; ?>">
                                                <input type="hidden" name="historial_item_index" value="<?php echo (int)$idx_h; ?>">
                                                <button type="submit" name="btn_borrar_item_historial" class="btn-borrar-item"><i class="fas fa-trash"></i></button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <p style="color:#888; font-style:italic;">No hay ediciones registradas en el historial aún.</p>
                <?php endif; ?>
            </div>

        <?php endif; ?>
    </div>
</body>
</html>