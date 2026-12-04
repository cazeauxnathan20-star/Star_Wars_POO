<?php
$estConnecte = isset($_SESSION['utilisateur']);
$estAdmin = $estConnecte && $_SESSION['utilisateur']['role'] == 'admin';
?>
<!DOCTYPE html>

<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?? 'Star Wars' ?></title>
    <link rel="stylesheet" href="public/css/style.css">
    <link rel="stylesheet" href="public/css/sw-card.css">

</head>
<body>
    <div class="page-shell">
        <header class="site-header">
            <div class="container">
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <div>
                        <h1 class="site-title" style="margin: 0;">
                            <img
                                class="site-title__logo"
                                src="https://upload.wikimedia.org/wikipedia/commons/6/6c/Star_Wars_Logo.svg"
                                alt="Star Wars"
                                loading="eager"
                                style="height: 90px; width: auto;"
                            >
                        </h1>

                        <p style="margin: 0.5rem 0 0; color: var(--muted);">
                            <?php if ($estConnecte): ?>
                                Connecté : <strong><?= htmlspecialchars($_SESSION['utilisateur']['pseudo']) ?></strong>
                                <?php if ($estAdmin): ?>(admin)<?php endif; ?>
                                - <a href="index.php?action=deconnexion">Déconnexion</a>
                            <?php else: ?>
                                <a href="index.php?action=connexion">Connexion</a> - <a href="index.php?action=inscription">Inscription</a>
                            <?php endif; ?>
                        </p>
                    </div>
                    <nav style="display: flex; gap: 1rem; flex-wrap: wrap;">
                        <a href="index.php" class="button button--ghost">Accueil</a>
                        <a href="index.php?action=filmListe" class="button button--ghost">Films</a>
                        <a href="index.php?action=personnageListe" class="button button--ghost">Personnages</a>
                        <a href="index.php?action=vaisseauListe" class="button button--ghost">Vaisseaux</a>
                        <?php if ($estConnecte): ?>
                            <a href="index.php?action=favoriListe" class="button button--ghost">Mes favoris</a>
                        <?php endif; ?>
                        <a href="index.php?action=planeteListe" class="button button--ghost">Planètes</a>
                        <a href="index.php?action=especeListe" class="button button--ghost">Espèces</a>
                        <a href="index.php?action=affiliationListe" class="button button--ghost">Affiliations</a>
                        <a href="index.php?action=commentaireListe" class="button button--ghost">Commentaires</a>
                        <?php if ($estAdmin): ?>
                            <a href="index.php?action=utilisateurListe" class="button button--ghost">Utilisateurs</a>
                        <?php endif; ?>
                    </nav>
                </div>
            </div>
        </header>

        <main class="container" style="padding: 2rem 0;">

