<?php
/** Cabeçalho das páginas internas. @var array $h  ($h: kicker, titulo, texto, foto, foto_alt, foto_pos) */
$cores = ['vermelho' => 'amarelo', 'laranja' => 'roxo', 'amarelo' => 'vermelho', 'roxo' => 'amarelo', 'rosa' => 'roxo'];
$tema = $tema ?? 'vermelho';
$contraste = $cores[$tema] ?? 'amarelo';
?>
<section class="hero-int<?= empty($h['foto']) ? ' hero-int--sem-foto' : '' ?>">
  <?= elemento('padrao-' . ($tema === 'amarelo' ? 'amarelo' : ($tema === 'rosa' ? 'rosa' : ($tema === 'laranja' ? 'laranja' : ($tema === 'roxo' ? 'roxo' : 'vermelho')))), 'hero-int__padrao') ?>
  <div class="container hero-int__grade">
    <div class="hero-int__texto">
      <?php if (!empty($breadcrumbs)): ?>
      <nav class="migalhas" aria-label="Você está em">
        <ol>
          <li><a href="<?= e(url('')) ?>">Início</a></li>
          <?php foreach ($breadcrumbs as [$rot, $href]): ?>
          <li><?php if ($href !== null): ?><a href="<?= e(url($href)) ?>"><?= e($rot) ?></a><?php else: ?><span aria-current="page"><?= e($rot) ?></span><?php endif ?></li>
          <?php endforeach ?>
        </ol>
      </nav>
      <?php elseif (!empty($h['kicker'])): ?>
      <p class="kicker" data-reveal><?= e($h['kicker']) ?></p>
      <?php endif ?>
      <h1 class="hero-int__titulo" data-reveal><?= t($h['titulo']) ?></h1>
      <?php if (!empty($h['texto'])): ?>
      <div class="hero-int__lead" data-reveal><?= paragrafos($h['texto']) ?></div>
      <?php endif ?>
      <?php if (!empty($acoes)): ?><div class="acoes" data-reveal><?= $acoes ?></div><?php endif ?>
    </div>
    <div class="hero-int__arte" aria-hidden="<?= empty($h['foto']) ? 'true' : 'false' ?>">
      <?= elemento('meio-anel-' . $contraste, 'hero-int__meio-anel', ['data-flutua' => '']) ?>
      <?= elemento('circulo-' . $contraste, 'hero-int__bolinha', ['data-flutua' => '']) ?>
      <?php if (!empty($h['foto'])): ?>
      <div class="circulo-foto circulo-foto--<?= e($tema) ?>">
        <?= foto($h['foto'], ['alt' => $h['foto_alt'] ?? '', 'pos' => $h['foto_pos'] ?? null, 'sizes' => '(min-width: 1000px) 520px, 80vw', 'loading' => 'eager']) ?>
      </div>
      <?php else: ?>
      <div class="hero-int__simbolo">
        <?= elemento('anel-' . $tema, 'hero-int__anel') ?>
        <?= elemento('borboleta-' . ['vermelho' => 'vermelha', 'laranja' => 'laranja', 'amarelo' => 'amarela', 'roxo' => 'roxa', 'rosa' => 'rosa'][$tema], 'hero-int__borboleta', ['data-flutua' => '']) ?>
      </div>
      <?php endif ?>
    </div>
  </div>
</section>
