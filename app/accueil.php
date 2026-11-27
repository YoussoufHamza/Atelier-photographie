<?php
$hero = PORTFOLIO['cote-silence'];
?>
<section class="hero" aria-labelledby="titre-accueil">
    <div class="hero-image"><?php portfolioImage('cote-silence', $hero, '100vw', true); ?></div>
    <div class="shell hero-layout">
        <div class="hero-content">
            <p class="eyebrow">Photographie · Portrait &amp; reportage</p>
            <h1 id="titre-accueil">Capturer l'instant,<br><em>raconter l'histoire</em></h1>
            <p class="hero-copy">Des portraits aux grandes célébrations, des images pensées pour garder l’émotion du moment.</p>
            <div class="button-row">
                <a class="button" href="galerie.php">Découvrir la galerie</a>
                <a class="button button--outline" href="reserver.php">Réserver une séance</a>
            </div>
        </div>
    </div>
    <p class="hero-credit">Photo de démonstration · <?php portfolioCredit($hero); ?></p>
</section>
<section class="shell section services" aria-labelledby="titre-services">
    <div class="section-heading">
        <div>
            <p class="eyebrow">Prestations</p>
            <h2 id="titre-services">À chaque histoire, son regard</h2>
        </div>
        <a class="text-link" href="tarifs.php">Voir les tarifs</a>
    </div>
    <div class="service-grid">
        <article>
            <h3>Portrait</h3>
            <p>En studio ou en extérieur, une séance guidée pour trouver la lumière, le geste et l’expression qui vous ressemblent.</p>
        </article>
        <article>
            <h3>Mariage</h3>
            <p>Un récit en images, des préparatifs aux temps forts, avec une attention particulière aux détails et aux moments spontanés.</p>
        </article>
        <article>
            <h3>Événement</h3>
            <p>Un reportage qui restitue l’ambiance d’une soirée, d’un concert ou d’un événement professionnel.</p>
        </article>
    </div>
</section>
<section class="selected section" aria-labelledby="titre-selection">
    <div class="shell">
        <div class="section-heading">
            <div>
                <p class="eyebrow">Portfolio de démonstration</p>
                <h2 id="titre-selection">Regards choisis</h2>
            </div>
            <a class="text-link" href="galerie.php">Explorer toute la galerie</a>
        </div>
        <div class="featured-grid">
            <?php foreach (['clair-obscur', 'promesse-soir', 'scene-vivante'] as $slug): ?>
                <?php $photo = PORTFOLIO[$slug]; ?>
                <figure class="featured-card">
                    <a href="galerie.php#photo-<?= demoHtml($slug) ?>" class="photo-frame">
                        <?php portfolioImage($slug, $photo, '(min-width: 900px) 32vw, (min-width: 580px) 45vw, 92vw'); ?>
                    </a>
                    <figcaption>
                        <span class="photo-category"><?= demoHtml(PHOTO_CATEGORIES[$photo['category']]) ?></span>
                        <h3><?= demoHtml($photo['title']) ?></h3>
                        <?php portfolioCredit($photo); ?>
                    </figcaption>
                </figure>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<section class="shell section about" aria-labelledby="titre-apropos">
    <figure class="about-image">
        <?php portfolioImage('plis-dores', PORTFOLIO['plis-dores'], '(min-width: 800px) 40vw, 92vw'); ?>
        <figcaption>Photo de démonstration · <?php portfolioCredit(PORTFOLIO['plis-dores']); ?></figcaption>
    </figure>
    <div>
        <p class="eyebrow">À propos de Sixteen Prod</p>
        <h2 id="titre-apropos">Prendre le temps de regarder</h2>
        <p>Le projet Sixteen Prod met en avant une photographie attentive aux personnes, aux lieux et à la lumière. Une même intention guide le portrait et le reportage : composer des images lisibles, vivantes et cohérentes.</p>
        <a class="text-link" href="contact.php">Parler de votre projet</a>
    </div>
</section>
<section class="booking-call" aria-labelledby="titre-reservation">
    <div class="shell booking-inner">
        <div><p class="eyebrow">Une séance en tête ?</p><h2 id="titre-reservation">Préparons votre séance</h2></div>
        <a class="button" href="reserver.php">Réserver une séance</a>
    </div>
</section>
