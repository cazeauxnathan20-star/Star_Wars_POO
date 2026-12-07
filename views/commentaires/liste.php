<?php $pageTitle = 'Commentaires'; require __DIR__ . '/../layout_header.php'; ?>
<h1>Commentaires</h1>

<?php if ($estConnecte): ?>
    <a href="index.php?action=commentaireAjouter">Ajouter un commentaire</a>
<?php else: ?>
    <p><a href="index.php?action=connexion">Connecte-toi</a> pour écrire un commentaire.</p>
<?php endif; ?>

<table border="1">
<tr>
    <th>Utilisateur</th>
    <th>Personnage</th>
    <th>Contenu</th>
    <?php if ($estAdmin): ?><th>Action</th><?php endif; ?>
</tr>

<?php foreach ($commentaires as $c): ?>
<tr>
    <td><?= htmlspecialchars($c->getPseudo() ?? '') ?></td>
    <td><?= htmlspecialchars(($c->getPrenom() ?? '') . ' ' . ($c->getNom() ?? '')) ?></td>
    <td><?= htmlspecialchars($c->getContenu()) ?></td>
    <?php if ($estAdmin): ?>
    <td>
        <a href="index.php?action=commentaireSupprimer&id=<?= $c->getIdCommentaire() ?>" onclick="return confirm('Supprimer ?')">Supprimer</a>
    </td>
    <?php endif; ?>
</tr>
<?php endforeach; ?>
</table>

<a href="index.php">← Retour</a>
<?php require __DIR__ . '/../layout_footer.php'; ?>
