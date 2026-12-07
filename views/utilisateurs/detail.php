<?php $pageTitle = "Détails de l'utilisateur"; require __DIR__ . '/../layout_header.php'; ?>
<h1><?= $utilisateur->getPseudo() ?></h1>
<p>Email : <?= $utilisateur->getEmail() ?></p>
<a href="index.php?action=utilisateurListe">← Retour</a>
<?php require __DIR__ . '/../layout_footer.php'; ?>










