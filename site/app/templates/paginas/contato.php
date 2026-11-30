<?php /** @var array $c */ $q = rawurlencode((string) site('endereco.mapa_busca')); ?>
<?= partial('hero', ['h' => $c['hero'], 'tema' => $tema]) ?>

<section class="secao secao--form">
  <div class="container form-layout">
    <aside class="form-layout__lado">
      <ul class="cartoes-contato" data-reveal>
        <li class="cartao-contato cartao-contato--verde">
          <?= icon('whatsapp') ?><div><h2>WhatsApp e telefone</h2>
          <p><a href="<?= e(whatsapp_url((string) site('contato.whatsapp_mensagem'))) ?>" target="_blank" rel="noopener"><?= e(site('contato.telefone')) ?></a></p></div>
        </li>
        <li class="cartao-contato">
          <?= icon('mail') ?><div><h2>E-mail</h2><p><a href="mailto:<?= e(site('contato.email')) ?>"><?= e(site('contato.email')) ?></a></p></div>
        </li>
        <li class="cartao-contato">
          <?= icon('pin') ?><div><h2>Endereço</h2><p><?= e(site('endereco.linha')) ?></p></div>
        </li>
        <?php if (site('horario_atendimento')): ?>
        <li class="cartao-contato">
          <?= icon('clock') ?><div><h2>Horário de atendimento</h2><p><?= e(site('horario_atendimento')) ?></p></div>
        </li>
        <?php endif ?>
      </ul>
      <?php $redes = array_filter((array) site('redes')); if ($redes): ?>
      <ul class="redes" data-reveal>
        <?php foreach ($redes as $rede => $href): ?><li><a href="<?= e($href) ?>" target="_blank" rel="noopener"><?= icon($rede) ?> <?= e(ucfirst($rede)) ?></a></li><?php endforeach ?>
      </ul>
      <?php endif ?>
    </aside>
    <div class="form-layout__form" data-reveal>
      <?= partial('form', ['id' => 'contato', 'volta' => 'contato']) ?>
    </div>
  </div>
</section>

<section class="secao secao--creme" id="mapa">
  <div class="container">
    <h2 class="titulo-secao" data-reveal><?= e($c['mapa']['titulo']) ?></h2>
    <div class="mapa" data-mapa data-src="https://www.google.com/maps?q=<?= e($q) ?>&amp;output=embed" data-reveal>
      <div class="mapa__capa">
        <?= elemento('padrao-roxo', 'mapa__padrao') ?>
        <?= icon('pin', 'icon mapa__pin') ?>
        <p><strong><?= e(site('endereco.linha')) ?></strong></p>
        <p class="mapa__aviso"><?= e($c['mapa']['aviso']) ?></p>
        <div class="acoes acoes--centro">
          <button class="btn btn--roxo" type="button" data-mapa-carregar><?= e($c['mapa']['botao']) ?></button>
          <a class="btn btn--contorno" href="https://www.google.com/maps/search/?api=1&amp;query=<?= e($q) ?>" target="_blank" rel="noopener">Abrir no Google Maps</a>
        </div>
      </div>
    </div>
  </div>
</section>
