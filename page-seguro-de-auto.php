<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <?php wp_head(); ?>
</head>

<body <?php body_class('landing-page'); ?>>

<?php wp_body_open(); ?>

<header class="topbar">

    <div class="wrap">

        <!-- Logo tipográfico -->
        <a class="logo" href="/" aria-label="Rumboa Seguros - Inicio">
            rumboa
            <small>SEGUROS</small>
        </a>

        <!-- Botón CTA -->
        <a class="btn btn-sm" href="#contacto">
            Cotizar mi seguro
        </a>

    </div>

</header>

<!-- Migas de pan -->
<nav class="crumbs wrap" aria-label="Migas de pan">

    <a href="/">Inicio</a>
    <span aria-hidden="true">/</span>

    <a href="#personas">Personas</a>
    <span aria-hidden="true">/</span>

    <span aria-current="page">Seguro de auto</span>

</nav>


<main>

    <!-- Hero -->

<section class="hero">
    <div class="hero-text">
        <h1>Tu auto, en buenas manos</h1>

        <p>
            Con Rumboa Seguros, sigue disfrutando del camino.
            Encuentra protección para tu auto y apoyo cuando un
            imprevisto cambie tus planes.
        </p>

        <a class="btn" href="#contacto">Cotizar mi seguro</a>
    </div>

    <img
        class="hero-img"
        src="<?php echo esc_url(get_stylesheet_directory_uri() . '/assets/images/familia-auto-seguro.webp'); ?>"
        alt="Familia cargando el baúl de su carro"
    >
</section>

    <!-- Carrusel -->
    <section class="wrap asistencias">

    <div class="sec-head">
        <div>
            <h2>Una ayuda extra para<br class="salto-movil"> tu día a día</h2>
            <p>Servicios incluidos en nuestro plan Rumboa Plus.</p>
        </div>

        <div class="arrows">
            <button type="button" class="arrow"aria-label="Ver servicios anteriores"onclick="slide(-1)">‹</button>
            <button type="button" class="arrow arrow-on"aria-label="Ver servicios siguientes"onclick="slide(1)">›</button>
        </div>
    </div>

    <div class="asis-track" id="track">

        <article class="asis-card">
            <img src="<?php echo esc_url(get_stylesheet_directory_uri() . '/assets/images/conductor-seguro.webp'); ?>" alt="Tu regreso seguro">
            <h3>Tu regreso seguro</h3>
            <p>Si hoy prefieres no conducir, un conductor te lleva a casa en tu propio auto.</p>
        </article>

        <article class="asis-card">
            <img src="<?php echo esc_url(get_stylesheet_directory_uri() . '/assets/images/viaje-en-familia.webp'); ?>" alt="Viaja en familia">
            <h3>Viaja en familia</h3>
            <p>Cuenta con un conductor para acompañarte a ti y a tu familia en sus recorridos.</p>
        </article>

        <article class="asis-card">
            <img src="<?php echo esc_url(get_stylesheet_directory_uri() . '/assets/images/envios-sin-vuelta.webp'); ?>" alt="Envíos sin vueltas">
            <h3>Envíos sin vueltas</h3>
            <p>Envía documentos y paquetes pequeños dentro de tu ciudad sin cambiar tus planes.</p>
        </article>

        <article class="asis-card">
            <img src="<?php echo esc_url(get_stylesheet_directory_uri() . '/assets/images/viaje-en-familia.webp'); ?>" alt="Asistencia en tu camino">
            <h3>Asistencia en tu camino</h3>
            <p>Disfruta de más tranquilidad con nuestros servicios de asistencia.</p>
        </article>

    </div>

</section>

    <!-- Banner -->
    <section class="band">
    <div class="wrap band-in">

        <div class="band-text">
            <h2>Tu próxima ruta, con respaldo</h2>

            <p>
                Conoce nuestros planes y elige cómo quieres proteger tu auto en cada recorrido.
            </p>

            <a class="btn" href="#">Cotizar mi seguro</a>
        </div>

        <img
            src="<?php echo esc_url(get_stylesheet_directory_uri() . '/assets/images/pareja-viajando-en-carro-por-carretera.webp'); ?>"
            alt="Pareja viajando en carro por carretera"
        >

    </div>
    </section>
    
    <!-- Beneficios -->
    <section class="wrap beneficios">

    <h2>Más tranquilidad en cada kilómetro</h2>

    <div class="ben-grid">

        <article class="ben">
            <span class="ico">💬</span>
            <h3>Contigo en cada paso</h3>
            <p>Recibe orientación y acompañamiento para resolver los imprevistos del camino.</p>
        </article>

        <article class="ben">
            <span class="ico">🎧</span>
            <h3>Ayuda las 24 horas</h3>
            <p>Solicita grúa, cerrajería o apoyo en la vía según las condiciones de tu plan.</p>
        </article>

        <article class="ben">
            <span class="ico">📱</span>
            <h3>Todo desde tu celular</h3>
            <p>Consulta tu seguro, solicita asistencia y sigue tus gestiones desde la app Rumboa.</p>
        </article>

    </div>

