<?php $pageTitle = 'Accès refusé'; require __DIR__ . '/layout_header.php'; ?>
<h1>Accès refusé</h1>
<p>Seul l'administrateur peut faire cette action.</p>
<?php if (!isset($_SESSION['utilisateur'])): ?>
    <p><a href="index.php?action=connexion">Se connecter</a></p>
<?php endif; ?>
<a href="index.php">← Retour à l'accueil</a>
<?php require __DIR__ . '/layout_footer.php'; ?>
