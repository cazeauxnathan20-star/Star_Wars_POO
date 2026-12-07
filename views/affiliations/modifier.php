<?php $pageTitle = 'Modifier une affiliation'; require __DIR__ . '/../layout_header.php'; ?>
<h1>Modifier <?= $affiliation->getNom() ?></h1>
<form method="POST" action="?action=affiliationModifier&id=<?= $affiliation->getIdAffiliation() ?>">
    <label>Nom : <input type="text" name="nom" value="<?= $affiliation->getNom() ?>" required></label><br>
    <button type="submit">Enregistrer</button>
</form>
<a href="index.php?action=affiliationListe">← Retour</a>
<?php require __DIR__ . '/../layout_footer.php'; ?>










