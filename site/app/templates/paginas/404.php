<?php /** @var array $c */ ?>
<section class="erro404">
  <?= elemento('anel-roxo', 'erro404__anel', ['data-flutua' => '']) ?>
  <?= elemento('meio-anel-amarelo', 'erro404__meio', ['data-flutua' => '']) ?>
  <div class="container erro404__conteudo">
    <?= elemento('borboleta-vermelha', 'erro404__borboleta', ['data-flutua' => '']) ?>
    <p class="kicker">Erro 404</p>
    <h1 class="hero-int__titulo"><?= e($c['titulo']) ?></h1>
    <p class="lead"><?= e($c['texto']) ?></p>
    <div class="acoes acoes--centro">
      <a class="btn btn--primario" href="<?= e(url('')) ?>">Ir para o início</a>
      <a class="btn btn--contorno" href="<?= e(url('agende-uma-visita')) ?>">Agende uma visita</a>
      <a class="btn btn--contorno" href="<?= e(url('blog')) ?>">Blog</a>
    </div>
  </div>
</section>
