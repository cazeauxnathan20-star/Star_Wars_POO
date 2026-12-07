<?php $pageTitle = 'Favoris Star Wars'; require __DIR__ . '/../layout_header.php'; ?>
<h1><?php if ($estAdmin): ?>Tous les favoris<?php else: ?>Mes favoris<?php endif; ?></h1>
<a href="index.php?action=favoriAjouter">Ajouter un favori</a>
<table border="1">
<tr><th>Utilisateur</th><th>Personnage</th><th>Actions</th></tr>
<?php foreach ($favoris as $f): ?>
<tr>
    <td><?= htmlspecialchars($f->getPseudo()) ?></td>
    <td><?= htmlspecialchars($f->getPrenom() . ' ' . $f->getNom()) ?></td>
    <td>
        <a href="index.php?action=favoriSupprimer&id_user=<?= $f->getIdUser() ?>&id_personnage=<?= $f->getIdPersonnage() ?>" onclick="return confirm('Retirer ce favori ?')">Retirer</a>
    </td>
</tr>
<?php endforeach; ?>
</table>
<a href="index.php">← Retour</a>
<?php require __DIR__ . '/../layout_footer.php'; ?>
