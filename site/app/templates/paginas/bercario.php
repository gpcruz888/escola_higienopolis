<?php /** @var array $c */ ?>
<?= partial('hero', ['h' => $c['hero'], 'tema' => $tema, 'breadcrumbs' => [['Programas', null], ['Berçário', null]]]) ?>

<section class="secao">
  <div class="container duas-colunas duas-colunas--topo">
    <div class="duas-colunas__texto">
      <h2 class="titulo-secao" data-reveal><?= e($c['espacos']['titulo']) ?></h2>
      <?= elemento('borboleta-rosa', 'bercario__borboleta', ['data-flutua' => '']) ?>
    </div>
    <div class="acordeao" data-reveal>
      <?php foreach ($c['espacos']['itens'] as $i => $it): ?>
      <details class="acordeao__item"<?= $i === 0 ? ' open' : '' ?>>
        <summary><span><?= e($it['titulo']) ?></span><span class="acordeao__icone" aria-hidden="true"></span></summary>
        <div class="acordeao__corpo"><p><?= t($it['texto']) ?></p></div>
      </details>
      <?php endforeach ?>
    </div>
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
