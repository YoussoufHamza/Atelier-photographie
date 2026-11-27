<?php
$prices = demoPrices($rows);
$requestedPack = is_string($_GET['pack'] ?? null) && isset($prices[$_GET['pack']]) ? $_GET['pack'] : '';
$draft = $requestedPack === '' ? ($_SESSION['booking_draft'] ?? null) : null;
$booking = $_SESSION['booking_form'] ?? [];
foreach (['alias', 'prestation', 'pack', 'date'] as $field) {
    if (array_key_exists($field, $_POST)) {
        $booking[$field] = demoPost($field);
    }
}
$selectedPack = array_key_exists('pack', $_POST) ? $booking['pack'] : ($requestedPack ?: ($booking['pack'] ?? ''));
?>
<section class="collection-intro" aria-labelledby="reservation-titre">
    <p class="eyebrow">Réservation de démonstration</p>
    <h1 id="reservation-titre">Préparons votre séance</h1>
    <p>Choisis la prestation, le pack et la date souhaités. Le récapitulatif est soumis à ta confirmation avant tout enregistrement.</p>
</section>
<?php if (is_array($draft)): ?>
    <section class="booking-review" aria-labelledby="booking-review-title">
        <p class="eyebrow">Étape 2 sur 2</p>
        <h2 id="booking-review-title">Récapitulatif de la réservation</h2>
        <dl class="booking-summary">
            <div><dt>Profil fictif</dt><dd><?= demoHtml(ALIAS_DEMO[$draft['alias']]) ?></dd></div>
            <div><dt>Prestation</dt><dd><?= demoHtml(PRESTATIONS[$draft['prestation']]) ?></dd></div>
            <div><dt>Pack</dt><dd><?= demoHtml(PACKS[$draft['pack']][0]) ?></dd></div>
            <div><dt>Date</dt><dd><time datetime="<?= demoHtml($draft['date']) ?>"><?= demoHtml(implode('/', array_reverse(explode('-', $draft['date'])))) ?></time></dd></div>
            <div><dt>Tarif fictif</dt><dd><?= demoHtml(demoMoney($draft['prix'])) ?></dd></div>
        </dl>
        <div class="button-row booking-actions">
            <form method="post">
                <?php demoFields('booking_confirm'); ?>
                <button class="button" type="submit">Confirmer la réservation fictive</button>
            </form>
            <form method="post">
                <?php demoFields('booking_edit'); ?>
                <button class="button button--line" type="submit">Modifier mes choix</button>
            </form>
        </div>
    </section>
<?php else: ?>
    <div class="form-feature booking-layout">
        <form class="form-panel" method="post" data-booking-form aria-labelledby="reserver-formulaire">
            <?php demoFields('booking_review'); ?>
            <p class="eyebrow">Étape 1 sur 2</p>
            <h2 id="reserver-formulaire">Votre séance</h2>
            <div class="form-grid">
                <label>Profil fictif <select name="alias" required><?php demoOptions(ALIAS_DEMO, $booking['alias'] ?? ''); ?></select></label>
                <label>Prestation <select name="prestation" required data-booking-service>
                    <option value="">Choisir une prestation</option>
                    <?php demoOptions(PRESTATIONS, $booking['prestation'] ?? ''); ?>
                </select></label>
                <label>Pack <select name="pack" required data-booking-pack>
                    <option value="">Choisir un pack</option>
                    <?php foreach ($prices as $key => $price): ?>
                        <option value="<?= demoHtml($key) ?>" data-pack-name="<?= demoHtml(PACKS[$key][0]) ?>" data-pack-price="<?= demoHtml(demoMoney($price)) ?>"<?= $key === $selectedPack ? ' selected' : '' ?>><?= demoHtml(PACKS[$key][0] . ' · ' . demoMoney($price)) ?></option>
                    <?php endforeach; ?>
                </select></label>
                <label>Date souhaitée <input type="date" name="date" max="9999-12-31" min="<?= demoHtml(date('Y-m-d')) ?>" value="<?= demoHtml($booking['date'] ?? '') ?>" required data-booking-date></label>
            </div>
            <?php if ($prices): ?>
                <button class="button" type="submit">Voir le récapitulatif</button>
            <?php else: ?>
                <p role="status">Aucun pack n’est disponible pour le moment.</p>
            <?php endif; ?>
        </form>
        <aside class="booking-preview" aria-labelledby="apercu-reservation">
            <p class="eyebrow">Aperçu</p>
            <h2 id="apercu-reservation">Votre sélection</h2>
            <dl data-booking-preview aria-live="polite">
                <div><dt>Prestation</dt><dd data-preview-service>À choisir</dd></div>
                <div><dt>Pack</dt><dd data-preview-pack><?= demoHtml(isset($prices[$selectedPack]) ? PACKS[$selectedPack][0] : 'À choisir') ?></dd></div>
                <div><dt>Date</dt><dd data-preview-date>À choisir</dd></div>
                <div><dt>Tarif fictif</dt><dd data-preview-price><?= demoHtml(isset($prices[$selectedPack]) ? demoMoney($prices[$selectedPack]) : 'À déterminer') ?></dd></div>
            </dl>
            <p>Aucun paiement ni envoi de notification n’est prévu dans cette démonstration.</p>
        </aside>
    </div>
<?php endif; ?>
