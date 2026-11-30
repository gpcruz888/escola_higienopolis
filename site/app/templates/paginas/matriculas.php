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
      <div class="cartao-whats" data-reveal>
        <h3><?= e($c['whatsapp']['titulo']) ?></h3>
        <p><?= t($c['whatsapp']['texto']) ?></p>
        <a class="btn btn--whats" href="<?= e(whatsapp_url('Olá! Gostaria de informações sobre matrículas na Escola Higienópolis.')) ?>" target="_blank" rel="noopener"><?= icon('whatsapp', 'icon icon--sm') ?> <?= e($c['whatsapp']['botao']) ?></a>
        <ul class="contato-lista contato-lista--compacta">
          <li><?= icon('mail') ?><a href="mailto:<?= e(site('contato.email')) ?>"><?= e(site('contato.email')) ?></a></li>
          <li><?= icon('pin') ?><span><?= e(site('endereco.linha')) ?></span></li>
        </ul>
      </div>
    </aside>
    <div class="form-layout__form" data-reveal>
      <?= partial('form', ['id' => 'matricula', 'volta' => 'matriculas']) ?>
    </div>
  </div>
</section>
