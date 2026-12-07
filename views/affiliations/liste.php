<?php $pageTitle = 'Affiliations Star Wars'; require __DIR__ . '/../layout_header.php'; ?>
<h1>Affiliations Star Wars</h1>
<?php if ($estAdmin): ?><a href="?action=affiliationAjouter">Ajouter une affiliation</a><?php endif; ?>
<table border="1">
<tr><th>Nom</th><th>Actions</th></tr>
<?php foreach ($affiliations as $a): ?>
<tr>
    <td><?= $a->getNom() ?></td>
    <td>
        <a href="?action=affiliationDetail&id=<?= $a->getIdAffiliation() ?>">Voir</a>
        <?php if ($estAdmin): ?><a href="?action=affiliationModifier&id=<?= $a->getIdAffiliation() ?>">Modifier</a><?php endif; ?>
        <?php if ($estAdmin): ?><a href="?action=affiliationSupprimer&id=<?= $a->getIdAffiliation() ?>" onclick="return confirm('Tu es sûr ?')">Supprimer</a><?php endif; ?>
    </td>
</tr>
<?php endforeach; ?>
</table>
<a href="index.php">← Retour</a>
<?php require __DIR__ . '/../layout_footer.php'; ?>










