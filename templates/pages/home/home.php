<?php
$homeAnswer = Aeo::ensureAnswer(Aeo::homeAnswer());
?>
<section class="home-aeo">
    <div class="container">
        <h1>Gadgets seleccionados para escenarios reales</h1>
        <p class="aeo-answer"><?= htmlspecialchars($homeAnswer, ENT_QUOTES, 'UTF-8') ?></p>
        <?php require __DIR__ . '/../../blocks/aeo-updated.php'; ?>
    </div>
</section>
<?php require __DIR__ . '/../../blocks/home/carousel.php'; ?>
<?php require __DIR__ . '/../../blocks/home/authority.php'; ?>
<?php require __DIR__ . '/../../blocks/home/cta.php'; ?>
