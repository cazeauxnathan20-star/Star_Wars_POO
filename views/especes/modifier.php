<?php $pageTitle = 'Modifier une espèce'; require __DIR__ . '/../layout_header.php'; ?>
<h1>Modifier <?= $espece->getNom() ?></h1>
<form method="POST" action="?action=especeModifier&id=<?= $espece->getIdEspece() ?>" enctype="multipart/form-data">

    <label>Nom : <input type="text" name="nom" value="<?= $espece->getNom() ?>" required></label><br>
    <label>Description : <textarea name="description"><?= $espece->getDescription() ?></textarea></label><br>
    <label>Image : <input type="file" name="image" accept="image/*"></label><br>

    <?php if (!empty($espece->getImage())): ?>
        <img src="public/uploads/especes/<?= htmlspecialchars($espece->getImage()) ?>" alt="<?= htmlspecialchars($espece->getNom()) ?>" style="width:120px;height:120px;object-fit:cover;border-radius:12px;margin:0.75rem 0;" />
    <?php endif; ?>

    <button type="submit">Enregistrer</button>
</form>
<a href="index.php?action=especeListe">← Retour</a>
<?php require __DIR__ . '/../layout_footer.php'; ?>










