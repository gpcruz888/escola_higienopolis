<?php /** @var array $c */ ?>
<?= partial('hero', ['h' => $c['hero'], 'tema' => $tema, 'breadcrumbs' => [['A Escola', 'sobre-nos'], ['Infraestrutura', null]]]) ?>

<section class="secao" data-filtro-area>
  <div class="container">
    <div class="cabecalho-secao">
      <h2 class="titulo-secao" data-reveal><?= e($c['espacos_titulo']) ?></h2>
      <div class="filtros" role="group" aria-label="Filtrar espaços" data-filtros hidden>
        <?php foreach ($c['filtros'] as $k => $rot): ?>
        <button type="button" class="filtro<?= $k === 'todos' ? ' is-ativo' : '' ?>" data-filtro="<?= e($k) ?>" aria-pressed="<?= $k === 'todos' ? 'true' : 'false' ?>"><?= e($rot) ?></button>
        <?php endforeach ?>
      </div>
    </div>
    <p class="sr" aria-live="polite" data-filtro-status></p>
    <ul class="espacos" data-galeria>
      <?php $cores = ['laranja', 'rosa', 'roxo', 'amarelo', 'vermelho', 'laranja']; foreach ($c['espacos'] as $i => $esp): ?>
      <li class="espaco espaco--<?= $cores[$i % 6] ?>" data-grupos="<?= e(implode(' ', $esp['grupos'])) ?>" data-reveal>
        <?php if ($esp['foto']): ?>
        <button type="button" class="espaco__midia" data-lightbox="<?= e(foto_url($esp['foto'], 1800)) ?>" data-legenda="<?= e($esp['titulo'] . ' — ' . $esp['texto']) ?>" data-alt="<?= e($esp['foto_alt']) ?>" aria-label="Ampliar foto: <?= e($esp['titulo']) ?>">
          <?= foto($esp['foto'], ['alt' => $esp['foto_alt'], 'pos' => $esp['pos'] ?? null, 'sizes' => '(min-width: 1000px) 400px, (min-width: 640px) 50vw, 100vw']) ?>
          <span class="espaco__zoom" aria-hidden="true"><?= icon('search') ?></span>
        </button>
        <?php else: ?>
        <div class="espaco__midia"><?= placeholder_foto($esp['foto_alt']) ?></div>
        <?php endif ?>
        <div class="espaco__corpo">
          <h3><?= e($esp['titulo']) ?></h3>
          <p><?= t($esp['texto']) ?></p>
        </div>
      </li>
      <?php endforeach ?>
    </ul>
  </div>
</section>

<?= partial('cta', ['cta' => $c['cta'], 'cor' => 'laranja', 'whats' => true]) ?>
<?= partial('lightbox') ?>
