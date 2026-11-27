<?php
declare(strict_types=1);

const PRIX_DEMONSTRATION = ['essentiel' => 750, 'premium' => 1450, 'evenement' => 2900];
const PRESTATIONS_PACKS = [
    'essentiel' => ['Entretien de préparation', 'Séance d’environ une heure', '10 images retouchées en haute définition', 'Galerie numérique privée'],
    'premium' => ['Préparation et choix d’un lieu', 'Séance jusqu’à deux heures', '25 images retouchées en haute définition', 'Galerie numérique privée et sélection pour tirage'],
    'evenement' => ['Repérage et échange sur le déroulé', 'Reportage jusqu’à quatre heures', 'Sélection d’images retouchées', 'Galerie privée à partager avec les invités'],
];
const AVIS_EXEMPLES = [
    ['Nora Démo', 'Portrait', 5, 'Dès les premières minutes, les indications m’ont mise à l’aise. Les portraits gardent des expressions naturelles et une lumière douce.'],
    ['Samir Démo', 'Mariage', 5, 'La sélection revient autant sur les petits gestes que sur la cérémonie. En parcourant les images, on retrouve vraiment le rythme de la journée.'],
    ['Lina Démo', 'Événement', 4, 'Le reportage restitue bien l’ambiance, même dans une salle sombre. J’ai surtout apprécié de retrouver des moments que je n’avais pas vus.'],
    ['Noé Démo', 'Paysage', 5, 'Les variations de lumière donnent du relief à la série. La composition laisse de la place au paysage et invite à regarder chaque détail.'],
    ['Inès Démo', 'Création artistique', 5, 'La préparation nous a permis de préciser le rendu. Le travail sur les ombres et les matières donne à la série une vraie cohérence.'],
    ['Adam Démo', 'Portrait', 4, 'Le choix des images était simple et la retouche a gardé la texture naturelle. J’aurais aimé essayer un décor supplémentaire, mais la série est réussie.'],
];

function demoMoney(int $price): string
{
    return number_format($price, 0, ',', "\u{202F}") . ' MAD';
}

function demoPrices(array $rows): array
{
    $prices = [];
    foreach ($rows as $row) {
        if (isset(PACKS[$row['pack']])) {
            $prices[$row['pack']] = (int) $row['prix'];
        }
    }
    return $prices;
}

function demoBookingDate(string $date): string
{
    if (!preg_match('/^(\d{4})-(\d{2})-(\d{2})$/D', $date, $parts)
        || !checkdate((int) $parts[2], (int) $parts[3], (int) $parts[1])
        || $date < date('Y-m-d')) {
        throw new InvalidArgumentException('Choisis une date valide, à partir d’aujourd’hui.');
    }
    return $date;
}

function demoBookingPost(string $action): string
{
    if ($action === 'booking_review') {
        unset($_SESSION['booking_draft']);
        $form = [
            'alias' => demoChoice('alias', ALIAS_DEMO),
            'prestation' => demoChoice('prestation', PRESTATIONS),
            'pack' => demoChoice('pack', PACKS),
            'date' => demoBookingDate(demoPost('date')),
        ];
        $_SESSION['booking_form'] = $form;
        $prices = demoPrices(demoRows('SELECT pack, prix FROM tarifs ORDER BY id'));
        if (!isset($prices[$form['pack']])) {
            unset($_SESSION['booking_draft']);
            throw new InvalidArgumentException('Ce pack est indisponible. Choisis un autre pack.');
        }
        $_SESSION['booking_draft'] = $form + ['prix' => $prices[$form['pack']]];
        return 'Vérifie les informations avant de confirmer ta réservation.';
    }
    if ($action !== 'booking_edit' && $action !== 'booking_confirm') {
        throw new InvalidArgumentException('Action inconnue.');
    }
    $draft = $_SESSION['booking_draft'] ?? null;
    if (!is_array($draft)) {
        throw new InvalidArgumentException('Prépare d’abord un récapitulatif de réservation.');
    }
    if ($action === 'booking_edit') {
        unset($_SESSION['booking_draft']);
        return 'Tu peux modifier ta réservation avant de la confirmer.';
    }

    try {
        $date = demoBookingDate($draft['date']);
    } catch (InvalidArgumentException $failure) {
        unset($_SESSION['booking_draft']);
        throw $failure;
    }
    $statement = demoStatement(
        'INSERT INTO reservations (pseudo, prestation, jour, pack, prix_mad)
         SELECT ?, ?, ?, pack, prix FROM tarifs WHERE pack = ? AND prix = ?',
        [ALIAS_DEMO[$draft['alias']], PRESTATIONS[$draft['prestation']], $date, $draft['pack'], $draft['prix']]
    );
    $inserted = $statement->affected_rows;
    $statement->close();
    if ($inserted !== 1) {
        $prices = demoPrices(demoRows('SELECT pack, prix FROM tarifs ORDER BY id'));
        if (!isset($prices[$draft['pack']])) {
            unset($_SESSION['booking_draft']);
            throw new InvalidArgumentException('Le pack n’est plus disponible. Choisis un autre pack.');
        }
        $_SESSION['booking_draft']['prix'] = $prices[$draft['pack']];
        return 'Le tarif a changé. Vérifie le nouveau montant avant de confirmer.';
    }
    unset($_SESSION['booking_draft'], $_SESSION['booking_form']);
    return 'Réservation de démonstration confirmée et enregistrée. Aucune notification n’a été envoyée.';
}

function demoStars(int $note): void
{
    $note = max(1, min(5, $note));
    ?>
    <span class="review-stars" role="img" aria-label="<?= demoHtml($note) ?> étoiles sur 5">
        <span aria-hidden="true"><?= str_repeat('★', $note) ?><span><?= str_repeat('☆', 5 - $note) ?></span></span>
    </span>
    <?php
}
