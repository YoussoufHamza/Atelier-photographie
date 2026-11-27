<?php
declare(strict_types=1);

require_once __DIR__ . '/bootstrap.php';
require_once __DIR__ . '/layout.php';
require_once __DIR__ . '/administration.php';
require_once __DIR__ . '/admin-auth.php';

function demoContribution(string $page, string $action): string
{
    if ($page === 'avis' && $action === 'review') {
        $aliases = array_column(AVIS_EXEMPLES, 0);
        $messages = array_column(AVIS_EXEMPLES, 3);
        $alias = $aliases[demoChoice('alias', $aliases)];
        $service = PRESTATIONS[demoChoice('prestation', PRESTATIONS)];
        $note = demoInt('note', 1, 5);
        $message = $messages[demoChoice('message', $messages)];
        demoWrite('INSERT INTO avis (pseudo, prestation, note, commentaire) VALUES (?, ?, ?, ?)', [$alias, $service, $note, $message]);
        return 'Ton avis de démonstration a bien été enregistré.';
    }
    if ($page === 'contact' && $action === 'contact') {
        $alias = ALIAS_DEMO[demoChoice('alias', ALIAS_DEMO)];
        $subject = SUJETS_DEMO[demoChoice('sujet', SUJETS_DEMO)];
        $message = MESSAGES_DEMO[demoChoice('message', MESSAGES_DEMO)];
        demoWrite('INSERT INTO contacts (pseudo, sujet, message) VALUES (?, ?, ?)', [$alias, $subject, $message]);
        return 'Ton message de démonstration a bien été enregistré. Aucun courriel n’a été envoyé.';
    }
    if ($page === 'reserver') {
        return demoBookingPost($action);
    }
    throw new InvalidArgumentException('Action inconnue.');
}

function demoManage(string $page, string $action): string
{
    if ($page === 'admin_galerie' && $action === 'add_visual') {
        $visual = demoChoice('visuel', PORTFOLIO);
        demoWrite('INSERT INTO galerie (visuel) VALUES (?)', [$visual]);
        return 'Photographie ajoutée à la démonstration.';
    }
    if ($page === 'admin_galerie' && $action === 'delete_visual') {
        demoWrite('DELETE FROM galerie WHERE id = ?', [demoInt('id', 1, PHP_INT_MAX)]);
        return 'Visuel retiré de la démonstration.';
    }
    if ($page === 'admin_tarifs' && $action === 'save_price') {
        $pack = demoChoice('pack', PACKS);
        $price = demoInt('prix', 1, 10000);
        try {
            if (demoPost('id') === '') {
                demoWrite('INSERT INTO tarifs (pack, prix) VALUES (?, ?)', [$pack, $price]);
            } else {
                demoWrite('UPDATE tarifs SET pack = ?, prix = ? WHERE id = ?', [$pack, $price, demoInt('id', 1, PHP_INT_MAX)]);
            }
        } catch (mysqli_sql_exception $failure) {
            if ($failure->getCode() === 1062) {
                throw new InvalidArgumentException('Ce pack existe déjà. Modifie son tarif dans la liste.');
            }
            throw $failure;
        }
        return 'Tarif de démonstration enregistré.';
    }
    if ($page === 'admin_tarifs' && $action === 'delete_price') {
        demoWrite('DELETE FROM tarifs WHERE id = ?', [demoInt('id', 1, PHP_INT_MAX)]);
        return 'Tarif de démonstration supprimé.';
    }
    throw new InvalidArgumentException('Action inconnue.');
}

function demoPostRequest(string $page, bool $adminPage): never
{
    if (!is_string($_SESSION['csrf'] ?? null) || !hash_equals($_SESSION['csrf'], demoPost('csrf'))) {
        http_response_code(403);
        exit('Formulaire expiré ou non autorisé.');
    }
    $action = demoPost('action');
    if (!$adminPage) {
        demoRedirect($page, demoContribution($page, $action));
    }
    if ($action === 'login' && !demoIsAdmin()) {
        $hash = demoConfig()['admin_hash'];
        $login = demoCheckAdminPassword(demoPost('password'), $hash);
        if ($login['retry_after'] > 0) {
            header('Retry-After: ' . $login['retry_after']);
            http_response_code(429);
            exit('Trop de tentatives. Réessaie dans quelques minutes.');
        }
        if (!$login['accepted']) {
            throw new InvalidArgumentException('Connexion refusée.');
        }
        if (!session_regenerate_id(true)) {
            throw new RuntimeException('Régénération de session impossible.');
        }
        $_SESSION = ['admin_stamp' => hash('sha256', $hash)];
        demoRedirect($page, 'Connexion à la démonstration réussie.');
    }
    if (!demoIsAdmin()) {
        http_response_code(403);
        exit('Connexion administrateur nécessaire.');
    }
    if ($action === 'logout') {
        $_SESSION = [];
        if (!session_regenerate_id(true)) {
            throw new RuntimeException('Régénération de session impossible.');
        }
        demoRedirect($page, 'Session de démonstration fermée.');
    }
    demoRedirect($page, demoManage($page, $action));
}

