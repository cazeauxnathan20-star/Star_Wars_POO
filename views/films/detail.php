<?php $pageTitle = 'Détails du film'; require __DIR__ . '/../layout_header.php'; ?>
<h1><?= $film->getTitre() ?></h1>
<p>Épisode : <?= $film->getEpisode() ?></p>
<p>Date de sortie : <?= $film->getDateSortie() ?></p>
<a href="index.php?action=filmListe">← Retour</a>
<?php require __DIR__ . '/../layout_footer.php'; ?>










