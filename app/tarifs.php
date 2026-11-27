<?php $prices = demoPrices($rows); ?>
<section class="collection-intro" aria-labelledby="tarifs-titre">
    <p class="eyebrow">Prestations photographiques</p>
    <h1 id="tarifs-titre">Un pack pour votre histoire</h1>
    <p>Trois formats pour un portrait, une séance plus complète ou un reportage. Les prix sont fictifs et exprimés en dirhams marocains (MAD).</p>
</section>
<div class="price-grid">
    <?php foreach (PACKS as $key => [$name, $description]): ?>
        <?php $featured = $key === 'premium'; ?>
        <article class="price-plan<?= $featured ? ' price-plan--featured' : '' ?>" aria-labelledby="pack-<?= demoHtml($key) ?>">
            <div class="price-plan__header">
                <h2 id="pack-<?= demoHtml($key) ?>"><?= demoHtml($name) ?></h2>
                <?php if ($featured): ?><p class="eyebrow">Pack recommandé</p><?php endif; ?>
            </div>
            <p class="price-amount"><?= isset($prices[$key]) ? demoHtml(demoMoney($prices[$key])) : 'Indisponible' ?></p>
            <p class="price-description"><?= demoHtml($description) ?></p>
            <ul class="price-inclusions">
                <?php foreach (PRESTATIONS_PACKS[$key] as $item): ?><li><?= demoHtml($item) ?></li><?php endforeach; ?>
            </ul>
            <?php if (isset($prices[$key])): ?>
                <a class="button<?= $featured ? '' : ' button--line' ?>" href="reserver.php?pack=<?= demoHtml($key) ?>"><?php
                    echo 'Réserver le pack ', demoHtml($name);
                ?></a>
            <?php endif; ?>
        </article>
    <?php endforeach; ?>
</div>
<p class="collection-note">Les réservations effectuent uniquement des essais dans la démonstration.</p>
