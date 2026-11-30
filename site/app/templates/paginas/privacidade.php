<?php /** @var array $c */ $ctl = $c['controlador']; ?>
<?= partial('hero', ['h' => $c['hero'], 'tema' => $tema]) ?>
<section class="secao">
  <div class="container artigo__conteudo prosa">
    <?php foreach ($c['secoes'] as $s): ?>
      <h2><?= e($s['titulo']) ?></h2>
      <?= Markdown::toHtml($s['texto']) ?>
    <?php endforeach ?>
    <h2>Controlador e contato</h2>
    <p><strong><?= e($ctl['razao_social'] ?: $ctl['nome']) ?></strong><?= $ctl['cnpj'] ? ' — CNPJ ' . e($ctl['cnpj']) : '' ?><br>
    <?= e(site('endereco.linha')) ?><br>
    <?php if ($ctl['encarregado']): ?>Encarregado(a) pelo tratamento de dados: <?= e($ctl['encarregado']) ?><br><?php endif ?>
    E-mail: <a href="mailto:<?= e($ctl['email_privacidade']) ?>"><?= e($ctl['email_privacidade']) ?></a></p>
    <?php if ($c['atualizacao']): ?><p class="nota">Última atualização: <?= e($c['atualizacao']) ?></p><?php endif ?>
  </div>
</section>
