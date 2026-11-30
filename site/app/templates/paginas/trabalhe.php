<?php /** @var array $c */ ?>
<?= partial('hero', ['h' => $c['hero'], 'tema' => $tema]) ?>

<section class="secao secao--form">
  <div class="container form-layout">
    <aside class="form-layout__lado">
      <h2 class="titulo-secao" data-reveal><?= e($c['cultura']['titulo']) ?></h2>
      <ul class="valores valores--lista" data-reveal>
        <?php foreach ($c['cultura']['itens'] as $i => $v): ?>
        <li><?= elemento('borboleta-' . ['vermelha', 'laranja', 'amarela', 'roxa', 'rosa', 'vermelha'][$i % 6], 'valores__icone') ?><span><?= e($v) ?></span></li>
        <?php endforeach ?>
      </ul>
      <div class="cartao-vagas" data-reveal>
        <h3>Vagas</h3>
        <?php if ($c['vagas']): ?>
        <ul><?php foreach ($c['vagas'] as $v): ?><li><strong><?= e($v['titulo']) ?></strong><?= !empty($v['detalhes']) ? ' — ' . e($v['detalhes']) : '' ?></li><?php endforeach ?></ul>
        <?php else: ?>
        <p><?= e($c['sem_vagas']) ?></p>
        <?php endif ?>
      </div>
    </aside>
    <div class="form-layout__form" data-reveal>
      <?= partial('form', ['id' => 'trabalhe', 'volta' => 'trabalhe-conosco']) ?>
    </div>
  </div>
</section>
