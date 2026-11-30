<?php /** @var array $c */ ?>
<?= partial('hero', ['h' => $c['hero'], 'tema' => $tema, 'breadcrumbs' => [['Programas', null], ['Educação Infantil', null]]]) ?>

<?php $tu = $c['turmas']; ?>
<section class="secao">
  <div class="container">
    <h2 class="titulo-secao" data-reveal><?= e($tu['titulo']) ?></h2>
    <p class="lead" data-reveal><?= t($tu['texto']) ?></p>
    <ul class="turmas">
      <?php foreach ($tu['itens'] as $i => $it): ?>
      <li class="turma turma--<?= e($it['cor']) ?>" data-reveal style="--atraso: <?= $i * 90 ?>ms">
        <strong><?= e($it['sigla']) ?></strong><span><?= e($it['texto']) ?></span>
      </li>
      <?php endforeach ?>
    </ul>
  </div>
</section>

<?php $ex = $c['experiencia']; ?>
<section class="secao secao--creme">
  <?= elemento('ondas-amarelas', 'secao__onda-topo') ?>
  <div class="container duas-colunas duas-colunas--topo">
    <div>
      <h2 class="titulo-secao" data-reveal><?= e($ex['titulo']) ?></h2>
      <ul class="lista-check" data-reveal>
        <?php foreach ($ex['itens'] as $it): ?><li><?= icon('check') ?><span><?= e($it) ?></span></li><?php endforeach ?>
      </ul>
    </div>
    <?= partial('galeria', ['itens' => $c['galeria']]) ?>
  </div>
</section>

<?= partial('cta', ['cta' => $c['cta'], 'cor' => 'vermelho', 'whats' => true]) ?>
<?= partial('lightbox') ?>
