<?php
declare(strict_types=1);

require_once __DIR__ . '/portfolio.php';
require_once __DIR__ . '/prestations.php';

const ROUTES = [
    'accueil' => ['index.php', 'Accueil'],
    'galerie' => ['galerie.php', 'Galerie'],
    'tarifs' => ['tarifs.php', 'Tarifs'],
    'avis' => ['avis.php', 'Avis'],
    'contact' => ['contact.php', 'Contact'],
    'reserver' => ['reserver.php', 'Réserver'],
    'admin' => ['admin.php', 'Administration'],
    'admin_galerie' => ['admin_galerie.php', 'Gestion de la galerie'],
    'admin_tarifs' => ['admin_tarifs.php', 'Gestion des tarifs'],
    'admin_activite' => ['admin_activite.php', 'Activité de la démonstration'],
    'credits' => ['credits.php', 'Crédits photographiques'],
];

const ALIAS_DEMO = ['Équipe Démo A', 'Équipe Démo B', 'Équipe Démo C'];
const PRESTATIONS = ['Portrait', 'Mariage', 'Événement', 'Paysage', 'Création artistique'];
const SUJETS_DEMO = ['Informations sur les prestations', 'Disponibilités', 'Exemple de devis'];
const MESSAGES_DEMO = ['Je souhaite en savoir plus sur cette prestation.', 'Je voudrais vérifier une disponibilité de démonstration.', 'Merci de me présenter les options possibles.'];
const PACKS = [
    'essentiel' => ['Essentiel', 'Un format court pour aller à l’essentiel.'],
    'premium' => ['Premium', 'Plus de temps et une sélection plus complète.'],
    'evenement' => ['Événement', 'Un reportage qui suit les temps forts.'],
];

function demoConfig(): array
{
    $path = dirname(__DIR__) . '/config.local.json';
    if (!is_file($path)) {
        throw new RuntimeException('Configuration indisponible.');
    }
    $config = json_decode(file_get_contents($path), true, 512, JSON_THROW_ON_ERROR);
    if (!is_array($config)
        || !in_array($config['db_host'] ?? null, ['127.0.0.1', '::1'], true)
        || !is_int($config['db_port'] ?? null) || $config['db_port'] < 1 || $config['db_port'] > 65535
        || ($config['db_name'] ?? null) !== 'sixteen_prod_portfolio'
        || !is_string($config['db_user'] ?? null) || trim($config['db_user']) === ''
        || in_array(strtolower($config['db_user']), ['compte_a_configurer', 'root'], true)
        || !is_string($config['db_password'] ?? null) || $config['db_password'] === ''
        || !is_string($config['admin_hash'] ?? null)
        || password_get_info($config['admin_hash'])['algo'] === null) {
        throw new RuntimeException('Configuration invalide.');
    }
    return $config;
}

function demoDb(): mysqli
{
    static $connection;
    if ($connection === null) {
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        $config = demoConfig();
        $connection = new mysqli($config['db_host'], $config['db_user'], $config['db_password'], $config['db_name'], $config['db_port']);
        $connection->set_charset('utf8mb4');
    }
    return $connection;
}

function demoStatement(string $sql, array $values = []): mysqli_stmt
{
    $statement = demoDb()->prepare($sql);
    $statement->execute($values);
    return $statement;
}

function demoRows(string $sql): array
{
    $statement = demoStatement($sql);
    $rows = $statement->get_result()->fetch_all(MYSQLI_ASSOC);
    $statement->close();
    return $rows;
}

function demoWrite(string $sql, array $values): void
{
    demoStatement($sql, $values)->close();
}

function demoHtml(string|int $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function demoPost(string $key): string
{
    return is_string($_POST[$key] ?? null) ? $_POST[$key] : '';
}

function demoInt(string $key, int $min, int $max): int
{
    $value = filter_var(demoPost($key), FILTER_VALIDATE_INT, ['options' => ['min_range' => $min, 'max_range' => $max]]);
    if ($value === false) {
        throw new InvalidArgumentException('Une valeur numérique est invalide.');
    }
    return $value;
}

function demoChoice(string $key, array $choices): string
{
    $value = demoPost($key);
    if (!array_key_exists($value, $choices)) {
        throw new InvalidArgumentException('Sélectionne une option de démonstration.');
    }
    return $value;
}

function demoOptions(array $values, string|int|null $selected = null): void
{
    foreach ($values as $key => $label) {
        echo '<option value="', demoHtml($key), '"', (string) $key === (string) $selected ? ' selected' : '', '>', demoHtml($label), '</option>';
    }
}

function demoIsAdmin(): bool
{
    $stamp = $_SESSION['admin_stamp'] ?? null;
    return is_string($stamp) && hash_equals(hash('sha256', demoConfig()['admin_hash']), $stamp);
}

function demoCsrf(): string
{
    return $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
}

function demoFields(string $action): void
{
    echo '<input type="hidden" name="csrf" value="', demoHtml(demoCsrf()), '">';
    echo '<input type="hidden" name="action" value="', demoHtml($action), '">';
}

function demoRedirect(string $page, string $message): never
{
    $_SESSION['flash'] = $message;
    header('Location: ' . ROUTES[$page][0], true, 303);
    exit;
}

function demoStart(): void
{
    header('Content-Type: text/html; charset=UTF-8');
    header('Cache-Control: no-store');
    header('X-Content-Type-Options: nosniff');
    header('Referrer-Policy: no-referrer');
    header("Content-Security-Policy: default-src 'self'; base-uri 'none'; form-action 'self'; frame-ancestors 'none'");
    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
    session_name('SIXTEEN_PROD_PORTFOLIO');
    session_set_cookie_params([
        'path' => '/',
        'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}