function demoPriceForm(?array $row = null): void
{
    ?>
    <form class="admin-price-form" method="post">
        <?php demoFields('save_price'); ?>
        <input type="hidden" name="id" value="<?= demoHtml($row['id'] ?? '') ?>">
        <label>Pack <select name="pack" required><?php demoOptions(array_map(static fn(array $pack) => $pack[0], PACKS), $row['pack'] ?? null); ?></select></label>
        <label>Prix de démonstration (MAD) <input type="number" name="prix" min="1" max="10000" value="<?= demoHtml($row['prix'] ?? '') ?>" required></label>
        <button type="submit"><?= $row === null ? 'Ajouter' : 'Enregistrer' ?></button>
    </form>
    <?php
}

function demoDeleteForm(string $action, int $id): void
{
    ?>
    <form class="admin-remove-form" method="post" data-confirm="Retirer cet élément de la démonstration ?">
        <?php demoFields($action); ?>
        <input type="hidden" name="id" value="<?= demoHtml($id) ?>">
        <button type="submit">Retirer</button>
    </form>
    <?php
}

demoStart();

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
if (!in_array($method, ['GET', 'HEAD', 'POST'], true)) {
    header('Allow: GET, HEAD, POST');
    http_response_code(405);
    exit;
}

$adminPage = str_starts_with($page, 'admin');
$collectionPage = in_array($page, ['tarifs', 'avis', 'contact', 'reserver'], true);
$error = '';
try {
    try {
        if ($method === 'POST') {
            demoPostRequest($page, $adminPage);
        }
    } catch (InvalidArgumentException $failure) {
        http_response_code(422);
        $error = $failure->getMessage();
    }
    $rows = match ($page) {
        'galerie' => demoRows('SELECT visuel FROM galerie ORDER BY id'),
        'tarifs', 'reserver' => demoRows('SELECT pack, prix FROM tarifs ORDER BY id'),
        'avis' => demoRows('SELECT pseudo, prestation, note, commentaire FROM avis ORDER BY id DESC'),
        'admin', 'admin_galerie', 'admin_tarifs', 'admin_activite' => demoIsAdmin() ? demoAdminData($page) : [],
        default => [],
    };
} catch (Throwable $failure) {
    error_log('Sixteen Prod V2: operation unavailable.');
    http_response_code(503);
    exit('Démonstration temporairement indisponible.');
}
$flash = $_SESSION['flash'] ?? '';
unset($_SESSION['flash']);
?><!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= demoHtml(ROUTES[$page][1]) ?> · Sixteen Prod V2</title>
    <link rel="stylesheet" href="style.css">
    <script src="app.js" defer></script>
</head>
<body>
<?php demoHeader($page); ?>
<main id="contenu"<?= in_array($page, ['accueil', 'galerie'], true) ? '' : ($adminPage ? ' class="shell content admin-content"' : ' class="shell content"') ?>>
    <?php if (!$adminPage && !$collectionPage && !in_array($page, ['accueil', 'galerie'], true)): ?>
        <p class="eyebrow">Démonstration locale</p>
        <?php if ($page !== 'credits'): ?><h1><?= demoHtml(ROUTES[$page][1]) ?></h1><?php endif; ?>
    <?php endif; ?>
    <?php if ($flash !== ''): ?><p role="status"><?= demoHtml($flash) ?></p><?php endif; ?>
    <?php if ($error !== ''): ?><p role="alert"><?= demoHtml($error) ?></p><?php endif; ?>
    <?php if ($adminPage): ?>
        <?php require __DIR__ . '/admin-vues.php'; ?>
    <?php elseif ($page === 'accueil'): ?>
        <?php require __DIR__ . '/accueil.php'; ?>
    <?php elseif ($page === 'galerie'): ?>
        <?php require __DIR__ . '/galerie.php'; ?>
    <?php elseif ($page === 'credits'): ?>
        <?php require __DIR__ . '/credits.php'; ?>
    <?php elseif ($collectionPage): ?>
        <?php require __DIR__ . '/' . $page . '.php'; ?>
    <?php endif; ?>
</main>
<?php demoFooter(); ?>
</body>
</html>
