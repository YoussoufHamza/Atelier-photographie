<?php
declare(strict_types=1);

const ADMIN_LOGIN_LIMIT = 5;
const ADMIN_LOGIN_WINDOW = 300;

function demoSaveLoginState($file, array $state): void
{
    $encoded = json_encode($state, JSON_THROW_ON_ERROR);
    if (!rewind($file) || fwrite($file, $encoded) !== strlen($encoded)
        || !ftruncate($file, strlen($encoded)) || !fflush($file)) {
        throw new RuntimeException('État de connexion indisponible.');
    }
}

function demoLogAdminLogin(string $event): void
{
    $line = json_encode([
        'at' => gmdate('c'),
        'event' => $event,
    ], JSON_THROW_ON_ERROR) . PHP_EOL;
    if (@file_put_contents(__DIR__ . '/admin-login.log', $line, FILE_APPEND | LOCK_EX) !== strlen($line)) {
        throw new RuntimeException('Journal de connexion indisponible.');
    }
}

function demoCheckAdminPassword(string $password, string $hash): array
{
    $file = @fopen(__DIR__ . '/admin-login-state.json', 'c+b');
    if ($file === false) {
        throw new RuntimeException('État de connexion indisponible.');
    }
    try {
        if (!flock($file, LOCK_EX)) {
            throw new RuntimeException('Verrou de connexion indisponible.');
        }
        $raw = stream_get_contents($file, 1024);
        if ($raw === false || strlen($raw) === 1024) {
            throw new RuntimeException('État de connexion illisible.');
        }
        $empty = ['failures' => 0, 'until' => 0, 'reported' => false];
        $state = $raw === '' ? $empty : json_decode($raw, true, 512, JSON_THROW_ON_ERROR);
        if (!is_array($state) || !is_int($state['failures'] ?? null) || $state['failures'] < 0
            || $state['failures'] > ADMIN_LOGIN_LIMIT || !is_int($state['until'] ?? null)
            || !is_bool($state['reported'] ?? null)) {
            throw new RuntimeException('État de connexion invalide.');
        }
        $now = time();
        if ($state['until'] <= $now) {
            $state = $empty;
        }
        if ($state['failures'] >= ADMIN_LOGIN_LIMIT) {
            if (!$state['reported']) {
                demoLogAdminLogin('throttled');
                $state['reported'] = true;
                demoSaveLoginState($file, $state);
            }
            return ['accepted' => false, 'retry_after' => $state['until'] - $now];
        }
        $length = strlen($password);
        if ($length >= 12 && $length <= 72 && preg_match('/[\x00-\x1F\x7F]/', $password) === 0
            && password_verify($password, $hash)) {
            demoSaveLoginState($file, $empty);
            return ['accepted' => true, 'retry_after' => 0];
        }
        if ($state['failures'] === 0) {
            $state['until'] = $now + ADMIN_LOGIN_WINDOW;
        }
        $state['failures']++;
        demoSaveLoginState($file, $state);
        demoLogAdminLogin('failed');
        return ['accepted' => false, 'retry_after' => 0];
    } finally {
        fclose($file);
    }
}
