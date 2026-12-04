<?php $pageTitle = 'Modifier un utilisateur'; require __DIR__ . '/../layout_header.php'; ?>
<h1>Modifier <?= htmlspecialchars($utilisateur['pseudo']) ?></h1>
<form method="POST" action="index.php?action=utilisateurModifier&id=<?= $utilisateur['id_user'] ?>">
    <label>Pseudo : <input type="text" name="pseudo" value="<?= htmlspecialchars($utilisateur['pseudo']) ?>" required></label><br>
    <label>Email : <input type="email" name="email" value="<?= htmlspecialchars($utilisateur['email']) ?>" required></label><br>
    <label>Nouveau mot de passe (laisser vide pour ne pas changer) : <input type="password" name="mot_de_passe"></label><br>
    <label>Rôle :
        <select name="role">
            <option value="user" <?php if ($utilisateur['role'] == 'user') echo 'selected'; ?>>Utilisateur</option>
            <option value="admin" <?php if ($utilisateur['role'] == 'admin') echo 'selected'; ?>>Admin</option>
        </select>
    </label><br>
    <button type="submit">Enregistrer</button>
</form>
<a href="index.php?action=utilisateurListe">← Retour</a>
<?php require __DIR__ . '/../layout_footer.php'; ?>
