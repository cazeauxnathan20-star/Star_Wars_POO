<?php $pageTitle = 'Détails du vaisseau'; require __DIR__ . '/../layout_header.php'; ?>
<h1><?= $vaisseau->getNom() ?></h1>

<?php if (!empty($vaisseau->getImage())): ?>
    <img src="public/uploads/vaisseaux/<?= htmlspecialchars($vaisseau->getImage()) ?>" alt="<?= htmlspecialchars($vaisseau->getNom()) ?>" style="max-width: 300px; width: 100%; border-radius: 12px; object-fit: cover; display:block; margin: 1rem 0;" />
<?php endif; ?>

<p>Type : <?= $vaisseau->getType() ?></p>
<p>Capacité : <?= $vaisseau->getCapacite() ?></p>
<a href="index.php?action=vaisseauListe">← Retour</a>

<?php require __DIR__ . '/../layout_footer.php'; ?>










