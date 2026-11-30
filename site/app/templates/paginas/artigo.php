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
      <p class="artigo__meta"><?= $post['data'] ? '<time datetime="' . e($post['data']) . '">' . e(data_extenso($post['data'])) . '</time> · ' : '' ?><?= icon('clock', 'icon icon--sm') ?><?= (int) $post['leitura'] ?> min de leitura</p>
    </div>
  </header>
  <?php if ($post['imagem']): ?>
  <figure class="container artigo__capa">
    <?= foto($post['imagem'], ['alt' => $post['imagem_alt'], 'pos' => $post['imagem_pos'] ?: null, 'sizes' => '(min-width: 1100px) 1040px, 100vw', 'loading' => 'eager']) ?>
  </figure>
  <?php endif ?>
  <?php
  // Reorganiza o HTML do Markdown (mesmo texto) em: introdução, blocos por subtítulo e fecho com chamada.
  $linhas = array_values(array_filter(explode("\n", Markdown::toHtml($post['markdown'])), 'strlen'));
  $intro = []; $blocos = []; $fecho = [];
  // fecho = botão final + a pergunta logo antes dele
  if ($linhas && strpos(end($linhas), 'artigo__cta') !== false) {
      array_unshift($fecho, array_pop($linhas));
      if ($linhas && preg_match('/^<p>.*<\/p>$/us', end($linhas))) array_unshift($fecho, array_pop($linhas));
  }
  foreach ($linhas as $l) {
      if (preg_match('/^<h2 id="([^"]*)">(.*)<\/h2>$/u', $l, $m)) { $blocos[] = ['id' => $m[1], 'titulo' => preg_replace('/^\d+[.)]\s*/u', '', $m[2]), 'corpo' => []]; continue; }
      if ($blocos) $blocos[count($blocos) - 1]['corpo'][] = $l; else $intro[] = $l;
  }
  ?>
  <div class="container artigo__layout">
    <?php if (count($blocos) > 1): ?>
    <aside class="artigo__indice" aria-label="Neste artigo">
      <div class="artigo__indice-caixa">
        <p class="artigo__indice-titulo">Neste artigo</p>
        <ol>
          <?php foreach ($blocos as $i => $b): ?><li><a href="#<?= e($b['id']) ?>" data-indice><span><?= sprintf('%02d', $i + 1) ?></span><?= $b['titulo'] ?></a></li><?php endforeach ?>
        </ol>
        <div class="artigo__progresso" aria-hidden="true"><i data-progresso></i></div>
        <p class="artigo__indice-tempo"><?= icon('clock', 'icon icon--sm') ?><?= (int) $post['leitura'] ?> min de leitura</p>
      </div>
    </aside>
    <?php endif ?>
    <div class="artigo__conteudo prosa" data-artigo>
      <?php if ($intro): ?><div class="artigo-intro"><?= implode("\n", $intro) ?></div><?php endif ?>
      <?php foreach ($blocos as $i => $b): $temLista = (bool) preg_grep('/^<(ul|ol)>/', $b['corpo']); ?>
      <section class="artigo-bloco<?= $temLista ? ' artigo-bloco--lista' : '' ?><?= $i % 2 ? ' artigo-bloco--alt' : '' ?>" id="<?= e($b['id']) ?>" data-reveal>
        <span class="artigo-bloco__num" aria-hidden="true"><?= sprintf('%02d', $i + 1) ?></span>
        <h2><?= $b['titulo'] ?></h2>
        <?= implode("\n", $b['corpo']) ?>
      </section>
      <?php endforeach ?>
      <?php if ($fecho): ?>
      <div class="artigo-fecho" data-reveal>
        <?= elemento('borboleta-amarela', 'artigo-fecho__borboleta') ?>
        <?= str_replace('btn btn--primario', 'btn btn--amarelo', implode("\n", $fecho)) ?>
      </div>
      <?php endif ?>
      <div class="artigo__compartilhar">
        <span>Compartilhe:</span>
        <a class="btn btn--whats btn--sm" href="https://wa.me/?text=<?= e(rawurlencode($post['titulo'] . ' — ' . absolute_url('blog/' . $post['slug']))) ?>" target="_blank" rel="noopener"><?= icon('whatsapp', 'icon icon--sm') ?> WhatsApp</a>
        <button class="btn btn--contorno btn--sm" type="button" data-copiar="<?= e(absolute_url('blog/' . $post['slug'])) ?>">Copiar link</button>
      </div>
    </div>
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
