<?php /** @var array $c */ ?>
<?= partial('hero', ['h' => $c['hero'], 'tema' => $tema]) ?>

<section class="secao secao--form">
  <div class="container form-layout">
    <aside class="form-layout__lado">
      <h2 class="titulo-secao" data-reveal><?= e($c['processo']['titulo']) ?></h2>
      <ol class="passos" data-reveal>
        <?php foreach ($c['processo']['passos'] as $i => $p): ?>
        <li><span class="passos__num"><?= $i + 1 ?></span><p><?= t($p) ?></p></li>
        <?php endforeach ?>
      </ol>
      <?= partial('cartao-contato', ['w' => $c['whatsapp'], 'msg' => 'Olá! Gostaria de informações sobre matrículas na Escola Higienópolis.', 'itens' => ['email', 'endereco']]) ?>
    </aside>
    <div class="form-layout__form" data-reveal>
      <?= partial('form', ['id' => 'matricula', 'volta' => 'matriculas']) ?>
    </div>
  </div>
</section>
