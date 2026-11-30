<?php /** @var array $c */ $h = $c['hero']; ?>
<section class="hero-home">
  <?= elemento('anel-laranja', 'hero-home__anel1', ['data-flutua' => '']) ?>
  <?= elemento('meio-anel-rosa', 'hero-home__anel2') ?>
  <?= elemento('anel-fino-roxo', 'hero-home__anel3', ['data-flutua' => '']) ?>
  <?= elemento('padrao-amarelo', 'hero-home__padrao') ?>
  <div class="container hero-home__grade">
    <div class="hero-home__texto">
      <h1 class="hero-home__titulo" data-reveal><?= e($h['titulo']) ?></h1>
      <p class="hero-home__lead" data-reveal><?= t($h['texto']) ?></p>
      <div class="acoes" data-reveal>
        <a class="btn btn--amarelo" href="<?= e(url($h['cta_primario'][1])) ?>"><?= e($h['cta_primario'][0]) ?> <?= icon('arrow', 'icon icon--sm') ?></a>
        <a class="btn btn--contorno-branco" href="<?= e($h['cta_secundario'][1]) ?>"><?= e($h['cta_secundario'][0]) ?></a>
      </div>
    </div>
    <div class="hero-home__arte">
      <div class="circulo-foto circulo-foto--amarelo hero-home__foto" data-reveal>
        <?= foto($h['foto'], ['alt' => $h['foto_alt'], 'pos' => $h['foto_pos'], 'sizes' => '(min-width: 1000px) 560px, 86vw', 'loading' => 'eager']) ?>
      </div>
      <?= elemento('borboleta-amarela', 'hero-home__borboleta', ['data-flutua' => '']) ?>
    </div>
  </div>
  <img class="onda-base" src="<?= e(url('assets/img/elementos/ondas-brancas.webp')) ?>" alt="" aria-hidden="true" width="1200" height="226">
</section>

<?php $s = $c['escola']; ?>
<section class="secao secao--escola">
  <div class="container duas-colunas">
    <div class="duas-colunas__midia" data-reveal>
      <div class="moldura moldura--roxo">
        <?= foto($s['foto'], ['alt' => $s['foto_alt'], 'pos' => '50% 30%', 'sizes' => '(min-width: 1000px) 520px, 100vw']) ?>
        <?= elemento('meio-anel-amarelo', 'moldura__deco') ?>
      </div>
      <ul class="numeros">
        <?php foreach ($s['numeros'] as $n): ?>
        <li><strong data-contador><?= e($n['valor']) ?></strong><span><?= e($n['rotulo']) ?></span></li>
        <?php endforeach ?>
      </ul>
    </div>
    <div class="duas-colunas__texto">
      <p class="kicker" data-reveal>Desde <?= e(site('fundacao')) ?></p>
      <h2 class="titulo-secao" data-reveal><?= e($s['titulo']) ?></h2>
      <div data-reveal><?= paragrafos($s['texto'], 'lead') ?></div>
      <a class="btn btn--primario" href="<?= e(url($s['cta'][1])) ?>" data-reveal><?= e($s['cta'][0]) ?> <?= icon('arrow', 'icon icon--sm') ?></a>
    </div>
  </div>
</section>

<?php $d = $c['diferenciais']; ?>
<section class="secao secao--creme secao--diferenciais">
  <?= elemento('ondas-rosas', 'secao__onda-topo') ?>
  <div class="container">
    <h2 class="titulo-secao titulo-secao--centro" data-reveal><?= e($d['titulo']) ?></h2>
    <ul class="cards-cor">
      <?php foreach ($d['itens'] as $i => $it): ?>
      <li class="card-cor card-cor--<?= e($it['cor']) ?>" data-reveal style="--atraso: <?= $i * 90 ?>ms">
        <?= elemento('borboleta-' . ['vermelho' => 'amarela', 'amarelo' => 'vermelha', 'roxo' => 'amarela', 'rosa' => 'roxa'][$it['cor']], 'card-cor__icone') ?>
        <h3><?= e($it['titulo']) ?></h3>
        <p><?= t($it['texto']) ?></p>
      </li>
      <?php endforeach ?>
    </ul>
  </div>
</section>

