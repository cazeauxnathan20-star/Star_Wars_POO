<?php $pageTitle = 'Ajouter un commentaire'; require __DIR__ . '/../layout_header.php'; ?>
<h1>Ajouter un commentaire</h1>

<form method="POST" action="index.php?action=commentaireAjouter">
    <label>Personnage :
        <select name="id_personnage">
            <?php foreach ($personnages as $p): ?>
                <option value="<?= $p->getIdPersonnage() ?>"><?= htmlspecialchars($p->getPrenom() . ' ' . $p->getNom()) ?></option>
            <?php endforeach; ?>
        </select>
    </label><br>

    <label>Commentaire :
        <textarea name="contenu" required></textarea>
    </label><br>

    <button type="submit">Publier</button>
</form>

<a href="index.php?action=commentaireListe">← Retour</a>
<?php require __DIR__ . '/../layout_footer.php'; ?>
