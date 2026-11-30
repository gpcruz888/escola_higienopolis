<?php /** @var array $c */ ?>
<?= partial('hero', ['h' => $c['hero'] + ['foto' => 'fachada-escola', 'foto_alt' => 'Fachada da Escola Higienópolis', 'foto_pos' => '50% 55%'], 'tema' => $tema]) ?>

<section class="secao secao--form">
  <div class="container form-layout">
    <aside class="form-layout__lado">
      <div class="aviso" data-reveal><?= icon('clock') ?><p><?= t($c['aviso']) ?></p></div>
      <div class="cartao-whats" data-reveal>
        <h3><?= e($c['whatsapp']['titulo']) ?></h3>
        <p><?= t($c['whatsapp']['texto']) ?></p>
        <a class="btn btn--whats" href="<?= e(whatsapp_url('Olá! Gostaria de agendar uma visita à Escola Higienópolis.')) ?>" target="_blank" rel="noopener"><?= icon('whatsapp', 'icon icon--sm') ?> <?= e($c['whatsapp']['botao']) ?></a>
        <ul class="contato-lista contato-lista--compacta">
          <li><?= icon('phone') ?><a href="<?= e(tel_url()) ?>"><?= e(site('contato.telefone')) ?></a></li>
          <li><?= icon('pin') ?><span><?= e(site('endereco.linha')) ?></span></li>
        </ul>
      </div>
    </aside>
    <div class="form-layout__form" data-reveal>
      <?= partial('form', ['id' => 'visita', 'volta' => 'agende-uma-visita']) ?>
    </div>
  </div>
</section>
