<?php /** @var array $p */ $cat = Blog::categoria($p['categoria']); ?>
<article class="post-card" data-reveal>
  <a class="post-card__img" href="<?= e(url('blog/' . $p['slug'])) ?>" tabindex="-1" aria-hidden="true">
    <?= $p['imagem'] ? foto($p['imagem'], ['alt' => '', 'pos' => $p['imagem_pos'] ?: null, 'sizes' => '(min-width: 1000px) 380px, (min-width: 640px) 50vw, 100vw']) : placeholder_foto($p['titulo']) ?>
  </a>
  <div class="post-card__corpo">
    <?php if ($cat): ?><a class="etiqueta etiqueta--<?= e($cat['cor']) ?>" href="<?= e(Blog::url($cat['slug'])) ?>"><?= e($cat['nome']) ?></a><?php endif ?>
    <h3 class="post-card__titulo"><a href="<?= e(url('blog/' . $p['slug'])) ?>"><?= e($p['titulo']) ?></a></h3>
    <p><?= e($p['descricao']) ?></p>
    <p class="post-card__meta"><?= icon('clock', 'icon icon--sm') ?><?= $p['data'] ? e(data_extenso($p['data'])) . ' · ' : '' ?><?= (int) $p['leitura'] ?> min de leitura</p>
  </div>
</article>