<?php $p = $c['programas']; ?>
<section class="secao secao--programas" id="programas">
  <div class="container">
    <div class="cabecalho-secao">
      <h2 class="titulo-secao" data-reveal><?= e($p['titulo']) ?></h2>
      <a class="link-seta" href="<?= e(url($p['cta'][1])) ?>" data-reveal><?= e($p['cta'][0]) ?> <?= icon('arrow', 'icon icon--sm') ?></a>
    </div>
    <ul class="programas">
      <?php foreach ($p['itens'] as $i => $it): ?>
      <li class="programa programa--<?= e($it['cor']) ?>" data-reveal style="--atraso: <?= $i * 90 ?>ms">
        <a href="<?= e(url($it['url'])) ?>">
          <div class="programa__midia">
            <?php if ($it['foto']): ?>
              <?= foto($it['foto'], ['alt' => '', 'sizes' => '(min-width: 1000px) 300px, (min-width: 640px) 50vw, 100vw']) ?>
            <?php else: ?>
              <div class="programa__arte" aria-hidden="true"><?= elemento('borboleta-rosa', 'programa__borboleta') ?><?= elemento('anel-fino-roxo', 'programa__anel') ?></div>
            <?php endif ?>
          </div>
          <div class="programa__corpo">
            <h3><?= e($it['titulo']) ?></h3>
            <p><?= e($it['faixa']) ?></p>
            <span class="programa__seta" aria-hidden="true"><?= icon('arrow') ?></span>
          </div>
        </a>
      </li>
      <?php endforeach ?>
    </ul>
  </div>
</section>

<?php $v = $c['vagas']; ?>
<section class="secao secao--vagas">
  <div class="container vagas">
    <div class="vagas__texto" data-reveal>
      <?= elemento('meio-anel-amarelo', 'vagas__deco') ?>
      <h2 class="titulo-secao"><?= e($v['titulo']) ?></h2>
      <p class="lead"><?= t($v['texto']) ?></p>
      <a class="btn btn--amarelo" href="<?= e(url($v['cta'][1])) ?>"><?= e($v['cta'][0]) ?> <?= icon('arrow', 'icon icon--sm') ?></a>
    </div>
    <div class="vagas__foto" data-reveal>
      <div class="circulo-foto circulo-foto--rosa">
        <?= foto($v['foto'], ['alt' => $v['foto_alt'], 'pos' => '55% 50%', 'sizes' => '(min-width: 1000px) 440px, 80vw']) ?>
      </div>
    </div>
  </div>
</section>

<?php $posts = array_slice(Blog::all(), 0, 3, true); if ($posts): ?>
<section class="secao secao--creme">
  <div class="container">
    <div class="cabecalho-secao">
      <h2 class="titulo-secao" data-reveal>Do nosso blog</h2>
      <a class="link-seta" href="<?= e(url('blog')) ?>" data-reveal>Ver todos os artigos <?= icon('arrow', 'icon icon--sm') ?></a>
    </div>
    <div class="posts">
      <?php foreach ($posts as $post): ?><?= partial('post-card', ['p' => $post]) ?><?php endforeach ?>
    </div>
  </div>
</section>
<?php endif ?>

<section class="secao secao--contato-home">
  <div class="container contato-home" data-reveal>
    <h2 class="titulo-secao"><?= e($c['contato']['titulo']) ?></h2>
    <ul class="contato-lista">
      <li><?= icon('pin') ?><span><?= e(site('endereco.linha')) ?></span></li>
      <li><?= icon('whatsapp') ?><a href="<?= e(whatsapp_url((string) site('contato.whatsapp_mensagem'))) ?>" target="_blank" rel="noopener"><?= e(site('contato.telefone')) ?></a></li>
      <li><?= icon('mail') ?><a href="mailto:<?= e(site('contato.email')) ?>"><?= e(site('contato.email')) ?></a></li>
    </ul>
    <?php $redes = array_filter((array) site('redes')); if ($redes): ?>
    <ul class="redes">
      <?php foreach ($redes as $rede => $href): ?><li><a href="<?= e($href) ?>" target="_blank" rel="noopener"><?= icon($rede) ?> <?= e(ucfirst($rede)) ?></a></li><?php endforeach ?>
    </ul>
    <?php endif ?>
    <a class="btn btn--primario" href="<?= e(url('contato')) ?>">Ver mapa e formulário <?= icon('arrow', 'icon icon--sm') ?></a>
  </div>
</section>
