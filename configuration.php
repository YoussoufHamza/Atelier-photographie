<?php
function configurationV1(): array
{
    static $config = null;
    if ($config === null) {
        $path = __DIR__ . '/config.local.php';
        $config = is_file($path) ? require $path : [];
        if (!is_array($config)) {
            $config = [];
        }
    }
    return $config;
}

function connexionV1(): ?mysqli
{
    $config = configurationV1();
    if (empty($config['db_user']) || strtolower($config['db_user']) === 'root' || empty($config['db_password'])) {
        return null;
    }
    $port = $config['db_port'] ?? 3308;
    if (!is_int($port) || $port < 1 || $port > 65535) {
        return null;
    }
    try {
        $conn = new mysqli('127.0.0.1', $config['db_user'], $config['db_password'], 'sixteen_prod_v1_archive', $port);
        $conn->set_charset('utf8mb4');
        return $conn;
    } catch (mysqli_sql_exception $failure) {
        return null;
    }
}

function verifierMotDePasseV1(mixed $password): bool
{
    $hash = configurationV1()['admin_hash'] ?? null;
    return is_string($hash) && is_string($password) && strlen($password) <= 72
        && !str_contains($password, "\0") && password_verify($password, $hash);
}
