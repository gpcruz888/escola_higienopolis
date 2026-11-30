<?php /** @var array $c @var ?array $cat @var string $busca @var array $pag */
$h = $c['hero'];
if ($cat) { $h = ['kicker' => 'Blog', 'titulo' => $cat['nome'], 'texto' => $cat['descricao'] ?? '']; }
$catSlug = $cat['slug'] ?? null;
?>
<?= partial('hero', ['h' => $h, 'tema' => $cat['cor'] ?? $tema, 'breadcrumbs' => $cat ? [['Blog', 'blog'], [$cat['nome'], null]] : []]) ?>

<section class="secao secao--blog">
  <div class="container">
    <div class="blog-barra">
      <nav class="filtros filtros--links" aria-label="Categorias do blog">
        <a class="filtro<?= !$cat ? ' is-ativo' : '' ?>" href="<?= e(Blog::url(null, 1, $busca)) ?>"<?= !$cat ? ' aria-current="page"' : '' ?>>Todos</a>
        <?php foreach (Blog::categorias() as $slug => $ct): $n = count(Blog::query($slug)); ?>
        <a class="filtro filtro--<?= e($ct['cor']) ?><?= $catSlug === $slug ? ' is-ativo' : '' ?>" href="<?= e(Blog::url($slug, 1, $busca)) ?>"<?= $catSlug === $slug ? ' aria-current="page"' : '' ?>><?= e($ct['nome']) ?> <span class="filtro__n"><?= $n ?></span></a>
        <?php endforeach ?>
      </nav>
      <form class="busca" role="search" action="<?= e($catSlug ? url('blog/categoria/' . $catSlug) : url('blog')) ?>" method="get">
        <label class="sr" for="busca-blog"><?= e($c['busca_placeholder']) ?></label>
        <input type="search" id="busca-blog" name="busca" value="<?= e($busca) ?>" placeholder="<?= e($c['busca_placeholder']) ?>" maxlength="80">
        <button type="submit" aria-label="Buscar"><?= icon('search') ?></button>
      </form>
    </div>

    <?php if ($busca !== ''): ?>
    <p class="blog-resultado" role="status">
      <?= $pag['total'] ?> <?= $pag['total'] === 1 ? 'artigo encontrado' : 'artigos encontrados' ?> para “<strong><?= e($busca) ?></strong>”<?= $cat ? ' em ' . e($cat['nome']) : '' ?>.
      <a href="<?= e(Blog::url($catSlug)) ?>">Limpar busca</a>
    </p>
    <?php endif ?>

    <?php if ($pag['items']): ?>
    <div class="posts">
      <?php foreach ($pag['items'] as $p): ?><?= partial('post-card', ['p' => $p]) ?><?php endforeach ?>
    </div>
    <?php else: ?>
    <div class="vazio">
      <?= elemento('borboleta-laranja', 'vazio__icone') ?>
      <p><?= e($c['vazio']) ?></p>
      <a class="btn btn--contorno" href="<?= e(url('blog')) ?>">Ver todos os artigos</a>
    </div>
    <?php endif ?>

    <?php if ($pag['paginas'] > 1): ?>
    <nav class="paginacao" aria-label="Paginação">
      <?php if ($pag['pagina'] > 1): ?><a class="paginacao__seta" href="<?= e(Blog::url($catSlug, $pag['pagina'] - 1, $busca)) ?>" rel="prev">Anterior</a><?php endif ?>
      <ol>
        <?php for ($i = 1; $i <= $pag['paginas']; $i++): ?>
        <li><?php if ($i === $pag['pagina']): ?><span aria-current="page"><?= $i ?></span><?php else: ?><a href="<?= e(Blog::url($catSlug, $i, $busca)) ?>"><?= $i ?></a><?php endif ?></li>
        <?php endfor ?>
      </ol>
      <?php if ($pag['pagina'] < $pag['paginas']): ?><a class="paginacao__seta" href="<?= e(Blog::url($catSlug, $pag['pagina'] + 1, $busca)) ?>" rel="next">Próxima</a><?php endif ?>
    </nav>
    <?php endif ?>
  </div>
</section>
