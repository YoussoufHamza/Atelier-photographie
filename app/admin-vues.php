<?php if (!demoIsAdmin()): ?>
    <section class="admin-login" aria-labelledby="admin-login-title">
        <p class="eyebrow">Espace privé</p>
        <h1 id="admin-login-title">Administration</h1>
        <p>Connecte-toi pour gérer le contenu de démonstration de Sixteen Prod.</p>
        <form method="post" aria-label="Connexion administrateur">
            <?php demoFields('login'); ?>
            <label>Mot de passe <input type="password" name="password" autocomplete="current-password" required></label>
            <button class="button" type="submit">Se connecter</button>
        </form>
    </section>
<?php else: ?>
    <div class="admin-layout">
        <aside class="admin-sidebar">
            <p class="eyebrow">Sixteen Prod</p>
            <p class="admin-sidebar-title">Espace de gestion</p>
            <nav aria-label="Navigation de l’administration">
                <?php foreach ([
                    'admin' => 'Vue d’ensemble',
                    'admin_galerie' => 'Galerie',
                    'admin_tarifs' => 'Tarifs',
                    'admin_activite' => 'Activité',
                ] as $key => $label): ?>
                    <a href="<?= demoHtml(ROUTES[$key][0]) ?>"<?= $page === $key ? ' aria-current="page"' : '' ?>><?= demoHtml($label) ?></a>
                <?php endforeach; ?>
            </nav>
            <form method="post"><?php demoFields('logout'); ?><button type="submit" class="button">Se déconnecter</button></form>
        </aside>
        <section class="admin-workspace" aria-labelledby="admin-title">
            <header class="admin-heading">
                <p class="eyebrow">Administration de démonstration</p>
                <h1 id="admin-title"><?= $page === 'admin' ? 'Tableau de bord' : demoHtml(ROUTES[$page][1]) ?></h1>
            </header>
            <?php if ($page === 'admin'): ?>
                <div class="admin-stats">
                    <?php foreach (ADMIN_STATS as $key => [$label, $url]): ?>
                        <a class="admin-stat" href="<?= demoHtml($url) ?>"><span><?= demoHtml($label) ?></span><strong><?= demoHtml($rows['counts'][$key]) ?></strong></a>
                    <?php endforeach; ?>
                </div>
                <section class="admin-recent" aria-labelledby="admin-recent">
                    <h2 id="admin-recent">Activité récente</h2>
                    <p>Derniers enregistrements par catégorie. Toutes les entrées sont fictives.</p>
                    <div class="admin-recent-grid">
                        <?php foreach (ADMIN_STATS as $key => [$label, $url]): ?>
                            <article class="admin-panel">
                                <h3><a href="<?= demoHtml($url) ?>"><?= demoHtml($label) ?></a></h3>
                                <?php if ($rows['recent'][$key]): ?>
                                    <ul class="admin-activity-list">
                                        <?php foreach ($rows['recent'][$key] as $entry): ?>
                                            <li>
                                                <span><?= demoHtml(demoRecentLabel($key, $entry)) ?></span>
                                                <?php if (isset($entry['pseudo'])): ?><small><?= demoHtml($entry['pseudo']) ?></small><?php endif; ?>
                                            </li>
                                        <?php endforeach; ?>
                                    </ul>
                                <?php else: ?><p>Aucune entrée.</p><?php endif; ?>
                            </article>
                        <?php endforeach; ?>
                    </div>
                </section>
            <?php elseif ($page === 'admin_galerie'): ?>
                <p>Les images sont choisies dans le catalogue Pexels vérifié de la démonstration.</p>
                <form class="admin-inline-form" method="post">
                    <?php demoFields('add_visual'); ?>
                    <label>Photographie <select name="visuel" required><?php demoOptions(portfolioOptions()); ?></select></label>
                    <button class="button" type="submit">Ajouter à la galerie</button>
                </form>
                <div class="admin-table-wrap">
                    <table class="admin-table">
                        <caption>Photographies enregistrées</caption>
                        <thead><tr><th scope="col">Image</th><th scope="col">Photographie</th><th scope="col">Catégorie</th><th scope="col">Gestion</th></tr></thead>
                        <tbody>
                        <?php foreach ($rows as $row): ?>
                            <?php $photo = PORTFOLIO[$row['visuel']] ?? null; ?>
                            <tr>
                                <td><?php if ($photo && portfolioHasPhoto($row['visuel'])): ?><img src="<?= demoHtml(photoAsset($row['visuel'])) ?>" alt="" width="70" height="52" loading="lazy"><?php endif; ?></td>
                                <td><?= demoHtml($photo['title'] ?? 'Référence inconnue') ?></td>
                                <td><?= demoHtml($photo ? PHOTO_CATEGORIES[$photo['category']] : '—') ?></td>
                                <td><?php demoDeleteForm('delete_visual', (int) $row['id']); ?></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                    <?php if (!$rows): ?><p class="admin-empty">Aucune photographie enregistrée.</p><?php endif; ?>
                </div>
            <?php elseif ($page === 'admin_tarifs'): ?>
                <p>Les prix en MAD alimentent les cartes publiques et les nouvelles réservations de démonstration.</p>
                <details class="admin-editor admin-add-price">
                    <summary>Ajouter un pack</summary>
                    <?php demoPriceForm(); ?>
                </details>
                <div class="admin-table-wrap">
                    <table class="admin-table">
                        <caption>Packs et prix de démonstration</caption>
                        <thead><tr><th scope="col">Pack</th><th scope="col">Tarif</th><th scope="col">Gestion</th></tr></thead>
                        <tbody>
                        <?php foreach ($rows as $row): ?>
                            <tr>
                                <td><?= demoHtml(PACKS[$row['pack']][0] ?? 'Pack inconnu') ?></td>
                                <td><?= demoHtml(demoMoney((int) $row['prix'])) ?></td>
                                <td>
                                    <details class="admin-editor"><summary>Modifier</summary><?php demoPriceForm($row); ?></details>
                                    <?php demoDeleteForm('delete_price', (int) $row['id']); ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                    <?php if (!$rows): ?><p class="admin-empty">Aucun tarif enregistré.</p><?php endif; ?>
                </div>
            <?php else: ?>
                <?php $view = $rows['view']; ?>
                <nav class="admin-tabs" aria-label="Type d’activité">
                    <?php foreach (['reservations', 'contacts', 'avis'] as $key): ?>
                        <a href="admin_activite.php?vue=<?= demoHtml($key) ?>"<?= $view === $key ? ' aria-current="page"' : '' ?>><?= demoHtml(ADMIN_STATS[$key][0]) ?></a>
                    <?php endforeach; ?>
                </nav>
                <p>Les 50 dernières entrées du type choisi sont affichées. Les profils et contenus sont fictifs.</p>
                <div class="admin-table-wrap">
                    <table class="admin-table">
                        <caption><?= demoHtml(ADMIN_STATS[$view][0]) ?> de démonstration</caption>
                        <thead><tr>
                            <th scope="col">Profil fictif</th>
                            <?php if ($view === 'reservations'): ?><th scope="col">Prestation</th><th scope="col">Date</th><th scope="col">Pack et tarif</th>
                            <?php elseif ($view === 'contacts'): ?><th scope="col">Sujet</th><th scope="col">Message</th>
                            <?php else: ?><th scope="col">Prestation</th><th scope="col">Note</th><th scope="col">Commentaire</th><?php endif; ?>
                        </tr></thead>
                        <tbody>
                        <?php foreach ($rows['entries'] as $entry): ?>
                            <tr>
                                <td><?= demoHtml($entry['pseudo']) ?></td>
                                <?php if ($view === 'reservations'): ?>
                                    <td><?= demoHtml($entry['prestation']) ?></td>
                                    <td><?= demoHtml(demoAdminDate($entry['jour'])) ?></td>
                                    <td><?= isset(PACKS[$entry['pack']]) && $entry['prix_mad'] !== null
                                        ? demoHtml(PACKS[$entry['pack']][0] . ' · ' . demoMoney((int) $entry['prix_mad']))
                                        : 'Non renseigné' ?></td>
                                <?php elseif ($view === 'contacts'): ?>
                                    <td><?= demoHtml($entry['sujet']) ?></td><td><?= demoHtml($entry['message']) ?></td>
                                <?php else: ?>
                                    <td><?= demoHtml($entry['prestation'] ?? 'Non renseignée') ?></td>
                                    <td><?= demoHtml($entry['note']) ?>/5</td>
                                    <td><?= demoHtml($entry['commentaire']) ?></td>
                                <?php endif; ?>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                    <?php if (!$rows['entries']): ?><p class="admin-empty">Aucune entrée enregistrée.</p><?php endif; ?>
                </div>
            <?php endif; ?>
        </section>
    </div>
<?php endif; ?>
