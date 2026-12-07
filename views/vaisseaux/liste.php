<?php $pageTitle = 'Vaisseaux Star Wars'; require __DIR__ . '/../layout_header.php'; ?>
<h1>Vaisseaux Star Wars</h1>
<?php if ($estAdmin): ?><a href="index.php?action=vaisseauAjouter">Ajouter un vaisseau</a><?php endif; ?>
<table border="1">
<tr><th>Nom</th><th>Type</th><th>Capacité</th><th>Actions</th></tr>
<?php foreach ($vaisseaux as $v): ?>
<tr>
    <td><?= $v->getNom() ?></td>
    <td><?= $v->getType() ?></td>
    <td><?= $v->getCapacite() ?></td>
    <td>
        <?php if (!empty($v->getImage())): ?>
            <img src="public/uploads/vaisseaux/<?= htmlspecialchars($v->getImage()) ?>" alt="<?= htmlspecialchars($v->getNom()) ?>" style="width:50px; height:50px; object-fit:cover; border-radius:8px; margin-right:0.5rem; vertical-align:middle;" />
        <?php endif; ?>
        <a href="index.php?action=vaisseauDetail&id=<?= $v->getIdVaisseau() ?>">Voir</a>
        <?php if ($estAdmin): ?><a href="index.php?action=vaisseauModifier&id=<?= $v->getIdVaisseau() ?>">Modifier</a><?php endif; ?>
        <?php if ($estAdmin): ?><a href="index.php?action=vaisseauSupprimer&id=<?= $v->getIdVaisseau() ?>" onclick="return confirm('Sûr ?')">Supprimer</a><?php endif; ?>
    </td>
</tr>

<?php endforeach; ?>
</table>
<a href="index.php">← Retour</a>
<?php require __DIR__ . '/../layout_footer.php'; ?>










