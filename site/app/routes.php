<?php
declare(strict_types=1);

defined('EH_ROOT') || exit;

/** Páginas estáticas: rota => [template, arquivo de conteúdo]. */
function eh_pages(): array
{
    return [
        '' => ['home', 'home'],
        'sobre-nos' => ['sobre', 'sobre'],
        'filosofia' => ['filosofia', 'filosofia'],
        'nossa-equipe' => ['equipe', 'equipe'],
        'infraestrutura' => ['infraestrutura', 'infraestrutura'],
        'bercario' => ['bercario', 'bercario'],
        'educacao-infantil' => ['educacao-infantil', 'educacao-infantil'],
        'periodo-integral' => ['periodo-integral', 'periodo-integral'],
        'atividades-extras' => ['atividades-extras', 'atividades-extras'],
        'matriculas' => ['matriculas', 'matriculas'],
        'agende-uma-visita' => ['visita', 'visita'],
        'contato' => ['contato', 'contato'],
        'trabalhe-conosco' => ['trabalhe', 'trabalhe'],
        'politica-de-privacidade' => ['privacidade', 'privacidade'],
    ];
}

function eh_dispatch(): void
{
    $uri = (string) parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
    $uri = rawurldecode($uri);
    $base = base_path();
    if ($base !== '' && strpos($uri, $base) === 0) {
        $uri = substr($uri, strlen($base));
    }
    $path = trim($uri, '/');
    if ($path === 'index.php') {
        $path = '';
    }

    // HTTPS obrigatório (opcional via configuração)
    if (config('site.force_https') && empty($_SERVER['HTTPS']) && ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') !== 'https' && PHP_SAPI !== 'cli-server') {
        redirect('https://' . ($_SERVER['HTTP_HOST'] ?? '') . ($_SERVER['REQUEST_URI'] ?? '/'), 301);
    }

    // Diretórios físicos (ex.: /assets/) não são páginas: evita laço com o DirectorySlash do Apache
    if ($path !== '' && is_dir(EH_ROOT . '/' . $path)) {
        $GLOBALS['EH_PATH'] = $path;
        eh_not_found();
        return;
    }

    // URL canônica sem barra final
    if ($uri !== '/' && $uri !== '' && substr($uri, -1) === '/' && ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'GET') {
        $qs = $_SERVER['QUERY_STRING'] ?? '';
        redirect(url($path) . ($qs !== '' ? '?' . $qs : ''), 301);
    }

    $GLOBALS['EH_PATH'] = $path;
    header('X-Content-Type-Options: nosniff');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header('X-Frame-Options: SAMEORIGIN');
    header('Permissions-Policy: camera=(), microphone=(), geolocation=()');
    if (config('site.noindex')) {
        header('X-Robots-Tag: noindex, nofollow');
    }

    try {
        if (preg_match('#^enviar/([a-z]+)$#', $path, $m)) {
            Forms::handle($m[1]);
            return;
        }
        if ($path === 'sitemap.xml') {
            eh_sitemap();
            return;
        }
        if ($path === 'robots.txt') {
            eh_robots();
            return;
        }
        if ($path === 'blog' || preg_match('#^blog/categoria/([a-z0-9\-]+)$#', $path, $m)) {
            eh_blog_index($m[1] ?? null);
            return;
        }
        if (preg_match('#^blog/([a-z0-9\-]+)$#', $path, $m)) {
            eh_blog_post($m[1]);
            return;
        }
        $pages = eh_pages();
        if (isset($pages[$path])) {
            [$tpl, $content] = $pages[$path];
            $c = conteudo($content);
            $vars = ['c' => $c, 'tema' => $c['tema'] ?? 'vermelho'];
            if (!empty($c['formulario'])) {
                header('Cache-Control: no-store');
            }
            page($tpl, $vars, $c['seo'] ?? []);
            return;
        }
        eh_not_found();
    } catch (Throwable $ex) {
        error_log('[Escola Higienópolis] ' . $ex->getMessage() . ' em ' . $ex->getFile() . ':' . $ex->getLine());
        if (config('site.debug')) {
            throw $ex;
        }
        if (!headers_sent()) {
            http_response_code(500);
        }
        echo render('erro', ['codigo' => 500]);
    }
}

