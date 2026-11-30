<?php /** @var array $c */ ?>
<?= partial('hero', ['h' => $c['hero'], 'tema' => $tema, 'breadcrumbs' => [['A Escola', 'sobre-nos'], ['Filosofia', null]]]) ?>

<section class="secao">
  <div class="container">
    <ul class="dimensoes" aria-label="Dimensões do desenvolvimento integral">
      <?php $cores = ['vermelho', 'laranja', 'amarelo', 'roxo', 'rosa', 'vermelho']; foreach ($c['dimensoes'] as $i => $dim): ?>
      <li class="dimensao dimensao--<?= $cores[$i % 6] ?>" data-reveal style="--atraso: <?= $i * 70 ?>ms"><?= e($dim) ?></li>
      <?php endforeach ?>
    </ul>
    <div class="texto-longo" data-reveal><?= paragrafos($c['texto'], 'lead') ?></div>
  </div>
</section>

<section class="secao secao--creme">
  <?= elemento('ondas-laranjas', 'secao__onda-topo') ?>
  <div class="container blocos-missao">
    <?php foreach (['proposito' => 'roxo', 'missao' => 'vermelho'] as $k => $cor): ?>
    <article class="bloco-citacao bloco-citacao--<?= $cor ?>" data-reveal>
      <?= elemento('borboleta-amarela', 'bloco-citacao__icone') ?>
      <h2><?= e($c[$k]['titulo']) ?></h2>
      <p><?= t($c[$k]['texto']) ?></p>
    </article>
    <?php endforeach ?>
  </div>
  <div class="container">
    <h2 class="titulo-secao titulo-secao--centro" data-reveal><?= e($c['valores']['titulo']) ?></h2>
    <ul class="valores">
      <?php foreach ($c['valores']['itens'] as $i => $v): ?>
      <li data-reveal style="--atraso: <?= $i * 70 ?>ms"><?= elemento('borboleta-' . ['vermelha', 'laranja', 'amarela', 'roxa', 'rosa', 'vermelha'][$i % 6], 'valores__icone') ?><span><?= e($v) ?></span></li>
      <?php endforeach ?>
    </ul>
  </div>
</section>

<?= partial('cta', ['cta' => $c['cta'], 'cor' => 'roxo', 'whats' => true]) ?>
