<?php $pageTitle = 'Planètes Star Wars'; require __DIR__ . '/../layout_header.php'; ?>
<h1>Planètes Star Wars</h1>
<?php if ($estAdmin): ?><a href="?action=planeteAjouter"> Ajouter une planète</a><?php endif; ?>
<table border="1">
<tr><th>Nom</th><th>Climat</th><th>Population</th><th>Actions</th></tr>
<?php foreach ($planetes as $pl): ?>
<tr>
    <td><?= $pl->getNom() ?></td>
    <td><?= $pl->getClimat() ?></td>
    <td><?= $pl->getPopulation() ?></td>
    <td>
        <?php if (!empty($pl->getImage())): ?>
            <img src="public/uploads/planetes/<?= htmlspecialchars($pl->getImage()) ?>" alt="<?= htmlspecialchars($pl->getNom()) ?>" style="width:50px; height:50px; object-fit:cover; border-radius:8px; margin-right:0.5rem; vertical-align:middle;" />
        <?php endif; ?>
        <a href="?action=planeteDetail&id=<?= $pl->getIdPlanete() ?>">Voir</a>
        <?php if ($estAdmin): ?><a href="?action=planeteModifier&id=<?= $pl->getIdPlanete() ?>">Modifier</a><?php endif; ?>
<?php if ($estAdmin): ?><a href="?action=planeteSupprimer&id=<?= $pl->getIdPlanete() ?>" onclick="return confirm('Tu es sûr ?')">Supprimer</a><?php endif; ?>
    </td>
</tr>

<?php endforeach; ?>
</table>
<a href="index.php">← Retour</a>
<?php require __DIR__ . '/../layout_footer.php'; ?>










