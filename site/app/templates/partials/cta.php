<?php
/** Faixa de chamada para ação. @var array $cta (titulo, texto, botao[rotulo, url]) @var string $cor */
$cor = $cor ?? 'vermelho';
$botao = $cta['botao'] ?? null;
?>
<section class="cta-faixa cta-faixa--<?= e($cor) ?>">
  <?= elemento('anel-amarelo', 'cta-faixa__anel', ['data-flutua' => '']) ?>
  <?= elemento('meio-anel-rosa', 'cta-faixa__meio') ?>
  <?= elemento('circulo-laranja', 'cta-faixa__bola', ['data-flutua' => '']) ?>
  <div class="container cta-faixa__conteudo" data-reveal>
    <img class="cta-faixa__simbolo" src="<?= e(url('assets/img/marca/simbolo-branco.webp')) ?>" alt="" aria-hidden="true" width="274" height="289" loading="lazy">
    <h2><?= t($cta['titulo']) ?></h2>
    <?php if (!empty($cta['texto'])): ?><p><?= t($cta['texto']) ?></p><?php endif ?>
    <?php if ($botao): ?>
    <div class="acoes acoes--centro">
      <a class="btn btn--branco" href="<?= e(url($botao[1])) ?>"><?= e($botao[0]) ?> <?= icon('arrow', 'icon icon--sm') ?></a>
      <?php if (!empty($whats)): ?>
      <a class="btn btn--contorno-branco" href="<?= e(whatsapp_url((string) site('contato.whatsapp_mensagem'))) ?>" target="_blank" rel="noopener"><?= icon('whatsapp', 'icon icon--sm') ?> WhatsApp</a>
      <?php endif ?>
    </div>
    <?php endif ?>
  </div>
</section>
