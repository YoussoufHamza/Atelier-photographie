<?php
declare(strict_types=1);

const PHOTO_LICENSE = 'https://www.pexels.com/license/';
const PHOTO_CATEGORIES = [
    'portrait' => 'Portrait',
    'mariage' => 'Mariage',
    'evenement' => 'Événement',
    'paysage' => 'Paysage',
    'art' => 'Photographie artistique',
];
const PORTFOLIO = [
    'clair-obscur' => [
        'category' => 'portrait', 'title' => 'Clair-obscur',
        'alt' => 'Silhouette de profil dans une lumière blanche en contre-jour.', 'author' => 'Abuti Engidashet',
        'source' => 'https://www.pexels.com/photo/light-over-woman-standing-in-black-and-white-20600866/',
        'width' => 1280, 'height' => 2275,
    ],
    'promesse-soir' => [
        'category' => 'mariage', 'title' => 'La promesse du soir',
        'alt' => 'Couple en tenue de mariage se tenant la main au bord de l’eau, au coucher du soleil.', 'author' => 'TBD Tuyên',
        'source' => 'https://www.pexels.com/photo/romantic-sunset-wedding-couple-silhouette-outdoors-36748453/',
        'width' => 1280, 'height' => 1920,
    ],
    'cote-silence' => [
        'category' => 'paysage', 'title' => 'La côte silencieuse',
        'alt' => 'Falaises sombres au bord de l’océan, enveloppées de brume.', 'author' => 'William Marschall',
        'source' => 'https://www.pexels.com/photo/cliff-shore-along-ocean-on-foggy-day-5376299/',
        'width' => 1920, 'height' => 1280,
    ],
    'scene-vivante' => [
        'category' => 'evenement', 'title' => 'Scène vivante',
        'alt' => 'Silhouettes du public devant une scène de concert éclairée.', 'author' => 'Sebastian Ervi',
        'source' => 'https://www.pexels.com/photo/silhouette-of-people-in-front-of-stage-1763067/',
        'width' => 1280, 'height' => 854,
    ],
    'silence-studio' => [
        'category' => 'portrait', 'title' => 'Silence studio',
        'alt' => 'Portrait en noir et blanc d’un homme dans l’ombre d’un studio.', 'author' => 'Farhad Irani',
        'source' => 'https://www.pexels.com/photo/moody-portrait-of-a-man-in-shadowy-studio-setting-32069109/',
        'width' => 1280, 'height' => 1919,
    ],
    'mains-alliance' => [
        'category' => 'mariage', 'title' => 'Le détail du lien',
        'alt' => 'Gros plan sur deux mains entrelacées portant des alliances.', 'author' => 'BR1 FDS',
        'source' => 'https://www.pexels.com/photo/elegant-close-up-of-wedding-rings-on-hands-28588976/',
        'width' => 1280, 'height' => 852,
    ],
    'ombres-beton' => [
        'category' => 'art', 'title' => 'Lignes d’ombre',
        'alt' => 'Escalier de béton aux ombres géométriques, photographié en noir et blanc.', 'author' => 'Markus Winkler',
        'source' => 'https://www.pexels.com/photo/grayscale-photo-of-a-concrete-stairs-11382359/',
        'width' => 1280, 'height' => 1920,
    ],
    'table-bougies' => [
        'category' => 'evenement', 'title' => 'À la lueur des bougies',
        'alt' => 'Table de réception décorée de branches et éclairée par des bougies.', 'author' => 'Rachel Claire',
        'source' => 'https://www.pexels.com/photo/banquet-table-with-candles-in-a-dark-room-4992818/',
        'width' => 1280, 'height' => 1920,
    ],
    'voile-foret' => [
        'category' => 'mariage', 'title' => 'Un voile dans les bois',
        'alt' => 'Mariée vue de dos sur un sentier forestier.', 'author' => 'Coralie Fritzenwanker',
        'source' => 'https://www.pexels.com/photo/woman-in-wedding-dress-on-footpath-in-forest-18216440/',
        'width' => 1280, 'height' => 1707,
    ],
    'cretes-brume' => [
        'category' => 'paysage', 'title' => 'Crêtes de brume',
        'alt' => 'Brume et lumière chaude au-dessus d’une crête boisée.', 'author' => 'Alex Moliski',
        'source' => 'https://www.pexels.com/photo/fog-over-a-mountain-ridge-at-dawn-20875403/',
        'width' => 1280, 'height' => 1920,
    ],
    'profil-nuit' => [
        'category' => 'portrait', 'title' => 'Profil de nuit',
        'alt' => 'Profil d’une femme en silhouette sur un fond sombre, souligné par la lumière.', 'author' => 'Hannah Barata',
        'source' => 'https://www.pexels.com/photo/a-woman-in-silhouette-in-the-dark-27999500/',
        'width' => 1280, 'height' => 1920,
    ],
    'plis-dores' => [
        'category' => 'art', 'title' => 'Plis dorés',
        'alt' => 'Étoffe dorée photographiée de près, avec des plis souples.', 'author' => 'Jonathan Borba',
        'source' => 'https://www.pexels.com/photo/golden-fabric-texture-close-up-36299798/',
        'width' => 1280, 'height' => 1920,
    ],
];

function photoAsset(string $slug, string $size = '640'): string
{
    return 'assets/photos/' . $slug . '-' . $size . '.webp';
}

function portfolioHasPhoto(string $slug): bool
{
    $public = dirname(__DIR__) . '/public/';
    return is_file($public . photoAsset($slug)) && is_file($public . photoAsset($slug, 'large'));
}

function portfolioOptions(): array
{
    return array_map(static fn(array $photo): string => $photo['title'] . ' · ' . PHOTO_CATEGORIES[$photo['category']], PORTFOLIO);
}

function portfolioImage(string $slug, array $photo, string $sizes, bool $priority = false): void
{
    if (!portfolioHasPhoto($slug)) {
        if (!$priority) {
            echo '<span class="photo-preview-placeholder">Photographie à installer</span>';
        }
        return;
    }
    $large = photoAsset($slug, 'large');
    ?>
    <img src="<?= demoHtml($priority ? $large : photoAsset($slug)) ?>"
         srcset="<?= demoHtml(photoAsset($slug)) ?> 640w, <?= demoHtml($large) ?> <?= demoHtml($photo['width']) ?>w"
         sizes="<?= demoHtml($sizes) ?>" width="<?= demoHtml($photo['width']) ?>" height="<?= demoHtml($photo['height']) ?>"
         alt="<?= demoHtml($priority ? '' : $photo['alt']) ?>"
         <?= $priority ? 'fetchpriority="high"' : 'loading="lazy" decoding="async"' ?>>
    <?php
}

function portfolioCredit(array $photo): void
{
    ?><a href="<?= demoHtml($photo['source']) ?>"><?= demoHtml($photo['author']) ?> · Pexels</a><?php
}
