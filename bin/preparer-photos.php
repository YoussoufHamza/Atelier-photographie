<?php
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}
require dirname(__DIR__) . '/app/portfolio.php';

$source = $argv[1] ?? '';
if (!is_dir($source) || !extension_loaded('gd') || !function_exists('imagewebp') || !(imagetypes() & IMG_WEBP)) {
    fwrite(STDERR, "Indique le dossier des JPEG et active GD avec le support WebP." . PHP_EOL);
    exit(1);
}
$public = dirname(__DIR__) . '/public';
$target = $public . '/assets/photos';
if (!is_dir($target) && !mkdir($target, 0755)) {
    exit(1);
}

$status = 0;
foreach (PORTFOLIO as $slug => $photo) {
    $path = $source . DIRECTORY_SEPARATOR . $slug . '.jpg';
    if (!is_file($path)) {
        fwrite(STDERR, $slug . '.jpg manquant.' . PHP_EOL);
        $status = 1;
        continue;
    }
    $size = @getimagesize($path);
    if ($size === false || $size[2] !== IMAGETYPE_JPEG || $size[0] * $size[1] > 30000000 || $size[0] < $photo['width']) {
        fwrite(STDERR, $slug . '.jpg : JPEG trop petit ou invalide.' . PHP_EOL);
        $status = 1;
        continue;
    }
    $image = @imagecreatefromjpeg($path);
    if ($image === false) {
        fwrite(STDERR, $slug . '.jpg illisible.' . PHP_EOL);
        $status = 1;
        continue;
    }
    foreach (['640' => 640, 'large' => $photo['width']] as $variant => $width) {
        $output = $public . '/' . photoAsset($slug, (string) $variant);
        if (is_file($output)) {
            continue;
        }
        $preview = imagescale($image, $width);
        if ($preview === false || !imagewebp($preview, $output, 84)) {
            fwrite(STDERR, 'Conversion échouée pour ' . $slug . ' (' . $variant . ').' . PHP_EOL);
            $status = 1;
        }
    }
}
exit($status);
