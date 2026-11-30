<?php /** @var array $c */ $h = $c['hero']; ?>
<section class="hero-home">
  <?= elemento('anel-laranja', 'hero-home__anel1', ['data-flutua' => '']) ?>
  <?= elemento('anel-fino-roxo', 'hero-home__anel3', ['data-flutua' => '']) ?>
  <?= elemento('borboleta-amarela', 'hero-home__borboleta-mini', ['data-flutua' => '']) ?>
  <?= elemento('padrao-amarelo', 'hero-home__padrao') ?>
  <div class="container hero-home__grade">
    <div class="hero-home__texto">
      <?php
      $linhasTitulo = (array) $h['titulo'];
      $sublinhado = '<span class="hero-home__destaque">' . e($h['destaque']) . '<svg class="hero-home__traco" viewBox="0 0 300 24" preserveAspectRatio="none" aria-hidden="true"><path d="M4 17 C 70 6, 170 4, 296 14" /></svg></span>';
      ?>
      <?php if (!empty($h['kicker'])): ?><p class="hero-home__kicker" data-reveal><?= e($h['kicker']) ?></p><?php endif ?>
      <h1 class="hero-home__titulo" data-reveal>
        <?php foreach ($linhasTitulo as $linha): ?><span class="hero-home__linha"><?= str_replace(e($h['destaque']), $sublinhado, e($linha)) ?></span><?php endforeach ?>
      </h1>
      <p class="hero-home__lead" data-reveal><?= nl2br(e($h['texto'])) ?></p>
      <div class="hero-home__acoes" data-reveal>
        <a class="btn btn--amarelo btn--hero" href="<?= e(url($h['cta_primario'][1])) ?>"><?= e($h['cta_primario'][0]) ?> <?= icon('arrow', 'icon icon--sm') ?></a>
        <a class="hero-home__link" href="<?= e(url($h['cta_secundario'][1])) ?>"><?= e($h['cta_secundario'][0]) ?> <?= icon('arrow', 'icon icon--sm') ?></a>
      </div>
      <?php if (!empty($h['assinatura'])): ?><p class="hero-home__assinatura" data-reveal><span aria-hidden="true"></span><?= e($h['assinatura']) ?></p><?php endif ?>
    </div>
    <div class="hero-home__arte">
      <div class="circulo-foto circulo-foto--amarelo hero-home__foto" data-reveal>
        <?= foto($h['foto'], ['alt' => $h['foto_alt'], 'pos' => $h['foto_pos'], 'sizes' => '(min-width: 1000px) 560px, 86vw', 'loading' => 'eager']) ?>
      </div>
      <?= elemento('borboleta-amarela', 'hero-home__borboleta', ['data-flutua' => '']) ?>
    </div>
  </div>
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

<?php $v = $c['vagas'];
  // destaca o ano (última palavra numérica do título) em amarelo
  $tituloVagas = $v['titulo']; $anoVagas = '';
  if (preg_match('/^(.*?)\s+(\d{4})$/u', $tituloVagas, $m)) { $tituloVagas = $m[1]; $anoVagas = $m[2]; }
  $fotosVagas = array_values($v['fotos']); $totalVagas = count($fotosVagas); ?>
<section class="secao secao--vagas">
  <div class="container">
    <div class="vagas">
      <div class="vagas__texto" data-reveal>
        <h2 class="vagas__titulo"><span class="vagas__linha"><?= e($tituloVagas) ?></span><?php if ($anoVagas !== ''): ?> <span class="vagas__ano"><?= e($anoVagas) ?></span><?php endif ?></h2>
        <p class="vagas__lead"><?= t($v['texto']) ?></p>
        <a class="btn btn--amarelo vagas__cta" href="<?= e(url($v['cta'][1])) ?>"><?= e($v['cta'][0]) ?> <?= icon('arrow', 'icon icon--sm') ?></a>
        <?php if ($totalVagas > 1): ?>
        <ul class="vagas__miniaturas">
          <?php foreach ($fotosVagas as $i => [$nome]): ?>
          <li><button type="button" class="vagas__mini<?= $i === 0 ? ' is-ativo' : '' ?>" data-ir="<?= $i ?>" aria-label="Ver foto <?= $i + 1 ?>"<?= $i === 0 ? ' aria-current="true"' : '' ?>><?= foto($nome, ['alt' => '', 'sizes' => '64px']) ?></button></li>
          <?php endforeach ?>
        </ul>
        <?php endif ?>
      </div>
      <div class="vagas__midia" data-reveal>
        <?= elemento('meio-anel-amarelo', 'vagas__arco') ?>
        <div class="vagas__foto" data-carrossel role="region" aria-roledescription="carrossel" aria-label="Fotos da escola">
          <?php foreach ($fotosVagas as $i => [$nome, $alt]): ?>
          <div class="vagas__slide<?= $i === 0 ? ' is-ativo' : '' ?>" data-slide role="group" aria-roledescription="slide" aria-label="<?= $i + 1 ?> de <?= $totalVagas ?>"<?= $i === 0 ? '' : ' aria-hidden="true"' ?>>
            <?= foto($nome, ['alt' => $alt, 'sizes' => '(min-width: 1100px) 520px, 92vw']) ?>
          </div>
          <?php endforeach ?>
          <?php if ($totalVagas > 1): ?>
          <div class="vagas__controles">
            <button type="button" class="vagas__nav vagas__nav--ant" data-ant aria-label="Foto anterior"><?= icon('arrow', 'icon icon--sm') ?></button>
            <span class="vagas__contador" aria-live="polite"><b data-atual>1</b> / <?= $totalVagas ?></span>
            <button type="button" class="vagas__nav" data-prox aria-label="Próxima foto"><?= icon('arrow', 'icon icon--sm') ?></button>
            <span class="vagas__progresso" aria-hidden="true"><i data-barra></i></span>
          </div>
          <?php endif ?>
        </div>
      </div>
    </div>
  </div>
