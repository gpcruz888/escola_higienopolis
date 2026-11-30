<?php /** @var array $c */ ?>
<?= partial('hero', ['h' => $c['hero'], 'tema' => $tema, 'breadcrumbs' => [['Programas', null], ['Período Integral', null]]]) ?>

<?php $m = $c['modalidades']; ?>
<section class="secao">
  <div class="container">
    <h2 class="titulo-secao" data-reveal><?= e($m['titulo']) ?></h2>
    <p class="lead" data-reveal><?= t($m['texto']) ?></p>
    <ul class="pilulas">
      <?php $cores = ['amarelo', 'laranja', 'rosa', 'roxo', 'vermelho']; foreach ($m['itens'] as $i => $it): ?>
      <li class="pilula pilula--<?= $cores[$i % 5] ?>" data-reveal style="--atraso: <?= $i * 70 ?>ms"><?= e($it) ?></li>
      <?php endforeach ?>
    </ul>
  </div>
</section>

<?php $r = $c['rotina']; ?>
<section class="secao secao--creme">
  <?= elemento('ondas-laranjas', 'secao__onda-topo') ?>
  <div class="container duas-colunas duas-colunas--topo">
    <div>
      <h2 class="titulo-secao" data-reveal><?= e($r['titulo']) ?></h2>
      <ol class="linha-rotina" data-reveal>
        <?php foreach ($r['itens'] as $it): ?><li><span><?= e($it) ?></span></li><?php endforeach ?>
      </ol>
    </div>
    <?= partial('galeria', ['itens' => $c['galeria']]) ?>
  </div>
</section>

<?= partial('cta', ['cta' => $c['cta'], 'cor' => 'laranja', 'whats' => true]) ?>
<?= partial('lightbox') ?>
