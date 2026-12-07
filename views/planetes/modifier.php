<?php $pageTitle = 'Modifier une planète'; require __DIR__ . '/../layout_header.php'; ?>
<h1>Modifier <?= $planete->getNom() ?></h1>
<form method="POST" action="?action=planeteModifier&id=<?= $planete->getIdPlanete() ?>" enctype="multipart/form-data">
    <label>Nom : <input type="text" name="nom" value="<?= $planete->getNom() ?>" required></label><br>
    <label>Climat : <input type="text" name="climat" value="<?= $planete->getClimat() ?>"></label><br>
    <label>Population : <input type="number" name="population" value="<?= $planete->getPopulation() ?>"></label><br>
    <label>Image : <input type="file" name="image" accept="image/*"></label><br>
    <?php if (!empty($planete->getImage())): ?>
        <img src="public/uploads/planetes/<?= htmlspecialchars($planete->getImage()) ?>" alt="<?= htmlspecialchars($planete->getNom()) ?>" style="width:120px;height:120px;object-fit:cover;border-radius:12px;margin:0.75rem 0;" />
    <?php endif; ?>
    <button type="submit">Enregistrer</button>
</form>

<a href="index.php?action=planeteListe">← Retour</a>
<?php require __DIR__ . '/../layout_footer.php'; ?>










