<?php
$slides = [
    [
        'title' => 'Dolor y ergonomia',
        'support' => 'Alivio y correccion para reducir tension y mejorar postura.',
        'cta' => 'Corrige',
        'image' => '/public/assets/images/carousel/dolor-ergonomia.webp',
        'image_mobile' => '/public/assets/images/carousel/dolor-ergonomia.webp',
        'href' => '/dolor-ergonomia',
    ],
    [
        'title' => 'Outdoor y supervivencia',
        'support' => 'Preparacion real para luz, agua, energia y emergencias fuera de casa.',
        'cta' => 'Explora',
        'image' => '/public/assets/images/carousel/outdoor-supervivencia.webp',
        'image_mobile' => '/public/assets/images/carousel/outdoor-supervivencia.webp',
        'href' => '/outdoor-supervivencia',
    ],
    [
        'title' => 'Viaje y<br>tecnologia',
        'support' => 'Orden, seguridad y movilidad para viajar con menos friccion.',
        'cta' => 'Organiza',
        'image' => '/public/assets/images/carousel/viaje-tecnologia.webp',
        'image_mobile' => '/public/assets/images/carousel/viaje-tecnologia.webp',
        'href' => '/viaje-tecnologia',
    ],
    [
        'title' => 'Entrenamiento y recuperacion',
        'support' => 'Rendimiento y descarga para activar, recuperar y sostener el ritmo.',
        'cta' => 'Entrena',
        'image' => '/public/assets/images/carousel/entrenamiento-recuperacion.webp',
        'image_mobile' => '/public/assets/images/carousel/entrenamiento-recuperacion.webp',
        'href' => '/entrenamiento-recuperacion',
    ],
    [
        'title' => 'Energia y autonomia',
        'support' => 'Autonomia real para camper, caravana y vida fuera de casa.',
        'cta' => 'Equipa',
        'image' => '/public/assets/images/carousel/energia-autonomia.webp',
        'image_mobile' => '/public/assets/images/carousel/energia-autonomia.webp',
        'href' => '/energia-autonomia',
    ],
    [
        'title' => '',
        'support' => '',
        'cta' => 'Descubre',
        'image' => '/public/assets/images/ia-robotica/IA-y-robotica-hero.webp',
        'image_mobile' => '/public/assets/images/ia-robotica/IA-y-robotica-hero-mobile.webp',
        'image_fallback' => '/public/assets/images/ia-robotica/IA-y-robotica-hero.jpg',
        'href' => '/ia-robotica',
    ],
];
?>

<section class="home-carousel" data-ga-nav-scope data-ga-nav-area="home" data-ga-nav-group="carousel" data-ga-nav-destination-type="world">
    <div class="container">
        <div class="carousel-shell" id="homeCarousel">
            <?php foreach ($slides as $index => $slide): ?>
                <?php
                $isActive = $index === 0;
                $bg = $isActive ? "background-image: url('" . htmlspecialchars($slide['image'], ENT_QUOTES, 'UTF-8') . "');" : '';
                ?>
                <article
                    class="carousel-slide<?= $isActive ? ' is-active' : '' ?><?= $slide['href'] === '/ia-robotica' ? ' carousel-slide--ia-robotica' : '' ?><?= $slide['href'] === '/dolor-ergonomia' ? ' carousel-slide--dolor-ergonomia' : '' ?><?= $slide['href'] === '/energia-autonomia' ? ' carousel-slide--energia-autonomia' : '' ?>"
                    style="<?= $bg ?>"
                    data-bg="<?= htmlspecialchars($slide['image'], ENT_QUOTES, 'UTF-8') ?>"
                    data-bg-mobile="<?= htmlspecialchars($slide['image_mobile'], ENT_QUOTES, 'UTF-8') ?>"
                    <?php if (!empty($slide['image_fallback'])): ?>
                    data-bg-fallback="<?= htmlspecialchars($slide['image_fallback'], ENT_QUOTES, 'UTF-8') ?>"
                    <?php endif; ?>
                    aria-hidden="<?= $isActive ? 'false' : 'true' ?>"
                >
                    <div class="carousel-overlay"></div>
                    <div class="carousel-content">
                        <?php if ($slide['title'] !== ''): ?>
                            <h2><?= $slide['title'] ?></h2>
                        <?php endif; ?>
                        <?php if ($slide['support'] !== ''): ?>
                            <p class="carousel-support"><?= htmlspecialchars($slide['support'], ENT_QUOTES, 'UTF-8') ?></p>
                        <?php endif; ?>
                        <a href="<?= htmlspecialchars($slide['href'], ENT_QUOTES, 'UTF-8') ?>" class="carousel-cta">
                            <?= htmlspecialchars($slide['cta'], ENT_QUOTES, 'UTF-8') ?>
                        </a>
                    </div>
                </article>
            <?php endforeach; ?>

            <div class="carousel-dots" id="homeCarouselDots">
                <?php foreach ($slides as $index => $slide): ?>
                    <button class="carousel-dot<?= $index === 0 ? ' is-active' : '' ?>" data-index="<?= $index ?>" aria-label="Ir al slide <?= $index + 1 ?>"></button>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<script>
(function () {
    const root = document.getElementById('homeCarousel');
    if (!root) return;

    const slides = Array.from(root.querySelectorAll('.carousel-slide'));
    const dots = Array.from(document.querySelectorAll('#homeCarouselDots .carousel-dot'));
    const mobileQuery = window.matchMedia('(max-width: 640px)');

    let current = 0;
    let timer = null;

    function slideImage(slide) {
        if (mobileQuery.matches && slide.dataset.bgMobile) {
            return slide.dataset.bgMobile;
        }
        return slide.dataset.bg || '';
    }

    function applyBackground(slide) {
        const image = slideImage(slide);
        if (!image) return;
        slide.style.backgroundImage = "url('" + image + "')";
        slide.dataset.bgLoaded = '1';
    }

    function showSlide(index) {
        slides.forEach((slide, i) => {
            const active = i === index;
            if (active) applyBackground(slide);
            slide.classList.toggle('is-active', active);
            slide.setAttribute('aria-hidden', active ? 'false' : 'true');
        });

        const next = slides[(index + 1) % slides.length];
        if (next && next.dataset.bgLoaded !== '1') {
            const preload = new Image();
            preload.src = slideImage(next);
        }

        dots.forEach((dot, i) => {
            dot.classList.toggle('is-active', i === index);
        });

        current = index;
    }

    function nextSlide() {
        showSlide((current + 1) % slides.length);
    }

    function startAuto() {
        stopAuto();
        timer = setInterval(nextSlide, 4800);
    }

    function stopAuto() {
        if (timer) clearInterval(timer);
        timer = null;
    }

    dots.forEach((dot) => {
        dot.addEventListener('click', function () {
            showSlide(parseInt(this.dataset.index, 10));
            startAuto();
        });
    });

    root.addEventListener('mouseenter', stopAuto);
    root.addEventListener('mouseleave', startAuto);

    if (mobileQuery.addEventListener) {
        mobileQuery.addEventListener('change', function () {
            slides.forEach((slide) => {
                if (slide.dataset.bgLoaded === '1') applyBackground(slide);
            });
        });
    }

    showSlide(0);
    startAuto();
})();
</script>
