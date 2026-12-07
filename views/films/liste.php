<?php $pageTitle = 'Films Star Wars'; require __DIR__ . '/../layout_header.php'; ?>


<h1>Films Star Wars</h1>
<?php if ($estAdmin): ?><a href="index.php?action=filmAjouter" class="button button--primary" style="display: inline-block; margin-bottom: 1.5rem;">Ajouter un film</a><?php endif; ?>

<div class="home-cards" style="margin-top:1.25rem">
<?php foreach ($films as $f): ?>
  <div class="sw-entity-card">
    <div class="sw-entity-media">
      <img alt="Film <?= htmlspecialchars($f->getTitre() ?? '') ?>" src="<?= htmlspecialchars($f->getImageUrl() ?? '') ?>" loading="lazy">
    </div>
    <div class="sw-entity-body">
      <h3 class="sw-entity-title">Episode <?= $f->getEpisode() ?></h3>
      <p class="sw-entity-subtitle" style="margin:0 0 .5rem;"><?= htmlspecialchars($f->getTitre()) ?></p>
      <p style="margin:0;color:var(--muted);">Sortie : <?= $f->getDateSortie() ?></p>
      <div style="margin-top:0.9rem; display:flex; gap:0.6rem; flex-wrap:wrap;">
        <a href="index.php?action=filmDetail&id=<?= $f->getIdFilm() ?>" class="button button--secondary">Voir</a>
        <?php if ($estAdmin): ?><a href="index.php?action=filmModifier&id=<?= $f->getIdFilm() ?>" class="button button--secondary">Modifier</a><?php endif; ?>
        <?php if ($estAdmin): ?><a href="index.php?action=filmSupprimer&id=<?= $f->getIdFilm() ?>" class="button button--secondary" onclick="return confirm('Sûr ?')">Supprimer</a><?php endif; ?>
      </div>
    </div>
  </div>
<?php endforeach; ?>
</div>


<?php require __DIR__ . '/../layout_footer.php'; ?>











