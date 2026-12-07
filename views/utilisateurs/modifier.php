<?php $pageTitle = 'Modifier un utilisateur'; require __DIR__ . '/../layout_header.php'; ?>
<h1>Modifier <?= htmlspecialchars($utilisateur->getPseudo()) ?></h1>
<form method="POST" action="index.php?action=utilisateurModifier&id=<?= $utilisateur->getIdUser() ?>">
    <label>Pseudo : <input type="text" name="pseudo" value="<?= htmlspecialchars($utilisateur->getPseudo()) ?>" required></label><br>
    <label>Email : <input type="email" name="email" value="<?= htmlspecialchars($utilisateur->getEmail()) ?>" required></label><br>
    <label>Nouveau mot de passe (laisser vide pour ne pas changer) : <input type="password" name="mot_de_passe"></label><br>
    <label>Rôle :
        <select name="role">
            <option value="user" <?php if ($utilisateur->getRole() == 'user') echo 'selected'; ?>>Utilisateur</option>
            <option value="admin" <?php if ($utilisateur->getRole() == 'admin') echo 'selected'; ?>>Admin</option>
        </select>
    </label><br>
    <button type="submit">Enregistrer</button>
</form>
<a href="index.php?action=utilisateurListe">← Retour</a>
<?php require __DIR__ . '/../layout_footer.php'; ?>
