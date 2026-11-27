<h1>Crédits photographiques</h1>
<p>Ces images constituent une sélection de démonstration. Les photographes crédités en sont les auteurs. Les fichiers locaux ont été redimensionnés et convertis en WebP.</p>
<p>Sources consultées le 26 novembre 2026. Chaque fiche d’origine indique que le téléchargement est gratuit sous la <a href="<?= demoHtml(PHOTO_LICENSE) ?>">licence Pexels</a>.</p>
<ul class="credits-list">
    <?php foreach (PORTFOLIO as $photo): ?>
        <li><strong><?= demoHtml($photo['title']) ?></strong> · <?= demoHtml(PHOTO_CATEGORIES[$photo['category']]) ?> · <?php portfolioCredit($photo); ?></li>
    <?php endforeach; ?>
</ul>
<h2>Typographies</h2>
<p>Inter et Playfair Display sont hébergées localement avec leurs notices <a href="assets/fonts/OFL-inter.txt">Inter</a> et <a href="assets/fonts/OFL-playfairdisplay.txt">Playfair Display</a>.</p>