</section>

    <!-- Canales de atención -->
    <section class="band canales">

    <div class="wrap">

        <div class="band-in">

            <div class="canales-text">
                <h2>Lleva tu seguro contigo. Con la app Rumboa, pedir ayuda es más fácil, estés donde estés.</h2>
                <a class="btn" href="#">Conocer la app</a>
            </div>

            <img
                src="<?php echo esc_url(get_stylesheet_directory_uri() . '/assets/images/mujer-usando-la-app-rumboa-en-su-celular.webp'); ?>"
                alt="Mujer usando la app Rumboa en su celular"
            >

        </div>

        <div class="channels">

            <article class="channel">
                <span class="channel-ico whatsapp-ico"><img src="<?php echo esc_url(get_stylesheet_directory_uri() . '/assets/images/whatsapp-svgrepo-com.svg'); ?>" alt="WhatsApp"></span>
                <span class="kicker">WHATSAPP · DEMO</span>
                <strong>+00 000 000 0000</strong>
                <p>Resuelve tus dudas por chat. Número ficticio para esta demostración.</p>
                <a class="btn-out" href="#">Abrir chat</a>
            </article>

            <article class="channel">
                <span class="channel-ico channel-ico-circle"><img src="<?php echo esc_url(get_stylesheet_directory_uri() . '/assets/images/hand-holding-heart-svgrepo-com.svg'); ?>" alt="Portal Rumboa"></span>
                <span class="kicker">PORTAL RUMBOA</span>
                <strong>Tu espacio personal</strong>
                <p>Consulta tu plan y solicita asistencia desde un solo lugar.</p>
                <a class="btn-out" href="#">Entrar al portal</a>
            </article>

            <article class="channel">
                <span class="channel-ico channel-ico-circle"><img src="<?php echo esc_url(get_stylesheet_directory_uri() . '/assets/images/phone-svgrepo-com.svg'); ?>" alt="Línea de ayuda"></span>
                <span class="kicker">LÍNEA DE AYUDA · DEMO</span>
                <strong>000 000 0000</strong>
                <p>Te acompañamos por teléfono. Línea ficticia, sin servicio real.</p>
                <a class="btn-out" href="#">Llamar ahora</a>
            </article>

        </div>

    </div>

</section>

    <!-- FAQ  Preguntas frecuentes -->
    <section class="wrap faq">

    <div class="faq-intro">
        <h2>Tus dudas, sin rodeos</h2>
        <p>Conoce lo esencial antes de elegir tu seguro. Queremos que decidas con tranquilidad.</p>
    </div>

    <div class="faq-list">

    <!-- PREGUNTA 1 -->
    <div class="faq-item">
        <button class="faq-q" type="button"
            aria-expanded="false"
            aria-controls="faq-a-1"
            onclick="toggleFaq(this)">
            ¿Qué incluye el seguro de auto Rumboa?
            <span class="chev" aria-hidden="true">⌄</span>
        </button>

        <div class="faq-a" id="faq-a-1">
            Cubre daños a tu auto, responsabilidad civil y, con el plan Rumboa Plus, servicios adicionales como conductor elegido y envíos dentro de tu ciudad.
        </div>
    </div>

    <!-- PREGUNTA 2 -->
    <div class="faq-item">
        <button class="faq-q" type="button"
            aria-expanded="false"
            aria-controls="faq-a-2"
            onclick="toggleFaq(this)">
            ¿Cómo puedo cotizar mi seguro?
            <span class="chev" aria-hidden="true">⌄</span>
        </button>

        <div class="faq-a" id="faq-a-2">
            Haz clic en <a href="https://sl1nk.com/26caqbp"
   target="_blank"
   rel="noopener noreferrer">
   Cotizar mi seguro
</a>, ingresa la placa de tu auto y en pocos minutos verás los planes disponibles.
        </div>
    </div>

    <!-- PREGUNTA 3 -->
    <div class="faq-item">
        <button class="faq-q" type="button"
            aria-expanded="false"
            aria-controls="faq-a-3"
            onclick="toggleFaq(this)">
            ¿De qué depende el precio de mi plan?
            <span class="chev" aria-hidden="true">⌄</span>
        </button>

        <div class="faq-a" id="faq-a-3">
            Del modelo y el año de tu auto, la ciudad donde circulas y las coberturas que elijas.
        </div>
    </div>

    
    <!-- PREGUNTA 4 -->
    <div class="faq-item">
        <button class="faq-q" type="button"
            aria-expanded="false"
            aria-controls="faq-a-4"
            onclick="toggleFaq(this)">
            ¿Qué hago si tengo un accidente?
            <span class="chev" aria-hidden="true">⌄</span>
        </button>

        <div class="faq-a" id="faq-a-4">
           Mantén la calma, ponte a salvo y comunícate con la línea de ayuda o desde la app Rumboa para recibir orientación.
        </div>
    </div>

    <!-- PREGUNTA 5 -->
    <div class="faq-item">
        <button class="faq-q" type="button"
            aria-expanded="false"
            aria-controls="faq-a-5"
            onclick="toggleFaq(this)">
            ¿Cómo solicito un servicio de asistencia?
            <span class="chev" aria-hidden="true">⌄</span>
        </button>

        <div class="faq-a" id="faq-a-5">
           Desde la app Rumboa, el portal o la línea de ayuda, según las condiciones de tu plan.
        </div>
    </div>

    <!-- PREGUNTA 6 -->
    <div class="faq-item">
        <button class="faq-q" type="button"
            aria-expanded="false"
            aria-controls="faq-a-6"
            onclick="toggleFaq(this)">
           ¿Dónde consulto las condiciones de mi seguro?
            <span class="chev" aria-hidden="true">⌄</span>
        </button>

        <div class="faq-a" id="faq-a-6">
            En el portal Rumboa, en la sección <a href="https://www.google.com/" target="_blank" rel="noopener noreferrer">
   Mi plan
</a>, encuentras tu póliza y sus condiciones.
        </div>
    </div>

</div>
    </div>

</section>

</main>
<!-- FAQ  Preguntas frecuentes -->
<footer class="footer">© 2026 Rumboa · Marca ficticia · Contenido de muestra para una prueba de diseño web</footer>


<?php wp_footer(); ?>

</body>
</html>