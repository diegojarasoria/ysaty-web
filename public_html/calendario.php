<?php
$titulo_pagina      = 'Calendario Escolar - Colegio Nacional EMD Ysaty';
$descripcion_pagina = 'Mantenete al tanto de todas nuestras actividades, feriados y exámenes del Colegio Ysaty.';
$url_canonica       = 'https://ysaty.com.py/calendario';
$css_pagina         = 'css/pages/calendario.css';

include __DIR__ . '/includes/head.php';
?>
<body>
<?php include __DIR__ . '/includes/header.php'; ?>

    <section class="seccion-hero-mini">
        <h1 data-aos="fade-up">Calendario Escolar</h1>
        <p data-aos="fade-up" data-aos-delay="100">Mantenete al tanto de todas nuestras actividades, feriados y exámenes</p>
    </section>

    <section class="calendario-contenedor" data-aos="zoom-in" data-aos-delay="200">
        <div class="calendario-caja">
            
            <!-- CALENDARIO DE GOOGLE -->
            <iframe src="https://calendar.google.com/calendar/embed?height=600&wkst=1&ctz=America%2FAsuncion&showPrint=0&src=aW5mb3lzYXR5QGdtYWlsLmNvbQ&src=NDNlMzUwZjFmZTRiZjZmODRlOWNkMDI1Y2I2NmVjMzk3NzNkNDZiZWNjYzU2M2QyMjE1NzE5OTIyOGNmOWY0NkBncm91cC5jYWxlbmRhci5nb29nbGUuY29t&src=ZmE3MDk4MzIxZmY1N2M1MzFkMmNjNzdkZTE4Mjc5NzBiOTI2NDhkOGEyN2Y5YjRiY2QzNDVhNzY2N2ZlMWIyM0Bncm91cC5jYWxlbmRhci5nb29nbGUuY29t&src=NTE5NTAyMjNjYWUzZjJiOGY0MjAzZGY3MmEzYzk3OGE1NGE5OGE4YjQ3YzEwMWE3OTQwNDVjOGQ0OTlhNjZlY0Bncm91cC5jYWxlbmRhci5nb29nbGUuY29t&src=NGJiNDUzODcxMjQwN2Y1NWY1ZTk2MTMzZWY3MTNiNDk1YTQ4N2M4NWZjNWM3MmQ5YzA2N2RmN2YwZDdmZGMwZEBncm91cC5jYWxlbmRhci5nb29nbGUuY29t&src=ZXMucHkjaG9saWRheUBncm91cC52LmNhbGVuZGFyLmdvb2dsZS5jb20&color=%230088ff&color=%239e69af&color=%230b8043&color=%23ff0303&color=%23e4c441&color=%23a79b8e" style="border-width:0; border-radius: 8px;" width="100%" height="600" frameborder="0" scrolling="no"></iframe>

        </div>
    </section>

<?php include __DIR__ . '/includes/footer.php'; ?>