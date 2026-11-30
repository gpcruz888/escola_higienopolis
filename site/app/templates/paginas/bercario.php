<?php /** @var array $c */ ?>
<?= partial('hero', ['h' => $c['hero'], 'tema' => $tema, 'breadcrumbs' => [['Programas', null], ['Berçário', null]]]) ?>

<section class="secao espacos-bebe">
  <div class="container">
    <div class="espacos-bebe__cabecalho" data-reveal>
      <h2 class="titulo-secao"><?= e($c['espacos']['titulo']) ?></h2>
      <?= elemento('borboleta-rosa', 'espacos-bebe__borboleta', ['data-flutua' => '']) ?>
    </div>
    <ul class="espacos-bebe__grade" data-reveal-grupo>
      <?php foreach ($c['espacos']['itens'] as $i => $it): $temFoto = !empty($it['foto']); ?>
      <li class="espaco-card espaco-card--<?= e($it['cor'] ?? 'rosa') ?> espaco-card--<?= $i + 1 ?><?= $temFoto ? ' espaco-card--foto' : '' ?>" data-reveal>
        <?php if ($temFoto): ?>
        <div class="espaco-card__foto"><?= foto($it['foto'], ['alt' => $it['foto_alt'] ?? '', 'sizes' => '(min-width: 1000px) 420px, 100vw']) ?></div>
        <?php elseif (!empty($it['elemento'])): ?>
        <?= elemento($it['elemento'], 'espaco-card__deco') ?>
        <?php endif ?>
        <div class="espaco-card__corpo">
          <span class="espaco-card__num" aria-hidden="true"><?= sprintf('%02d', $i + 1) ?></span>
          <h3 class="espaco-card__titulo"><?= e($it['titulo']) ?></h3>
          <p><?= t($it['texto']) ?></p>
        </div>
      </li>
      <?php endforeach ?>
    </ul>
  </div>
</section>

<?php $post = Blog::find((string) ($c['blog'] ?? '')); if ($post): ?>
<section class="secao secao--creme">
  <?= elemento('ondas-rosas', 'secao__onda-topo') ?>
  <div class="container">
    <h2 class="titulo-secao" data-reveal>Leia também</h2>
    <div class="posts posts--um"><?= partial('post-card', ['p' => $post]) ?></div>
  </div>
</section>
<?php endif ?>

<?= partial('cta', ['cta' => $c['cta'], 'cor' => 'rosa', 'whats' => true]) ?>
