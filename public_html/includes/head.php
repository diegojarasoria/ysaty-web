<?php
$titulo_pagina      = $titulo_pagina ?? 'Colegio Nacional EMD Ysaty';
$descripcion_pagina = $descripcion_pagina ?? 'Bienvenidos al Colegio Nacional E.M.D. Ysaty. Formación integral y excelencia académica en Asunción.';
$url_canonica       = $url_canonica ?? 'https://ysaty.com.py/';
$imagen_og          = $imagen_og ?? 'https://ysaty.com.py/assets/img/logoysaty.png';
$tipo_og            = $tipo_og ?? 'website';
$css_pagina         = $css_pagina ?? '';
$raiz_publica       = dirname(__DIR__);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($titulo_pagina, ENT_QUOTES, 'UTF-8') ?></title>
    <meta name="description" content="<?= htmlspecialchars($descripcion_pagina, ENT_QUOTES, 'UTF-8') ?>">

    <!-- Open Graph / Redes Sociales -->
    <meta property="og:type" content="<?= htmlspecialchars($tipo_og, ENT_QUOTES, 'UTF-8') ?>">
    <meta property="og:title" content="<?= htmlspecialchars($titulo_pagina, ENT_QUOTES, 'UTF-8') ?>">
    <meta property="og:description" content="<?= htmlspecialchars($descripcion_pagina, ENT_QUOTES, 'UTF-8') ?>">
    <meta property="og:url" content="<?= htmlspecialchars($url_canonica, ENT_QUOTES, 'UTF-8') ?>">
    <meta property="og:image" content="<?= htmlspecialchars($imagen_og, ENT_QUOTES, 'UTF-8') ?>">

    <link rel="icon" type="image/png" href="https://ysaty.com.py/assets/img/logoysaty.png">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">

    <link rel="stylesheet" href="css/global.css?v=<?= @filemtime($raiz_publica . '/css/global.css') ?: time() ?>">
    <?php if (!empty($css_pagina)): ?>
    <link rel="stylesheet" href="<?= htmlspecialchars($css_pagina, ENT_QUOTES, 'UTF-8') ?>?v=<?= @filemtime($raiz_publica . '/' . ltrim($css_pagina, '/')) ?: time() ?>">
    <?php endif; ?>
</head>