</section>

<?php $posts = array_values(array_slice(Blog::all(), 0, 3, true)); if ($posts):
  $leitura = function (array $p): string {
      return '<span class="blog-home__tempo">' . icon('clock', 'icon icon--sm') . (int) $p['leitura'] . ' min de leitura</span>';
  }; ?>
<section class="secao secao--creme blog-home">
  <?= elemento('ondas-amarelas', 'blog-home__ondas') ?>
  <div class="container">
    <div class="blog-home__cabecalho" data-reveal>
      <div>
        <h2 class="titulo-secao">Do nosso blog</h2>
      </div>
      <a class="link-seta" href="<?= e(url('blog')) ?>">Ver todos os artigos <?= icon('arrow', 'icon icon--sm') ?></a>
    </div>
    <div class="blog-home__grade">
      <?php $d = $posts[0]; $cat = Blog::categoria($d['categoria']); $cor = $cat['cor'] ?? 'vermelho'; ?>
      <article class="blog-destaque" data-cor="<?= e($cor) ?>" data-reveal>
        <a class="blog-destaque__img" href="<?= e(url('blog/' . $d['slug'])) ?>" tabindex="-1" aria-hidden="true">
          <?= $d['imagem'] ? foto($d['imagem'], ['alt' => '', 'pos' => $d['imagem_pos'] ?: null, 'sizes' => '(min-width: 1000px) 620px, 100vw']) : placeholder_foto($d['titulo']) ?>
        </a>
        <div class="blog-destaque__corpo">
          <?php if ($cat): ?><a class="etiqueta etiqueta--<?= e($cor) ?>" href="<?= e(Blog::url($cat['slug'])) ?>"><?= e($cat['nome']) ?></a><?php endif ?>
          <h3 class="blog-destaque__titulo"><a href="<?= e(url('blog/' . $d['slug'])) ?>"><?= e($d['titulo']) ?></a></h3>
          <p><?= e($d['descricao']) ?></p>
          <?= $leitura($d) ?>
        </div>
      </article>
      <?php if (count($posts) > 1): ?>
      <div class="blog-home__lado">
      <ul class="blog-lista">
        <?php foreach (array_slice($posts, 1) as $p): $cat = Blog::categoria($p['categoria']); $cor = $cat['cor'] ?? 'vermelho'; ?>
        <li class="blog-item" data-cor="<?= e($cor) ?>" data-reveal>
          <a class="blog-item__img" href="<?= e(url('blog/' . $p['slug'])) ?>" tabindex="-1" aria-hidden="true">
            <?= $p['imagem'] ? foto($p['imagem'], ['alt' => '', 'pos' => $p['imagem_pos'] ?: null, 'sizes' => '180px']) : placeholder_foto($p['titulo']) ?>
          </a>
          <div class="blog-item__corpo">
            <?php if ($cat): ?><a class="etiqueta etiqueta--<?= e($cor) ?>" href="<?= e(Blog::url($cat['slug'])) ?>"><?= e($cat['nome']) ?></a><?php endif ?>
            <h3 class="blog-item__titulo"><a href="<?= e(url('blog/' . $p['slug'])) ?>"><?= e($p['titulo']) ?></a></h3>
            <?= $leitura($p) ?>
          </div>
          <a class="blog-item__seta" href="<?= e(url('blog/' . $p['slug'])) ?>" tabindex="-1" aria-hidden="true"><?= icon('arrow', 'icon icon--sm') ?></a>
        </li>
        <?php endforeach ?>
      </ul>
      <?php endif ?>
      <aside class="blog-convite" data-reveal>
        <?= elemento('borboleta-amarela', 'blog-convite__borboleta') ?>
        <p class="blog-convite__titulo">Dicas e reflexões para acompanhar cada fase da infância</p>
        <ul class="blog-convite__temas">
          <?php foreach (Blog::categorias() as $slug => $cat): ?>
          <li><a href="<?= e(Blog::url($slug)) ?>"><?= e($cat['nome']) ?></a></li>
          <?php endforeach ?>
        </ul>
        <a class="btn btn--amarelo btn--sm" href="<?= e(url('blog')) ?>">Ver todos os artigos <?= icon('arrow', 'icon icon--sm') ?></a>
      </aside>
      </div>
    </div>
  </div>
