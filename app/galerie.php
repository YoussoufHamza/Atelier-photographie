<?php
$shown = array_intersect_key(PORTFOLIO, array_flip(array_column($rows, 'visuel')));
?>
<section class="gallery-intro">
    <div class="shell">
        <p class="eyebrow">Portfolio de démonstration</p>
        <h1>La galerie</h1>
        <p>Du portrait au paysage, une sélection qui explore la lumière, le mouvement et la composition. Les photographies illustrent la démonstration et sont créditées à leurs auteurs.</p>
    </div>
</section>
<section class="shell gallery-body" aria-label="Sélection de photographies" data-gallery>
    <div class="gallery-toolbar" data-filters hidden>
        <div class="gallery-filters" role="group" aria-label="Filtrer par catégorie">
            <button type="button" data-category="all" aria-pressed="true">Toutes</button>
            <?php foreach (PHOTO_CATEGORIES as $key => $label): ?>
                <button type="button" data-category="<?= demoHtml($key) ?>" aria-pressed="false"><?= demoHtml($label) ?></button>
            <?php endforeach; ?>
        </div>
        <p class="gallery-count" data-gallery-count role="status"></p>
    </div>
    <p class="empty-gallery" data-gallery-empty<?= $shown ? ' hidden' : '' ?>>Aucune photographie dans cette catégorie.</p>
    <div class="masonry" data-gallery-items>
        <?php foreach ($shown as $slug => $photo): ?>
            <figure class="photo-card" id="photo-<?= demoHtml($slug) ?>" data-photo-category="<?= demoHtml($photo['category']) ?>">
                <?php if (portfolioHasPhoto($slug)): ?>
                <a class="photo-frame" href="<?= demoHtml(photoAsset($slug, 'large')) ?>"
                   data-photo data-title="<?= demoHtml($photo['title']) ?>" data-alt="<?= demoHtml($photo['alt']) ?>"
                   data-author="<?= demoHtml($photo['author']) ?>" data-source="<?= demoHtml($photo['source']) ?>">
                    <?php portfolioImage($slug, $photo, '(min-width: 1000px) 33vw, (min-width: 560px) 47vw, 92vw'); ?>
                    <span class="photo-zoom" aria-hidden="true">+</span>
                </a>
                <?php else: ?>
                    <div class="photo-frame"><?php portfolioImage($slug, $photo, '100vw'); ?></div>
                <?php endif; ?>
                <figcaption>
                    <span class="photo-category"><?= demoHtml(PHOTO_CATEGORIES[$photo['category']]) ?></span>
                    <h2><?= demoHtml($photo['title']) ?></h2>
                    <?php portfolioCredit($photo); ?>
                </figcaption>
            </figure>
        <?php endforeach; ?>
    </div>
    <dialog class="lightbox" aria-labelledby="lightbox-title" data-lightbox>
        <div class="lightbox-panel">
            <div class="lightbox-top">
                <span>Photographie de démonstration</span>
                <button class="lightbox-button" type="button" data-close aria-label="Fermer l’agrandissement">×</button>
            </div>
            <div class="lightbox-stage">
                <button class="lightbox-button lightbox-prev" type="button" data-prev aria-label="Photographie précédente">‹</button>
                <img data-large alt="">
                <button class="lightbox-button lightbox-next" type="button" data-next aria-label="Photographie suivante">›</button>
            </div>
            <div class="lightbox-info" aria-live="polite">
                <div><h2 id="lightbox-title" data-title></h2><a data-credit></a></div>
                <span data-position></span>
            </div>
        </div>
    </dialog>
</section>
