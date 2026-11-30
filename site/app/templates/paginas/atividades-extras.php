<?php /** @var array $c */ ?>
<?= partial('hero', ['h' => $c['hero'], 'tema' => $tema, 'breadcrumbs' => [['Programas', null], ['Atividades Extras', null]]]) ?>

<section class="secao">
  <div class="container">
    <h2 class="titulo-secao" data-reveal><?= e($c['atividades_titulo']) ?></h2>
    <ul class="atividades">
      <?php foreach ($c['atividades'] as $i => $a): ?>
      <li class="atividade atividade--<?= e($a['cor']) ?><?= $a['foto'] ? ' atividade--foto' : '' ?>" data-reveal style="--atraso: <?= $i * 80 ?>ms">
        <?php if ($a['foto']): ?>
        <div class="atividade__midia"><div class="circulo-foto circulo-foto--branco"><?= foto($a['foto'], ['alt' => $a['foto_alt'], 'pos' => $a['pos'] ?? null, 'sizes' => '(min-width: 1000px) 280px, 60vw']) ?></div></div>
        <?php else: ?>
        <?= elemento('anel-fino-' . ($a['cor'] === 'amarelo' ? 'roxo' : 'amarelo'), 'atividade__anel') ?>
        <?php endif ?>
        <h3><?= e($a['titulo']) ?></h3>
        <p><?= t($a['texto']) ?></p>
      </li>
      <?php endforeach ?>
    </ul>
  </div>
</section>

<?= partial('cta', ['cta' => $c['cta'], 'cor' => 'roxo', 'whats' => true]) ?>
