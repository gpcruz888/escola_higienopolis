<?php /** @var array $post @var ?array $cat @var array $c */ $rel = Blog::relacionados($post); ?>
<article class="artigo">
  <header class="artigo__topo">
    <?= elemento('meio-anel-' . ($cat['cor'] ?? 'laranja'), 'artigo__deco', ['data-flutua' => '']) ?>
    <div class="container artigo__cabecalho">
      <nav class="migalhas" aria-label="Você está em">
        <ol>
          <li><a href="<?= e(url('')) ?>">Início</a></li>
          <li><a href="<?= e(url('blog')) ?>">Blog</a></li>
          <?php if ($cat): ?><li><a href="<?= e(Blog::url($cat['slug'])) ?>"><?= e($cat['nome']) ?></a></li><?php endif ?>
        </ol>
      </nav>
      <?php if ($cat): ?><a class="etiqueta etiqueta--<?= e($cat['cor']) ?>" href="<?= e(Blog::url($cat['slug'])) ?>"><?= e($cat['nome']) ?></a><?php endif ?>
      <h1 class="artigo__titulo"><?= e($post['titulo']) ?></h1>
      <p class="artigo__resumo"><?= e($post['descricao']) ?></p>
      <p class="artigo__meta"><?= $post['data'] ? '<time datetime="' . e($post['data']) . '">' . e(data_extenso($post['data'])) . '</time> · ' : '' ?><?= (int) $post['leitura'] ?> min de leitura</p>
    </div>
  </header>
  <?php if ($post['imagem']): ?>
  <figure class="container artigo__capa">
    <?= foto($post['imagem'], ['alt' => $post['imagem_alt'], 'pos' => $post['imagem_pos'] ?: null, 'sizes' => '(min-width: 1100px) 1040px, 100vw', 'loading' => 'eager']) ?>
  </figure>
  <?php endif ?>
  <div class="container artigo__conteudo prosa">
    <?= Markdown::toHtml($post['markdown']) ?>
  </div>
  <div class="container artigo__compartilhar">
    <span>Compartilhe:</span>
    <a class="btn btn--whats btn--sm" href="https://wa.me/?text=<?= e(rawurlencode($post['titulo'] . ' — ' . absolute_url('blog/' . $post['slug']))) ?>" target="_blank" rel="noopener"><?= icon('whatsapp', 'icon icon--sm') ?> WhatsApp</a>
    <button class="btn btn--contorno btn--sm" type="button" data-copiar="<?= e(absolute_url('blog/' . $post['slug'])) ?>">Copiar link</button>
  </div>
</article>

<?php if ($rel): ?>
<section class="secao secao--creme">
  <div class="container">
    <h2 class="titulo-secao" data-reveal>Continue lendo</h2>
    <div class="posts posts--dois">
      <?php foreach ($rel as $p): ?><?= partial('post-card', ['p' => $p]) ?><?php endforeach ?>
    </div>
  </div>
</section>
<?php endif ?>
