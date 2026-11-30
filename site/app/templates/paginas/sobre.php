<?php /** @var array $c */ ?>
<?= partial('hero', ['h' => $c['hero'], 'tema' => $tema]) ?>

<?php $f = $c['filosofia']; ?>
<section class="secao secao--creme">
  <?= elemento('ondas-roxas', 'secao__onda-topo') ?>
  <div class="container texto-destaque">
    <h2 class="titulo-secao" data-reveal><?= e($f['titulo']) ?></h2>
    <div class="colunas-texto" data-reveal><?= paragrafos($f['texto']) ?></div>
    <a class="btn btn--roxo" href="<?= e(url($f['cta'][1])) ?>" data-reveal><?= e($f['cta'][0]) ?> <?= icon('arrow', 'icon icon--sm') ?></a>
  </div>
</section>

<?php foreach (['equipe' => 'amarelo', 'infraestrutura' => 'laranja'] as $k => $cor): $s = $c[$k]; ?>
<section class="secao">
  <div class="container duas-colunas<?= $k === 'infraestrutura' ? ' duas-colunas--invertida' : '' ?>">
    <div class="duas-colunas__midia" data-reveal>
      <div class="moldura moldura--<?= e($cor) ?>">
        <?= foto($s['foto'], ['alt' => $s['foto_alt'], 'sizes' => '(min-width: 1000px) 520px, 100vw']) ?>
        <?= elemento('meio-anel-' . ($cor === 'amarelo' ? 'rosa' : 'roxo'), 'moldura__deco') ?>
      </div>
    </div>
    <div class="duas-colunas__texto">
      <h2 class="titulo-secao" data-reveal><?= e($s['titulo']) ?></h2>
      <div data-reveal><?= paragrafos($s['texto'], 'lead') ?></div>
      <a class="btn btn--primario" href="<?= e(url($s['cta'][1])) ?>" data-reveal><?= e($s['cta'][0]) ?> <?= icon('arrow', 'icon icon--sm') ?></a>
    </div>
  </div>
</section>
<?php endforeach ?>

<?= partial('cta', ['cta' => $c['cta'], 'cor' => 'vermelho', 'whats' => true]) ?>
