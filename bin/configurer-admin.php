<?php
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

function configureAdminFail(string $message): never
{
    fwrite(STDERR, $message . PHP_EOL);
    exit(1);
}

$password = stream_get_contents(STDIN, 75);
if ($password === false || strlen($password) === 75) {
    configureAdminFail('Saisie invalide.');
}
$password = preg_replace('/(?:\r\n|\n)\z/', '', $password);
if (strlen($password) < 12 || strlen($password) > 72 || preg_match('/\A[^\p{Cc}]*\z/u', $password) !== 1) {
    configureAdminFail('Le mot de passe doit comporter de 12 à 72 octets UTF-8 sans caractères de contrôle.');
}

$root = dirname(__DIR__);
$path = $root . '/config.local.json';
$temp = null;
umask(0077);
try {
    $raw = @file_get_contents($path);
    if ($raw === false) {
        throw new RuntimeException();
    }
    $config = json_decode($raw, true, 512, JSON_THROW_ON_ERROR);
    if (!is_array($config) || !isset($config['db_user'], $config['db_password'])) {
        throw new RuntimeException();
    }
    $config['admin_hash'] = password_hash($password, PASSWORD_DEFAULT);
    unset($password);
    $json = json_encode($config, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR) . PHP_EOL;
    $temp = $root . '/.config-local-' . bin2hex(random_bytes(16));
    if (@file_put_contents($temp, $json, LOCK_EX) !== strlen($json) || !@rename($temp, $path)) {
        throw new RuntimeException();
    }
} catch (Throwable $failure) {
    if ($temp !== null && is_file($temp)) {
        unlink($temp);
    }
    configureAdminFail('Impossible de mettre à jour config.local.json. Vérifie son format et ses permissions.');
}
fwrite(STDOUT, 'Accès administrateur configuré.' . PHP_EOL);
