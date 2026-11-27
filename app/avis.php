<section class="collection-intro" aria-labelledby="avis-titre">
    <p class="eyebrow">Témoignages de démonstration</p>
    <h1 id="avis-titre">Les regards de nos clients fictifs</h1>
    <p>Ces exemples illustrent la présentation des avis. Les noms et les commentaires ont été créés pour la démonstration.</p>
</section>
<div class="review-grid">
    <?php foreach ($rows as $review): ?>
        <article class="review-card">
            <div class="review-identity">
                <span class="review-avatar" aria-hidden="true"></span>
                <div>
                    <h2><?= demoHtml($review['pseudo']) ?></h2>
                    <p class="photo-category"><?= demoHtml($review['prestation'] ?? 'Exemple de séance') ?></p>
                </div>
            </div>
            <?php demoStars((int) $review['note']); ?>
            <blockquote><?= demoHtml($review['commentaire']) ?></blockquote>
            <p class="review-disclosure">Avis fictif</p>
        </article>
    <?php endforeach; ?>
</div>
<section class="form-feature" aria-labelledby="avis-formulaire">
    <div class="form-intro">
        <p class="eyebrow">Participer à la démonstration</p>
        <h2 id="avis-formulaire">Déposer un avis</h2>
        <p>Sélectionne un profil et un commentaire fictifs. Ton essai est enregistré dans la base de démonstration.</p>
    </div>
    <form class="form-panel" method="post">
        <?php demoFields('review'); ?>
        <div class="form-grid">
            <label>Pseudo fictif <select name="alias" required><?php demoOptions(array_column(AVIS_EXEMPLES, 0), demoPost('alias')); ?></select></label>
            <label>Prestation <select name="prestation" required><?php demoOptions(PRESTATIONS, demoPost('prestation')); ?></select></label>
        </div>
        <fieldset class="rating-field">
            <legend>Ta note</legend>
            <div class="rating-choices">
                <?php for ($rating = 1; $rating <= 5; $rating++): ?>
                    <label><input type="radio" name="note" value="<?= $rating ?>" required<?= (demoPost('note') ?: '5') === (string) $rating ? ' checked' : '' ?>><span><?= $rating ?> <span aria-hidden="true">★</span><span class="sr-only"> sur 5</span></span></label>
                <?php endfor; ?>
            </div>
        </fieldset>
        <label>Exemple de commentaire <select name="message" required><?php demoOptions(array_column(AVIS_EXEMPLES, 3), demoPost('message')); ?></select></label>
        <button class="button" type="submit">Enregistrer l’avis fictif</button>
    </form>
</section>
