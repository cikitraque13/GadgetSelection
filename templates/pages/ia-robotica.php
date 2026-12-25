<section class="landing-scenario is-neutral" data-ga-world-view data-world-id="ia-robotica">
    <div class="container">
        <nav class="breadcrumbs" aria-label="Migas de pan">
            <a href="/">Inicio</a>
            <span>›</span>
            <strong>IA y Robótica</strong>
        </nav>
        <h1>IA y Robótica</h1>
        <p class="aeo-answer"><?php echo htmlspecialchars(Aeo::ensureAnswer(Aeo::worldAnswer('ia-robotica', 'IA y Robótica', 'Robots, hogar inteligente, drones y tecnología útil para convivir, crear y automatizar con más criterio.', 3)), ENT_QUOTES, 'UTF-8'); ?></p>
        <?php require __DIR__ . '/../blocks/aeo-updated.php'; ?>
        <section class="landing-hero ia-robotica-hero" aria-label="IA y Robótica">
            <img class="ia-robotica-hero__image" src="/public/assets/images/ia-robotica/hero-indice.jpg" alt="IA y Robótica: tecnología inteligente para la vida diaria" fetchpriority="high" <?php echo SeoSupport::imgAttrs('/public/assets/images/ia-robotica/hero-indice.jpg'); ?>>
        </section>

        <section id="world-index" class="landing-grid-block" aria-label="Entradas de IA y Robótica" data-ga-nav-scope data-ga-nav-area="world" data-ga-nav-group="world_index" data-ga-nav-destination-type="need" data-ga-nav-world-id="ia-robotica">
            <div class="landing-grid-block__head">
                <p class="landing-section-kicker">Tres entradas</p>
                <h2>Elige cómo quieres convivir con la nueva tecnología</h2>
            </div>

            <div class="landing-grid ia-robotica-grid">
                <article class="landing-entry-card entry-generic-1">
                    <div class="landing-entry-card__visual">
                        <img class="landing-entry-card__img" src="/public/assets/images/ia-robotica/hogar-activo.jpg" alt="Hogar inteligente" loading="lazy" <?php echo SeoSupport::imgAttrs('/public/assets/images/ia-robotica/hogar-activo.jpg'); ?>>
                        <div class="landing-entry-card__visual-overlay"></div>
                        <div class="landing-entry-card__badge">Hogar inteligente</div>
                    </div>
                    <div class="landing-entry-card__body">
                        <h3>Hogar inteligente</h3>
                        <p>Robots y sistemas inteligentes para limpiar, mantener y automatizar tareas del hogar y el exterior.</p>
                        <a class="landing-link landing-link--subtle" href="/hogar-activo">Abrir esta entrada</a>
                    </div>
                </article>

                <article class="landing-entry-card entry-generic-2">
                    <div class="landing-entry-card__visual">
                        <img class="landing-entry-card__img" src="/public/assets/images/ia-robotica/robotica-util.png" alt="Robótica útil" loading="lazy" <?php echo SeoSupport::imgAttrs('/public/assets/images/ia-robotica/robotica-util.png'); ?>>
                        <div class="landing-entry-card__visual-overlay"></div>
                        <div class="landing-entry-card__badge">Robótica útil</div>
                    </div>
                    <div class="landing-entry-card__body">
                        <h3>Robótica útil</h3>
                        <p>Robots para asistir, aprender, interactuar y acercar la nueva generación de máquinas inteligentes a la vida diaria.</p>
                        <a class="landing-link landing-link--subtle" href="/robotica-util">Abrir esta entrada</a>
                    </div>
                </article>

                <article class="landing-entry-card entry-generic-3">
                    <div class="landing-entry-card__visual">
                        <img class="landing-entry-card__img" src="/public/assets/images/ia-robotica/drones-y-makers.jpg" alt="Drones y makers" loading="lazy" <?php echo SeoSupport::imgAttrs('/public/assets/images/ia-robotica/drones-y-makers.jpg'); ?>>
                        <div class="landing-entry-card__visual-overlay"></div>
                        <div class="landing-entry-card__badge">Drones y makers</div>
                    </div>
                    <div class="landing-entry-card__body">
                        <h3>Drones y makers</h3>
                        <p>Drones, impresión 3D, robótica programable y herramientas para explorar, crear y experimentar.</p>
                        <a class="landing-link landing-link--subtle" href="/drones-y-makers">Abrir esta entrada</a>
                    </div>
                </article>
            </div>
        </section>
    </div>
</section>