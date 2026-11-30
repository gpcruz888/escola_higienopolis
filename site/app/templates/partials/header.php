<header class="topo" data-topo>
  <div class="topo__barra container">
    <a class="topo__logo" href="<?= e(url('')) ?>" aria-label="Escola Higienópolis — página inicial">
      <?= logo('logo-horizontal') ?>
    </a>
    <nav class="nav" id="menu-principal" aria-label="Menu principal" data-nav>
      <ul class="nav__lista">
        <?php foreach (site('menu') as $i => $item): $ativo = is_active($item['url']) || (!empty($item['filhos']) && array_filter($item['filhos'], function ($f) { return is_active($f['url']); })); ?>
        <li class="nav__item<?= !empty($item['filhos']) ? ' nav__item--sub' : '' ?>">
          <?php if (!empty($item['filhos'])): ?>
            <button class="nav__link nav__gatilho<?= $ativo ? ' is-ativo' : '' ?>" type="button" aria-expanded="false" aria-controls="sub-<?= $i ?>" data-sub>
              <?= e($item['rotulo']) ?> <?= icon('chevron', 'icon icon--sm') ?>
            </button>
            <div class="nav__sub" id="sub-<?= $i ?>">
              <ul>
                <?php foreach ($item['filhos'] as $f): ?>
                <li><a class="nav__sublink<?= is_active($f['url']) ? ' is-ativo' : '' ?>" href="<?= e(url($f['url'])) ?>"<?= is_active($f['url']) ? ' aria-current="page"' : '' ?>>
                  <span class="nav__ponto" data-cor="<?= e($f['cor'] ?? 'vermelho') ?>"></span>
                  <span><strong><?= e($f['rotulo']) ?></strong><small><?= e($f['resumo'] ?? '') ?></small></span>
                </a></li>
                <?php endforeach ?>
              </ul>
            </div>
          <?php else: ?>
            <a class="nav__link<?= $ativo ? ' is-ativo' : '' ?>" href="<?= e(url($item['url'])) ?>"<?= is_active($item['url']) ? ' aria-current="page"' : '' ?>><?= e($item['rotulo']) ?></a>
          <?php endif ?>
        </li>
        <?php endforeach ?>
      </ul>
      <div class="nav__rodape">
        <a class="btn btn--primario" href="<?= e(url(site('cta_menu.url'))) ?>"><?= e(site('cta_menu.rotulo')) ?></a>
        <a class="nav__contato" href="<?= e(whatsapp_url((string) site('contato.whatsapp_mensagem'))) ?>" target="_blank" rel="noopener"><?= icon('whatsapp') ?> <?= e(site('contato.telefone_exibicao')) ?></a>
      </div>
    </nav>
    <a class="btn btn--primario btn--sm topo__cta" href="<?= e(url(site('cta_menu.url'))) ?>"><?= e(site('cta_menu.rotulo')) ?></a>
    <button class="topo__menu" type="button" aria-expanded="false" aria-controls="menu-principal" data-menu>
      <span class="topo__menu-abrir"><?= icon('menu') ?></span><span class="topo__menu-fechar"><?= icon('close') ?></span>
      <span class="sr">Menu</span>
    </button>
  </div>
</header>
