<?php $pageTitle = 'Connexion'; require __DIR__ . '/../layout_header.php'; ?>
<h1>Connexion</h1>

<?php if ($erreur != ""): ?>
    <p style="color: #ff6b6b;"><?= $erreur ?></p>
<?php endif; ?>

<form method="POST" action="index.php?action=connexion">
    <label>Pseudo : <input type="text" name="pseudo" required></label><br>
    <label>Mot de passe : <input type="password" name="mot_de_passe" required></label><br>
    <button type="submit">Se connecter</button>
</form>

<p>Pas encore de compte ? <a href="index.php?action=inscription">Inscris-toi</a></p>
<?php require __DIR__ . '/../layout_footer.php'; ?>
