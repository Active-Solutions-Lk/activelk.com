<?php
/** @var array $card ['title', 'body', 'badge', 'tone', 'cta', 'i', 'side'] */
$tone = $card['tone'] ?? 'light';
$i    = $card['i'] ?? 1;
?>
<article class="card tone-<?= e($tone) ?> as-3d-card" data-i="<?= (int)$i ?>" style="opacity:0">
  <?php if (!empty($card['badge'])): ?>
    <span class="badge"><?= e($card['badge']) ?></span>
  <?php endif; ?>
  
  <h2><?= e($card['title']) ?></h2>
  <p><?= e($card['body']) ?></p>
  
  <?php if (!empty($card['cta'])): ?>
    <?php
      $ctaHref = $card['cta'][1] ?? '#';
      $isExternal = str_starts_with($ctaHref, 'http://') || str_starts_with($ctaHref, 'https://');
      if (str_starts_with($ctaHref, '/')) {
          $ctaHref = url($ctaHref);
      }
    ?>
    <a class="btn" href="<?= e($ctaHref) ?>"<?= $isExternal ? ' target="_blank" rel="noopener noreferrer"' : '' ?>>
      <span><?= e($card['cta'][0] ?? 'Explore') ?></span>
      <?= icon('arrow') ?>
    </a>
  <?php endif; ?>
</article>
