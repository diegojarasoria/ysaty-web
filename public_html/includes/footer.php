<footer class="footer-principal">
    <div class="footer-grid">
        <div class="footer-columna">
            <h4>Contacto</h4>
            <p>Av. República Argentina 2865,<br>Asunción, Paraguay</p>
            <p>correoelectronico@ejemplo.com</p>
            <p>Horario de atención:<br>07:00 a 18:00hs</p>
            <p><i class="fas fa-phone" style="transform: scaleX(-1); margin-right: 5px;"></i> (021) 552 042</p>
        </div>
        <div class="footer-columna">
            <h4>Acceso a la Institución</h4>
            <p><strong>Turno Mañana:</strong><br>Apertura: 07:00 hs – Cierre: 7:15 hs</p>
            <p><strong>Turno Tarde:</strong><br>Apertura: 13:00 hs – Cierre: 13:15 hs</p>
        </div>
        <div class="footer-columna">
            <h4>Enlaces útiles</h4>
            <ul>
                <li><a href="index">Inicio</a></li>
                <li><a href="nosotros">Nosotros</a></li>
                <li><a href="academico">Académico</a></li>
                <li><a href="instalaciones">Instalaciones</a></li>
                <li><a href="noticias">Noticias</a></li>
                <li><a href="contacto">Contacto</a></li>
            </ul>
        </div>
        <div class="footer-columna">
            <h4>Redes Sociales</h4>
            <div class="footer-sociales">
                <a href="https://facebook.com/" target="_blank" rel="noopener noreferrer" title="Facebook"><i class="fab fa-facebook-f"></i></a>
                <a href="https://instagram.com/" target="_blank" rel="noopener noreferrer" title="Instagram"><i class="fab fa-instagram"></i></a>
                <a href="https://www.tiktok.com/" target="_blank" rel="noopener noreferrer" title="TikTok"><i class="fab fa-tiktok"></i></a>
            </div>
        </div>
    </div>
    
<div class="footer-bottom">
        <p>&copy; <?php echo date('Y'); ?> Colegio Nacional EMD Ysaty | Todos los derechos reservados.</p>
        
    </div>
</footer>

<!-- Contenedor oculto de Google Translate -->
<div id="google_translate_element" style="display:none;"></div>
    </div>
</footer>

<!-- AOS JS -->
<script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
<script>
    AOS.init({ duration: 800, once: true, offset: 100 });
    function toggleMenu() { document.getElementById('nav-principal').classList.toggle('abierto'); }

    // Activar barra fija con efecto cristal al bajar
    window.addEventListener('scroll', function() {
        var header = document.querySelector('.header');
        if (!header) return;
        var scrollActual = window.scrollY || document.documentElement.scrollTop;
        
        if (scrollActual > 38) {
            header.classList.add('scrolled');
            document.body.classList.add('header-fijo');
        } else {
            header.classList.remove('scrolled');
            document.body.classList.remove('header-fijo');
        }
    }, { passive: true });
</script>

<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-XXXXXXXXXXXX"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());
  gtag('config', 'G-XXXXXXXXXX');
  <?php if (!empty($evento_ga)): ?>
  gtag('event', 'consulta_enviada', { event_category: 'contacto' });
  <?php endif; ?>
</script>

<script>
    function googleTranslateElementInit() {
        new google.translate.TranslateElement({
            pageLanguage: 'es',
            includedLanguages: 'es,en',
            autoDisplay: false
        }, 'google_translate_element');
    }

    function obtenerIdiomaActual() {
        var match = document.cookie.match(/googtrans=\/es\/(en|es)/);
        return match ? match[1] : 'es';
    }

    function marcarBotonIdioma() {
        var actual = obtenerIdiomaActual();
        document.querySelectorAll('.btn-idioma').forEach(function(btn) {
            btn.classList.toggle('activo', btn.getAttribute('data-lang') === actual);
        });
    }

    function cambiarIdioma(lang) {
        var valorCookie = (lang === 'en') ? '/es/en' : '/es/es';
        document.cookie = 'googtrans=' + valorCookie + '; path=/';
        document.cookie = 'googtrans=' + valorCookie + '; path=/; domain=' + window.location.hostname;
        location.reload();
    }

    document.addEventListener('DOMContentLoaded', marcarBotonIdioma);
</script>
<script src="https://translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>

</body>
</html>