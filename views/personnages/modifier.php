<?php $pageTitle = 'Modifier un personnage'; require __DIR__ . '/../layout_header.php'; ?>
<h1>Modifier <?= $personnage->getPrenom() ?> <?= $personnage->getNom() ?></h1>
<form method="POST" action="?action=personnageModifier&id=<?= $personnage->getIdPersonnage() ?>" enctype="multipart/form-data">

    <label>Nom : <input type="text" name="nom" value="<?= $personnage->getNom() ?>" required></label><br>
    <label>Prénom : <input type="text" name="prenom" value="<?= $personnage->getPrenom() ?>"></label><br>
    <label>Date de naissance : <input type="date" name="date_naissance" value="<?= $personnage->getDateNaissance() ?>"></label><br>

    <label>Image : <input type="file" name="image" accept="image/*"></label><br>

    <label>Espèce :
        <select name="id_espece">
            <?php foreach ($especes as $e): ?>
                <option value="<?= $e->getIdEspece() ?>" <?= $e->getIdEspece() == $personnage->getIdEspece() ? 'selected' : '' ?>><?= $e->getNom() ?></option>
            <?php endforeach; ?>
        </select>
    </label><br>
    <label>Planète :
        <select name="id_planete">
            <?php foreach ($planetes as $pl): ?>
                <option value="<?= $pl->getIdPlanete() ?>" <?= $pl->getIdPlanete() == $personnage->getIdPlanete() ? 'selected' : '' ?>><?= $pl->getNom() ?></option>
            <?php endforeach; ?>
        </select>
    </label><br>
    <button type="submit">Enregistrer</button>
</form>
<a href="index.php">← Retour</a>
<?php require __DIR__ . '/../layout_footer.php'; ?>










