<?php $pageTitle = 'Ajouter un favori'; require __DIR__ . '/../layout_header.php'; ?>
<h1>Ajouter un favori</h1>
<form method="POST" action="index.php?action=favoriAjouter">
    <label>Personnage :
        <select name="id_personnage">
            <?php foreach ($personnages as $p): ?>
                <option value="<?= $p->getIdPersonnage() ?>"><?= htmlspecialchars($p->getPrenom() . ' ' . $p->getNom()) ?></option>
            <?php endforeach; ?>
        </select>
    </label><br>
    <button type="submit">Ajouter à mes favoris</button>
</form>
<a href="index.php?action=favoriListe">← Retour</a>
<?php require __DIR__ . '/../layout_footer.php'; ?>