function eh_not_found(): void
{
    $c = conteudo('404');
    page('404', ['c' => $c, 'tema' => 'roxo'], ['title' => $c['seo']['title'], 'noindex' => true], 404);
}

function eh_blog_index(?string $categoria): void
{
    $cat = null;
    if ($categoria !== null) {
        $cat = Blog::categoria($categoria);
        if (!$cat) {
            eh_not_found();
            return;
        }
    }
    $busca = trim(mb_substr((string) ($_GET['busca'] ?? ''), 0, 80));
    $pagina = max(1, (int) ($_GET['pagina'] ?? 1));
    $posts = Blog::query($categoria, $busca);
    $pag = Blog::paginate($posts, $pagina);
    if ($pagina > $pag['paginas'] && $pag['total'] > 0) {
        eh_not_found();
        return;
    }
    $c = conteudo('blog');
    $seo = $c['seo'];
    if ($cat) {
        $seo['title'] = $cat['nome'] . ' | Blog | Escola Higienópolis';
        $seo['description'] = $cat['descricao'] ?? $seo['description'];
        $seo['canonical'] = Blog::url($categoria, $pag['pagina']);
    } else {
        $seo['canonical'] = Blog::url(null, $pag['pagina']);
    }
    if ($busca !== '') {
        $seo['noindex'] = true;
    }
    if ($pag['pagina'] > 1) {
        $seo['title'] = 'Página ' . $pag['pagina'] . ' — ' . $seo['title'];
    }
    page('blog', ['c' => $c, 'cat' => $cat, 'busca' => $busca, 'pag' => $pag, 'tema' => 'laranja'], $seo);
}

function eh_blog_post(string $slug): void
{
    $post = Blog::find($slug);
    if (!$post) {
        eh_not_found();
        return;
    }
    $cat = Blog::categoria($post['categoria']);
    $seo = [
        'title' => $post['titulo_seo'] . ' | Escola Higienópolis',
        'description' => $post['descricao'],
        'image' => $post['imagem'],
        'type' => 'article',
        'schema' => array_filter([
            '@context' => 'https://schema.org',
            '@type' => 'BlogPosting',
            'headline' => $post['titulo'],
            'description' => $post['descricao'],
            'image' => $post['imagem'] ? absolute_url(ltrim(substr(foto_url($post['imagem'], 1200), strlen(base_path())), '/')) : null,
            'datePublished' => $post['data'] ?: null,
            'mainEntityOfPage' => absolute_url('blog/' . $slug),
            'publisher' => ['@type' => 'Organization', 'name' => 'Escola Higienópolis'],
        ]),
    ];
    page('artigo', ['post' => $post, 'cat' => $cat, 'c' => conteudo('blog'), 'tema' => $cat['cor'] ?? 'laranja'], $seo);
}

function eh_sitemap(): void
{
    header('Content-Type: application/xml; charset=utf-8');
    $urls = [];
    foreach (array_keys(eh_pages()) as $p) {
        $urls[] = absolute_url($p);
    }
    $urls[] = absolute_url('blog');
    foreach (Blog::categorias() as $slug => $cat) {
        if (Blog::query($slug)) {
            $urls[] = absolute_url('blog/categoria/' . $slug);
        }
    }
    foreach (Blog::all() as $slug => $p) {
        $urls[] = absolute_url('blog/' . $slug);
    }
    echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
    echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
    foreach ($urls as $u) {
        echo '  <url><loc>' . e($u) . "</loc></url>\n";
    }
    echo '</urlset>';
}

function eh_robots(): void
{
    header('Content-Type: text/plain; charset=utf-8');
    if (config('site.noindex')) {
        echo "User-agent: *\nDisallow: /\n";
        return;
    }
    echo "User-agent: *\nDisallow: /enviar/\nAllow: /\n\nSitemap: " . absolute_url('sitemap.xml') . "\n";
}