</section>
<?php endif ?>

<?php $mapaUrl = 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode((string) site('endereco.mapa_busca')); ?>
<section class="secao fale-home">
  <div class="container fale-home__grade">
    <div class="fale-home__info" data-reveal>
      <h2 class="titulo-secao"><?= e($c['contato']['titulo']) ?></h2>
      <p class="fale-home__lead">Entre em contato pelo WhatsApp ou telefone e tire todas as suas dúvidas diretamente com nossa equipe.</p>
      <ul class="fale-canais">
        <li>
          <a class="fale-canal fale-canal--whats" href="<?= e(whatsapp_url((string) site('contato.whatsapp_mensagem'))) ?>" target="_blank" rel="noopener">
            <span class="fale-canal__icone"><?= icon('whatsapp') ?></span>
            <span class="fale-canal__texto"><small>WhatsApp e telefone</small><strong><?= e(site('contato.telefone_exibicao') ?: site('contato.telefone')) ?></strong></span>
            <span class="fale-canal__acao" aria-hidden="true"><?= icon('arrow', 'icon icon--sm') ?></span>
          </a>
        </li>
        <li>
          <a class="fale-canal fale-canal--mail" href="mailto:<?= e(site('contato.email')) ?>">
            <span class="fale-canal__icone"><?= icon('mail') ?></span>
            <span class="fale-canal__texto"><small>E-mail</small><strong><?= e(site('contato.email')) ?></strong></span>
            <span class="fale-canal__acao" aria-hidden="true"><?= icon('arrow', 'icon icon--sm') ?></span>
          </a>
        </li>
        <li>
          <a class="fale-canal fale-canal--pin" href="<?= e($mapaUrl) ?>" target="_blank" rel="noopener">
            <span class="fale-canal__icone"><?= icon('pin') ?></span>
            <span class="fale-canal__texto"><small>Endereço · abrir no mapa</small><strong><?= e(site('endereco.linha')) ?></strong></span>
            <span class="fale-canal__acao" aria-hidden="true"><?= icon('arrow', 'icon icon--sm') ?></span>
          </a>
        </li>
      </ul>
      <div class="fale-home__acoes">
        <a class="btn btn--primario" href="<?= e(url('agende-uma-visita')) ?>">Agende uma visita <?= icon('arrow', 'icon icon--sm') ?></a>
        <a class="link-seta" href="<?= e(url('contato')) ?>">Ver mapa e formulário <?= icon('arrow', 'icon icon--sm') ?></a>
      </div>
      <?php $redes = array_filter((array) site('redes')); if ($redes): ?>
      <ul class="fale-redes">
        <?php foreach ($redes as $rede => $href): ?><li><a href="<?= e($href) ?>" target="_blank" rel="noopener" aria-label="<?= e(ucfirst($rede)) ?>"><?= icon($rede) ?></a></li><?php endforeach ?>
      </ul>
      <?php endif ?>
    </div>
    <figure class="fale-home__midia" data-reveal>
      <?= elemento('meio-anel-rosa', 'fale-home__arco') ?>
      <div class="fale-home__foto"><?= foto('fachada-escola', ['alt' => 'Fachada da Escola Higienópolis na Av. Angélica, 1143', 'sizes' => '(min-width: 1000px) 540px, 92vw']) ?></div>
      <figcaption class="fale-home__selo"><?= icon('pin') ?><span><strong>Av. Angélica, 1143</strong>Higienópolis · São Paulo</span></figcaption>
    </figure>
  </div>
</section>
