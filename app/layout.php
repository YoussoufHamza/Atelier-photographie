<?php
declare(strict_types=1);

function demoHeader(string $page): void
{
    ?>
    <a class="skip-link" href="#contenu">Aller au contenu</a>
    <header class="site-header">
        <div class="shell masthead">
            <a class="wordmark" href="index.php" aria-label="Sixteen Prod, accueil">
                <span class="wordmark-mark" aria-hidden="true">16</span>
                <span class="wordmark-name">Sixteen <b>Prod</b></span>
            </a>
            <button type="button" class="menu-toggle" data-menu-toggle aria-controls="menu-principal" aria-expanded="false" hidden>
                <span class="menu-icon" aria-hidden="true"></span><span>Menu</span>
            </button>
            <nav id="menu-principal" class="site-nav" data-site-menu aria-label="Navigation principale">
                <?php foreach (array_slice(ROUTES, 0, 5, true) as $key => [$path, $label]): ?>
                    <a href="<?= demoHtml($path) ?>"<?= $page === $key ? ' aria-current="page"' : '' ?>><?= demoHtml($label) ?></a>
                <?php endforeach; ?>
                <a class="button button--outline nav-book" href="reserver.php"<?= $page === 'reserver' ? ' aria-current="page"' : '' ?>>Réserver une séance</a>
            </nav>
        </div>
    </header>
    <?php
}

function demoFooter(): void
{
    ?>
    <footer class="site-footer">
        <div class="shell footer-inner">
            <div>
                <a class="wordmark" href="index.php" aria-label="Sixteen Prod, accueil">
                    <span class="wordmark-mark" aria-hidden="true">16</span>
                    <span class="wordmark-name">Sixteen <b>Prod</b></span>
                </a>
                <p>Portfolio de démonstration · Photographies illustratives</p>
            </div>
            <nav aria-label="Pied de page">
                <a href="galerie.php">Galerie</a>
                <a href="contact.php">Contact</a>
                <a href="credits.php">Crédits photos</a>
            </nav>
        </div>
    </footer>
    <?php
}
