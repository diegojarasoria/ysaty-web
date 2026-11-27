<?php
session_start();

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// 1. Cargar configuración privada
require_once __DIR__ . '/../ysaty_private/config.php';

require __DIR__ . '/PHPMailer/src/Exception.php';
require __DIR__ . '/PHPMailer/src/PHPMailer.php';
require __DIR__ . '/PHPMailer/src/SMTP.php';

// Generar token CSRF si no existe en la sesión
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$mensaje_estado = "";
$nombre_val = "";
$email_val = "";
$mensaje_val = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Preservar valores para que el usuario no tenga que volver a escribir todo si hay un error
    $nombre_val = trim($_POST['nombre'] ?? '');
    $email_val = trim($_POST['email'] ?? '');
    $mensaje_val = trim($_POST['mensaje'] ?? '');

    // 1. FILTRO HONEYPOT: Si el campo trampa tiene algún valor, es un bot automatizado
    if (!empty($_POST['sitio_web_hp'])) {
        // Respuesta exitosa falsa para engañar al bot sin ejecutar nada
        $mensaje_estado = "<div style='background: #d4edda; color: #155724; padding: 15px; border-radius: 8px; margin-bottom: 25px; border: 1px solid #c3e6cb; text-align: center; font-weight: 600;'><i class='fas fa-check-circle'></i> ¡Mensaje enviado con éxito! Nos comunicaremos a la brevedad.</div>";
        $nombre_val = $email_val = $mensaje_val = "";
    } 
    // 2. VALIDACIÓN CSRF
    elseif (empty($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        $mensaje_estado = "<div style='background: #f8d7da; color: #721c24; padding: 15px; border-radius: 8px; margin-bottom: 25px; border: 1px solid #f5c6cb; text-align: center; font-weight: 600;'><i class='fas fa-exclamation-circle'></i> La sesión del formulario expiró. Por favor, recargá la página e intentá nuevamente.</div>";
    }
    // 3. RATE LIMITING: Evitar múltiples envíos seguidos (espera mínima de 30 segundos)
    elseif (isset($_SESSION['ultimo_envio']) && (time() - $_SESSION['ultimo_envio']) < 30) {
        $tiempo_espera = 30 - (time() - $_SESSION['ultimo_envio']);
        $mensaje_estado = "<div style='background: #f8d7da; color: #721c24; padding: 15px; border-radius: 8px; margin-bottom: 25px; border: 1px solid #f5c6cb; text-align: center; font-weight: 600;'><i class='fas fa-exclamation-circle'></i> Por favor, aguardá {$tiempo_espera} segundos antes de enviar otro mensaje.</div>";
    } else {

        $nombre_limpio = strip_tags($nombre_val);
        $email_limpio = filter_var($email_val, FILTER_SANITIZE_EMAIL);
        $mensaje_limpio = strip_tags($mensaje_val);

        // Extraer el dominio del correo
        $dominio = '';
        if (strpos($email_limpio, '@') !== false) {
            $dominio = substr(strrchr($email_limpio, "@"), 1);
        }

        // VALIDACIÓN ESTRICTA: Sintaxis correcta y comprobación de servidor de correo real (MX)
        $es_valido = filter_var($email_limpio, FILTER_VALIDATE_EMAIL) && !empty($dominio);
        if ($es_valido && function_exists('checkdnsrr')) {
            $es_valido = @checkdnsrr($dominio, "MX");
        }

        if (!$es_valido) {
            $mensaje_estado = "<div style='background: #f8d7da; color: #721c24; padding: 15px; border-radius: 8px; margin-bottom: 25px; border: 1px solid #f5c6cb; text-align: center; font-weight: 600;'><i class='fas fa-exclamation-circle'></i> El correo electrónico ingresado no es válido o el servidor del dominio no existe.</div>";
        } elseif (empty($nombre_limpio) || empty($mensaje_limpio)) {
            $mensaje_estado = "<div style='background: #f8d7da; color: #721c24; padding: 15px; border-radius: 8px; margin-bottom: 25px; border: 1px solid #f5c6cb; text-align: center; font-weight: 600;'><i class='fas fa-exclamation-circle'></i> Por favor, completá todos los campos requeridos.</div>";
        } else {
            // 1. Guardar en Base de Datos (la tabla mensajes_contacto ya debe existir en la BD)
            $conexion = @ysaty_db_connect();
            if ($conexion) {
                $stmt = $conexion->prepare("INSERT INTO mensajes_contacto (nombre, email, mensaje, fecha) VALUES (?, ?, ?, NOW())");
                if ($stmt) {
                    $stmt->bind_param("sss", $nombre_limpio, $email_limpio, $mensaje_limpio);
                    $stmt->execute();
                    $stmt->close();
                }
                mysqli_close($conexion);
            }

            // 2. Envío por SMTP
            $mail = new PHPMailer(true);

            try {
                $mail->isSMTP();
                $mail->Host       = YSATY_SMTP_HOST;
                $mail->SMTPAuth   = true;
                $mail->Username   = YSATY_SMTP_USER;
                $mail->Password   = YSATY_SMTP_PASS;
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
                $mail->Port       = YSATY_SMTP_PORT;
                $mail->CharSet    = 'UTF-8';

                $mail->setFrom(YSATY_SMTP_USER, 'Web Colegio Ysaty');
                $mail->addAddress(YSATY_DESTINATARIO);
                if (!empty($email_limpio)) {
                    $mail->addReplyTo($email_limpio, $nombre_limpio);
                }

                $mail->isHTML(false);
                $mail->Subject = "Consulta web: $nombre_limpio";
                $mail->Body    = "Mensaje recibido desde la web:\n\n" .
                                 "Nombre: $nombre_limpio\n" .
                                 "Correo: $email_limpio\n\n" .
                                 "Mensaje:\n$mensaje_limpio\n";

                $mail->send();

                // Registrar timestamp de envío exitoso, rotar CSRF y limpiar campos
                $_SESSION['ultimo_envio'] = time();
                $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
                $evento_ga = true;
                $nombre_val = $email_val = $mensaje_val = "";

                $mensaje_estado = "<div style='background: #d4edda; color: #155724; padding: 15px; border-radius: 8px; margin-bottom: 25px; border: 1px solid #c3e6cb; text-align: center; font-weight: 600;'><i class='fas fa-check-circle'></i> ¡Mensaje enviado con éxito! Nos comunicaremos a la brevedad.</div>";
            } catch (Exception $e) {
                // Guardamos el detalle técnico en el log privado del servidor sin exponerlo al visitante
                error_log("Error SMTP en contacto.php: " . $mail->ErrorInfo);
                $_SESSION['ultimo_envio'] = time();
                $nombre_val = $email_val = $mensaje_val = "";

                $mensaje_estado = "<div style='background: #fff3cd; color: #856404; padding: 15px; border-radius: 8px; margin-bottom: 25px; border: 1px solid #ffeeba; text-align: center; font-weight: 600;'><i class='fas fa-info-circle'></i> Tu consulta quedó registrada correctamente en nuestro sistema. Nos pondremos en contacto a la brevedad.</div>";
            }
        }
    }
}

