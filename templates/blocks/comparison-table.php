<?php
$gadgets = is_array($gadgets ?? null) ? $gadgets : [];
if ($gadgets === []) {
    return;
}
?>
<section class="need-compare" aria-labelledby="need-compare-title">
    <div class="section-heading">
        <p class="eyebrow">Comparativa visible</p>
        <h2 id="need-compare-title">Tabla comparativa</h2>
        <p>Producto, mejor uso, especificaciones ya publicadas en cada ficha y puntuación editorial.</p>
    </div>
    <div class="need-compare__scroll">
        <table class="need-compare__table">
            <thead>
                <tr>
                    <th scope="col">Producto</th>
                    <th scope="col">Mejor para</th>
                    <th scope="col">Especificaciones clave</th>
                    <th scope="col">Puntuación editorial</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($gadgets as $gadget): ?>
                    <?php
                    $gadgetId = (string)($gadget['id'] ?? '');
                    $gadgetTitle = (string)($gadget['title'] ?? 'Gadget');
                    $bestFor = (string)($gadget['best_for'] ?? '');
                    $summary = (string)($gadget['summary'] ?? '');
                    $score = isset($gadget['score']) ? (string)$gadget['score'] : '';
                    ?>
                    <tr>
                        <th scope="row">
                            <?php if ($gadgetId !== ''): ?>
                                <a href="#<?= htmlspecialchars($gadgetId, ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($gadgetTitle, ENT_QUOTES, 'UTF-8') ?></a>
                            <?php else: ?>
                                <?= htmlspecialchars($gadgetTitle, ENT_QUOTES, 'UTF-8') ?>
                            <?php endif; ?>
                        </th>
                        <td><?= htmlspecialchars($bestFor !== '' ? $bestFor : '—', ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($summary !== '' ? $summary : '—', ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= $score !== '' ? htmlspecialchars($score, ENT_QUOTES, 'UTF-8') . '/10' : '—' ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
