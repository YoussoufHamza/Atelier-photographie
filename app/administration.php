<?php
declare(strict_types=1);

const ADMIN_STATS = [
    'galerie' => ['Photographies', 'admin_galerie.php', 'SELECT visuel FROM galerie ORDER BY id DESC LIMIT 2'],
    'reservations' => ['Réservations', 'admin_activite.php?vue=reservations', 'SELECT pseudo, prestation, jour FROM reservations ORDER BY id DESC LIMIT 2'],
    'contacts' => ['Messages', 'admin_activite.php?vue=contacts', 'SELECT pseudo, sujet FROM contacts ORDER BY id DESC LIMIT 2'],
    'avis' => ['Avis', 'admin_activite.php?vue=avis', 'SELECT pseudo, prestation, note FROM avis ORDER BY id DESC LIMIT 2'],
];

function demoAdminData(string $page): array
{
    if ($page === 'admin_galerie') {
        return demoRows('SELECT id, visuel FROM galerie ORDER BY id');
    }
    if ($page === 'admin_tarifs') {
        return demoRows('SELECT id, pack, prix FROM tarifs ORDER BY id');
    }
    if ($page === 'admin_activite') {
        $queries = [
            'reservations' => 'SELECT pseudo, prestation, jour, pack, prix_mad FROM reservations ORDER BY id DESC LIMIT 50',
            'contacts' => 'SELECT pseudo, sujet, message FROM contacts ORDER BY id DESC LIMIT 50',
            'avis' => 'SELECT pseudo, prestation, note, commentaire FROM avis ORDER BY id DESC LIMIT 50',
        ];
        $view = $_GET['vue'] ?? '';
        if (!is_string($view) || !isset($queries[$view])) {
            $view = 'reservations';
        }
        return ['view' => $view, 'entries' => demoRows($queries[$view])];
    }
    $counts = [];
    $recent = [];
    foreach (ADMIN_STATS as $table => [$label, $url, $query]) {
        $counts[$table] = (int) demoRows('SELECT COUNT(*) AS total FROM ' . $table)[0]['total'];
        $recent[$table] = demoRows($query);
    }
    return ['counts' => $counts, 'recent' => $recent];
}

function demoAdminDate(string $day): string
{
    return implode('/', array_reverse(explode('-', $day)));
}

function demoRecentLabel(string $group, array $row): string
{
    return match ($group) {
        'galerie' => PORTFOLIO[$row['visuel']]['title'] ?? 'Référence retirée',
        'reservations' => $row['prestation'] . ' · ' . demoAdminDate($row['jour']),
        'contacts' => $row['sujet'],
        'avis' => ($row['prestation'] ?? 'Séance') . ' · ' . (int) $row['note'] . '/5',
    };
}