$titulo_pagina      = 'Contacto - Colegio Nacional EMD Ysaty';
$descripcion_pagina = 'Contactá con el Colegio Ysaty. Estamos en Av. República Argentina 2865, Asunción. Escribinos a secretaria@ysaty.com.py o llamanos al (021) 552 042.';
$url_canonica       = 'https://ysaty.com.py/contacto';
$css_pagina         = 'css/pages/contacto.css';

include __DIR__ . '/includes/head.php';

?>
<body>

<?php include __DIR__ . '/includes/header.php'; ?>

    <section class="seccion-hero-mini">
        <h1 class="animar-entrada retraso-1">Contacto</h1>
        <p class="animar-entrada retraso-2">Estamos aquí para escucharte y resolver tus dudas</p>
    </section>

    <div class="formulario-contenedor">
        
        <section class="contacto-blanco animar-zoom retraso-3">
            <div class="encabezado-contacto">
                <h2 class="formulario__titulo">Envíanos un mensaje</h2>
                <p class="formulario__leyenda">Completá los datos y nos comunicaremos contigo a la brevedad.</p>
            </div>
            
            <!-- MENSAJE DE ÉXITO O ERROR -->
            <?php echo $mensaje_estado; ?>

            <div class="contacto-grid">
                
                <div>
                    <form class="formulario" action="contacto" method="POST">
                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">
                        
                        <!-- Campo Honeypot oculto para atrapar bots de spam -->
                        <div style="position: absolute; left: -9999px; opacity: 0; pointer-events: none;" aria-hidden="true">
                            <label for="sitio_web_hp">Dejá este campo vacío</label>
                            <input type="text" name="sitio_web_hp" id="sitio_web_hp" tabindex="-1" autocomplete="off">
                        </div>

                        <div class="formulario__contenedor">
                            <label class="etiqueta" for="nombre">Nombre completo:</label>
                            <input type="text" id="nombre" name="nombre" class="input" placeholder="Tu nombre y apellido" value="<?= htmlspecialchars($nombre_val, ENT_QUOTES, 'UTF-8') ?>" maxlength="150" required>

                            <label class="etiqueta" for="email">Correo Electrónico:</label>
                            <input type="email" id="email" name="email" class="input" placeholder="ejemplo@correo.com" value="<?= htmlspecialchars($email_val, ENT_QUOTES, 'UTF-8') ?>" maxlength="150" required>

                            <label class="etiqueta" for="mensaje">Mensaje / Consulta:</label>
                            <textarea id="mensaje" name="mensaje" class="input mensaje" placeholder="¿En qué podemos ayudarte?" maxlength="3000" required><?= htmlspecialchars($mensaje_val, ENT_QUOTES, 'UTF-8') ?></textarea>

                            <button type="submit" class="btn-submit">Enviar Mensaje <i class="fas fa-paper-plane" style="margin-left: 5px;"></i></button>
                        </div>
                    </form>
                </div>

                <div class="col-info">
                    <h3>Información Útil</h3>
                    
                    <div class="info-item">
                        <div class="icono-bg"><i class="fas fa-phone-alt"></i></div>
                        <div>
                            <strong>Llámenos</strong>
                            <p>(021) 552 042</p>
                        </div>
                    </div>
                    
                    <div class="info-item">
                        <div class="icono-bg"><i class="far fa-clock"></i></div>
                        <div>
                            <strong>Horario de Atención</strong>
                            <p>Lunes a Viernes<br>07:00 a 18:00hs.</p>
                        </div>
                    </div>
                    
                    <div class="info-item">
                        <div class="icono-bg"><i class="fas fa-envelope"></i></div>
                        <div>
                            <strong>Correo Institucional</strong>
                            <p>secretaria@ysaty.com.py</p>
                        </div>
                    </div>
                    
                    <div class="info-item">
                        <div class="icono-bg"><i class="fas fa-map-marker-alt"></i></div>
                        <div>
                            <strong>Dirección</strong>
                            <p>Av. República Argentina 2865, Asunción</p>
                        </div>
                    </div>
                </div>

            </div>
        </section>

        <!-- ===== MAPA DE GOOGLE ===== -->
        <section class="mapa-contenedor" data-aos="fade-up">
            <iframe src="https://maps.google.com/maps?q=Colegio%20Nacional%20EMD%20Ysaty,%20Asunci%C3%B3n&t=&z=16&ie=UTF8&iwloc=&output=embed" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="Ubicación del Colegio Nacional EMD Ysaty"></iframe>
        </section>
    </div>

<?php include __DIR__ . '/includes/footer.php'; ?>