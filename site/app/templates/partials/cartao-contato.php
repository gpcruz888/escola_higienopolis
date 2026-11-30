<?php
/** Cartão "fale com a gente" ao lado dos formulários.
 * @var array $w (titulo, texto, botao) @var string $msg mensagem do WhatsApp @var array $itens lista de 'telefone'|'email'|'endereco' */
$itens = $itens ?? ['telefone', 'email', 'endereco'];
$mapaUrl = 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode((string) site('endereco.mapa_busca'));
$canais = [
    'telefone' => ['phone', 'Telefone', site('contato.telefone_exibicao') ?: site('contato.telefone'), tel_url(), false],
    'email' => ['mail', 'E-mail', site('contato.email'), 'mailto:' . site('contato.email'), false],
    'endereco' => ['pin', 'Endereço', site('endereco.linha'), $mapaUrl, true],
];
?>
<div class="fale-cartao" data-reveal>
  <div class="fale-cartao__topo">
    <span class="fale-cartao__selo" aria-hidden="true"><?= icon('whatsapp') ?></span>
    <div>
      <h3 class="fale-cartao__titulo"><?= e($w['titulo']) ?></h3>
      <p class="fale-cartao__texto"><?= t($w['texto']) ?></p>
    </div>
  </div>
  <a class="fale-cartao__whats" href="<?= e(whatsapp_url($msg)) ?>" target="_blank" rel="noopener">
    <?= icon('whatsapp', 'icon icon--sm') ?><span>Chamar no WhatsApp</span><?= icon('arrow', 'icon icon--sm') ?>
  </a>
  <ul class="fale-cartao__lista">
    <?php foreach ($itens as $k): if (empty($canais[$k][2])) continue; [$ic, $rot, $val, $href, $novaAba] = $canais[$k]; ?>
    <li>
      <a href="<?= e($href) ?>"<?= $novaAba ? ' target="_blank" rel="noopener"' : '' ?>>
        <span class="fale-cartao__icone"><?= icon($ic, 'icon icon--sm') ?></span>
        <span class="fale-cartao__dado"><small><?= e($rot) ?></small><?= e($val) ?></span>
      </a>
    </li>
    <?php endforeach ?>
  </ul>
</div>
