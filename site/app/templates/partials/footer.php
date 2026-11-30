<footer class="rodape">
  <img class="rodape__ondas" src="<?= e(url('assets/img/elementos/ondas-amarelas.webp')) ?>" alt="" aria-hidden="true" width="1200" height="226" loading="lazy">
  <div class="container rodape__grade">
    <div class="rodape__marca">
      <a href="<?= e(url('')) ?>" aria-label="Escola Higienópolis — página inicial"><?= logo('logo-horizontal-negativo', 'rodape__logo', false) ?></a>
      <p><?= e(site('descricao_curta')) ?>.</p>
      <?php $redes = array_filter((array) site('redes')); if ($redes): ?>
      <ul class="rodape__redes">
        <?php foreach ($redes as $rede => $href): ?>
        <li><a href="<?= e($href) ?>" target="_blank" rel="noopener" aria-label="<?= e(ucfirst($rede)) ?>"><?= icon($rede) ?></a></li>
        <?php endforeach ?>
      </ul>
      <?php endif ?>
    </div>
    <?php foreach (site('rodape.colunas') as $col): ?>
    <nav class="rodape__col" aria-label="<?= e($col['titulo']) ?>">
      <h2><?= e($col['titulo']) ?></h2>
      <ul>
        <?php foreach ($col['links'] as [$rot, $href]): ?>
        <li><a href="<?= e(url($href)) ?>"><?= e($rot) ?></a></li>
        <?php endforeach ?>
      </ul>
    </nav>
    <?php endforeach ?>
    <div class="rodape__col rodape__contato">
      <h2>Fale conosco</h2>
      <ul>
        <li><?= icon('pin') ?><span><?= e(site('endereco.linha')) ?></span></li>
        <li><?= icon('whatsapp') ?><a href="<?= e(whatsapp_url((string) site('contato.whatsapp_mensagem'))) ?>" target="_blank" rel="noopener"><?= e(site('contato.telefone')) ?></a></li>
        <li><?= icon('mail') ?><a href="mailto:<?= e(site('contato.email')) ?>"><?= e(site('contato.email')) ?></a></li>
        <?php if (site('horario_atendimento')): ?><li><?= icon('clock') ?><span><?= e(site('horario_atendimento')) ?></span></li><?php endif ?>
      </ul>
    </div>
  </div>
  <div class="container rodape__base">
    <p>© <?= date('Y') ?> <?= e(site('rodape.legal')) ?></p>
    <a href="<?= e(url('politica-de-privacidade')) ?>">Política de Privacidade</a>
  </div>
</footer>
