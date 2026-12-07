<?php $pageTitle = 'Détails du personnage'; require __DIR__ . '/../layout_header.php'; ?>
<h1><?= $personnage->getPrenom() ?> <?= $personnage->getNom() ?></h1>

<?php if (!empty($personnage->getImage())): ?>
    <img src="public/uploads/personnages/<?= htmlspecialchars($personnage->getImage()) ?>" alt="<?= htmlspecialchars($personnage->getNom()) ?>" style="max-width: 300px; width: 100%; border-radius: 12px; object-fit: cover; display:block; margin-bottom: 1rem;" />
<?php endif; ?>

<p>Espèce : <?= $personnage->getEspece() ?></p>
<p>Planète : <?= $personnage->getPlanete() ?></p>
<p>Date de naissance : <?= $personnage->getDateNaissance() ?></p>
<a href="index.php">← Retour</a>
<?php require __DIR__ . '/../layout_footer.php'; ?>










