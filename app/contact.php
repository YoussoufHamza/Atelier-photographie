<section class="collection-intro" aria-labelledby="contact-titre">
    <p class="eyebrow">Contact</p>
    <h1 id="contact-titre">Parlons de votre projet</h1>
    <p>Un projet de portrait, un mariage ou un événement à venir ? Essaie le parcours de prise de contact avec des informations fictives.</p>
</section>
<div class="form-feature contact-layout">
    <aside class="contact-details" aria-labelledby="coordonnees">
        <p class="eyebrow">Démonstration locale</p>
        <h2 id="coordonnees">Coordonnées fictives</h2>
        <dl>
            <div><dt>Studio</dt><dd>Studio de démonstration · Casablanca, Maroc</dd></div>
            <div><dt>Courriel</dt><dd>contact@sixteen-prod.example</dd></div>
            <div><dt>Téléphone</dt><dd>Numéro non attribué pour cette démo</dd></div>
        </dl>
        <p>Les messages sont conservés dans la base de démonstration. Aucun courriel n’est envoyé.</p>
    </aside>
    <form class="form-panel" method="post" aria-labelledby="contact-formulaire">
        <?php demoFields('contact'); ?>
        <h2 id="contact-formulaire">Votre message</h2>
        <div class="form-grid">
            <label>Pseudo fictif <select name="alias" required><?php demoOptions(ALIAS_DEMO, demoPost('alias')); ?></select></label>
            <label>Sujet <select name="sujet" required><?php demoOptions(SUJETS_DEMO, demoPost('sujet')); ?></select></label>
        </div>
        <label>Exemple de message <select name="message" required><?php demoOptions(MESSAGES_DEMO, demoPost('message')); ?></select></label>
        <button class="button" type="submit">Enregistrer le message fictif</button>
    </form>
</div>
