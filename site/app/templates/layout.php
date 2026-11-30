<?php
/** @var string $body  @var array $meta  @var string $tema */
$title = $meta['title'] ?? site('nome');
$desc = $meta['description'] ?? '';
$canonical = $meta['canonical'] ?? null;
$canonicalAbs = $canonical ? absolute_url(ltrim(substr($canonical, strlen(base_path())), '/')) : absolute_url(current_path());
$img = !empty($meta['image']) ? foto_url($meta['image'], 1200) : '';
$ogImage = $img ? absolute_url(ltrim(substr($img, strlen(base_path())), '/')) : absolute_url('assets/img/marca/og-padrao.jpg');
$noindex = !empty($meta['noindex']) || config('site.noindex');
$org = [
    '@context' => 'https://schema.org',
    '@type' => 'Preschool',
    'name' => site('nome'),
    'url' => absolute_url(''),
    'logo' => absolute_url('assets/img/marca/logo-selo.png'),
    'image' => absolute_url('assets/img/marca/og-padrao.jpg'),
    'telephone' => site('contato.telefone'),
    'email' => site('contato.email'),
    'foundingDate' => site('fundacao'),
    'address' => [
        '@type' => 'PostalAddress',
        'streetAddress' => site('endereco.logradouro'),
        'addressLocality' => site('endereco.cidade'),
        'addressRegion' => site('endereco.uf'),
        'postalCode' => site('endereco.cep'),
        'addressCountry' => 'BR',
    ],
    'sameAs' => array_values(array_filter((array) site('redes'))),
];
?><!doctype html>
<html lang="pt-BR">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title) ?></title>
<?php if ($desc): ?><meta name="description" content="<?= e($desc) ?>"><?php endif ?>
<?php if ($noindex): ?><meta name="robots" content="noindex, nofollow"><?php endif ?>
<link rel="canonical" href="<?= e($canonicalAbs) ?>">
<meta property="og:locale" content="pt_BR">
<meta property="og:site_name" content="<?= e(site('nome')) ?>">
<meta property="og:type" content="<?= e($meta['type'] ?? 'website') ?>">
<meta property="og:title" content="<?= e($title) ?>">
<?php if ($desc): ?><meta property="og:description" content="<?= e($desc) ?>"><?php endif ?>
<meta property="og:url" content="<?= e($canonicalAbs) ?>">
<meta property="og:image" content="<?= e($ogImage) ?>">
<meta name="twitter:card" content="summary_large_image">
<meta name="theme-color" content="#AD0E0A">
<link rel="icon" type="image/png" sizes="32x32" href="<?= e(asset('img/marca/favicon-32.png')) ?>">
<link rel="apple-touch-icon" href="<?= e(asset('img/marca/apple-touch-icon.png')) ?>">
<link rel="preload" href="<?= e(url('assets/fonts/axiforma-regular.woff2')) ?>" as="font" type="font/woff2" crossorigin>
<link rel="preload" href="<?= e(url('assets/fonts/axiforma-extrabold.woff2')) ?>" as="font" type="font/woff2" crossorigin>
<link rel="stylesheet" href="<?= e(asset('css/site.css')) ?>">
<script>document.documentElement.classList.add('js');</script>
<script type="application/ld+json"><?= json_encode($org, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) ?></script>
<?php if (!empty($meta['schema'])): ?><script type="application/ld+json"><?= json_encode($meta['schema'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) ?></script><?php endif ?>
<script src="<?= e(asset('js/site.js')) ?>" defer></script>
</head>
<body data-tema="<?= e($tema) ?>">
<?= partial('carregamento') ?>
<a class="pular" href="#conteudo">Pular para o conteúdo</a>
<?= partial('header') ?>
<main id="conteudo" tabindex="-1">
<?= $body ?>
</main>
<?= partial('footer') ?>
<a class="whats-flutuante" href="<?= e(whatsapp_url((string) site('contato.whatsapp_mensagem'))) ?>" target="_blank" rel="noopener" aria-label="Conversar com a escola pelo WhatsApp">
  <?= icon('whatsapp') ?><span>WhatsApp</span>
</a>
</body>
</html>
