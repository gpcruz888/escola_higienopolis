<?php /** Galeria com lightbox. @var array $itens (foto, alt, legenda) */ ?>
<ul class="galeria" data-galeria data-reveal>
  <?php foreach ($itens as $i => $g): ?>
  <li class="galeria__item galeria__item--<?= $i ?>">
    <button type="button" data-lightbox="<?= e(foto_url($g['foto'], 1800)) ?>" data-legenda="<?= e($g['legenda'] ?? '') ?>" data-alt="<?= e($g['alt']) ?>" aria-label="Ampliar foto: <?= e($g['legenda'] ?? $g['alt']) ?>">
      <?= foto($g['foto'], ['alt' => $g['alt'], 'pos' => $g['pos'] ?? null, 'sizes' => '(min-width: 1000px) 280px, 50vw']) ?>
      <?php if (!empty($g['legenda'])): ?><span class="galeria__legenda"><?= e($g['legenda']) ?></span><?php endif ?>
    </button>
  </li>
  <?php endforeach ?>
</ul>
