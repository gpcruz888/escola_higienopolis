<?php /** @var array $c */ ?>
<?= partial('hero', ['h' => $c['hero'], 'tema' => $tema, 'breadcrumbs' => [['A Escola', 'sobre-nos'], ['Nossa equipe', null]]]) ?>

<?php if (!empty($c['membros'])): ?>
<section class="secao">
  <div class="container">
    <ul class="equipe">
      <?php foreach ($c['membros'] as $m): ?>
      <li class="membro" data-reveal>
        <div class="circulo-foto circulo-foto--amarelo"><?= foto($m['foto'] ?? '', ['alt' => $m['nome'], 'placeholder' => $m['nome'], 'sizes' => '240px']) ?></div>
        <h3><?= e($m['nome']) ?></h3>
        <?php if (!empty($m['cargo'])): ?><p class="membro__cargo"><?= e($m['cargo']) ?></p><?php endif ?>
        <?php if (!empty($m['bio'])): ?><p><?= t($m['bio']) ?></p><?php endif ?>
      </li>
      <?php endforeach ?>
    </ul>
  </div>
</section>
<?php endif ?>

<section class="secao secao--creme">
  <div class="container faixa-simples" data-reveal>
    <div>
      <h2 class="titulo-secao"><?= e($c['trabalhe']['titulo']) ?></h2>
      <p class="lead"><?= t($c['trabalhe']['texto']) ?></p>
    </div>
    <a class="btn btn--roxo" href="<?= e(url($c['trabalhe']['botao'][1])) ?>"><?= e($c['trabalhe']['botao'][0]) ?> <?= icon('arrow', 'icon icon--sm') ?></a>
  </div>
</section>

<?= partial('cta', ['cta' => $c['cta'], 'cor' => 'vermelho', 'whats' => true]) ?>
