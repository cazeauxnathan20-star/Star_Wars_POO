<?php $pageTitle = 'Inscription'; require __DIR__ . '/../layout_header.php'; ?>
<h1>Inscription</h1>

<?php if ($erreur != ""): ?>
    <p style="color: #ff6b6b;"><?= $erreur ?></p>
<?php endif; ?>

<form method="POST" action="index.php?action=inscription">
    <label>Pseudo : <input type="text" name="pseudo" required></label><br>
    <label>Email : <input type="email" name="email" required></label><br>
    <label>Mot de passe : <input type="password" name="mot_de_passe" required></label><br>
    <label>Confirmer le mot de passe : <input type="password" name="confirmation" required></label><br>
    <button type="submit">S'inscrire</button>
</form>

<p>Déjà inscrit ? <a href="index.php?action=connexion">Connecte-toi</a></p>
<?php require __DIR__ . '/../layout_footer.php'; ?>
