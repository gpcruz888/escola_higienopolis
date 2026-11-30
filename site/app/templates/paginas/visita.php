<?php /** @var array $c */ ?>
<?= partial('hero', ['h' => $c['hero'] + ['foto' => 'fachada-escola', 'foto_alt' => 'Fachada da Escola Higienópolis', 'foto_pos' => '50% 55%'], 'tema' => $tema]) ?>

<section class="secao secao--form">
  <div class="container form-layout">
    <aside class="form-layout__lado">
      <div class="aviso" data-reveal><?= icon('clock') ?><p><?= t($c['aviso']) ?></p></div>
      <?= partial('cartao-contato', ['w' => $c['whatsapp'], 'msg' => 'Olá! Gostaria de agendar uma visita à Escola Higienópolis.', 'itens' => ['telefone', 'endereco']]) ?>
    </aside>
    <div class="form-layout__form" data-reveal>
      <?= partial('form', ['id' => 'visita', 'volta' => 'agende-uma-visita']) ?>
    </div>
  </div>
</section>
