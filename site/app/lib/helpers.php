<?php
declare(strict_types=1);

defined('EH_ROOT') || exit;

/* ---------------------------------------------------------------- config */

function config(string $key, $default = null)
{
    $value = $GLOBALS['EH_CONFIG'] ?? [];
    foreach (explode('.', $key) as $part) {
        if (!is_array($value) || !array_key_exists($part, $value)) {
            return $default;
        }
        $value = $value[$part];
    }
    return $value;
}

/* ---------------------------------------------------------------- conteúdo */

/** Dados institucionais (conteudo/site.php). */
function site(?string $key = null, $default = null)
{
    static $site = null;
    if ($site === null) {
        $site = require EH_CONTENT . '/site.php';
    }
    if ($key === null) {
        return $site;
    }
    $value = $site;
    foreach (explode('.', $key) as $part) {
        if (!is_array($value) || !array_key_exists($part, $value)) {
            return $default;
        }
        $value = $value[$part];
    }
    return $value;
}

/** Conteúdo de uma página (conteudo/paginas/<nome>.php). */
function conteudo(string $pagina): array
{
    $file = EH_CONTENT . '/paginas/' . basename($pagina) . '.php';
    if (!is_file($file)) {
        throw new RuntimeException('Conteúdo não encontrado: ' . $pagina);
    }
    return require $file;
}

/* ---------------------------------------------------------------- saída */

function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Texto com marcação leve permitida no conteúdo: **negrito**, *itálico* e quebras de linha.
 * O texto é escapado antes, então não aceita HTML.
 */
function t(?string $text): string
{
    $html = e($text ?? '');
    $html = preg_replace('/\*\*(.+?)\*\*/su', '<strong>$1</strong>', $html);
    $html = preg_replace('/(?<![\w*])\*(?!\s)(.+?)(?<!\s)\*(?![\w*])/su', '<em>$1</em>', $html);
    return nl2br($html, false);
}

/** Lista de parágrafos (string com linhas em branco ou array) → <p>. */
function paragrafos($text, string $class = ''): string
{
    $parts = is_array($text) ? $text : preg_split('/\n\s*\n/', trim((string) $text));
    $out = '';
    foreach ($parts as $p) {
        if (trim((string) $p) === '') {
            continue;
        }
        $out .= '<p' . ($class ? ' class="' . e($class) . '"' : '') . '>' . t(trim((string) $p)) . '</p>';
    }
    return $out;
}

/* ---------------------------------------------------------------- URLs */

/** Caminho base onde o site está instalado (permite instalar em subpasta). */
function base_path(): string
{
    static $base = null;
    if ($base === null) {
        $script = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '/index.php');
        $base = rtrim(str_replace('\\', '/', dirname($script)), '/');
        if ($base === '.' || $base === '/') {
            $base = '';
        }
    }
    return $base;
}

function url(string $path = ''): string
{
    $path = ltrim($path, '/');
    return base_path() . '/' . $path;
}

/** URL absoluta (canonical, Open Graph, sitemap). */
function absolute_url(string $path = ''): string
{
    $base = rtrim((string) config('site.url', ''), '/');
    if ($base === '') {
        $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
            || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
        $host = preg_replace('/[^a-z0-9.\-:]/i', '', $_SERVER['HTTP_HOST'] ?? 'localhost');
        $base = ($https ? 'https' : 'http') . '://' . $host . base_path();
    }
    return $base . '/' . ltrim($path, '/');
}

function asset(string $path): string
{
    $file = EH_ROOT . '/assets/' . ltrim($path, '/');
    $v = is_file($file) ? (string) filemtime($file) : '1';
    return url('assets/' . ltrim($path, '/')) . '?v=' . $v;
}

function current_path(): string
{
    return $GLOBALS['EH_PATH'] ?? '';
}

/** Marca item de menu ativo (prefixo de rota). */
function is_active(string $path): bool
{
    $cur = current_path();
    $path = trim($path, '/');
    if ($path === '') {
        return $cur === '';
    }
    return $cur === $path || strpos($cur . '/', $path . '/') === 0;
}

/* ---------------------------------------------------------------- imagens */

function image_manifest(): array
{
    static $m = null;
    if ($m === null) {
        $file = EH_APP . '/data/imagens.json';
        $m = is_file($file) ? (json_decode((string) file_get_contents($file), true) ?: []) : [];
    }
    return $m;
}

/**
 * <picture> responsivo para uma foto do manifesto.
 * $opts: alt, sizes, class, pos (object-position, ex. "50% 30%"), pos_mobile, loading, ratio
 */
function foto(string $nome, array $opts = []): string
{
    $info = image_manifest()['fotos'][$nome] ?? null;
    $alt = $opts['alt'] ?? '';
    $class = trim('foto ' . ($opts['class'] ?? ''));
    if (!$info) {
        return placeholder_foto($opts['placeholder'] ?? $alt, $class);
    }
    $sizes = $opts['sizes'] ?? '100vw';
    $loading = $opts['loading'] ?? 'lazy';
    $webp = [];
    $jpg = [];
    foreach ($info['widths'] as $w) {
        $webp[] = url("assets/img/fotos/{$nome}-{$w}.webp") . " {$w}w";
        $jpg[] = url("assets/img/fotos/{$nome}-{$w}.jpg") . " {$w}w";
    }
    $default = $info['widths'][min(1, count($info['widths']) - 1)];
    $style = '';
    if (!empty($opts['pos'])) {
        $style .= '--pos:' . $opts['pos'] . ';';
    }
    if (!empty($opts['pos_mobile'])) {
        $style .= '--pos-m:' . $opts['pos_mobile'] . ';';
    }
    $h = (int) round($info['h'] * $default / $info['w']);
    return '<picture class="' . e($class) . '"' . ($style ? ' style="' . e($style) . '"' : '') . '>'
        . '<source type="image/webp" srcset="' . e(implode(', ', $webp)) . '" sizes="' . e($sizes) . '">'
        . '<img src="' . e(url("assets/img/fotos/{$nome}-{$default}.jpg")) . '" srcset="' . e(implode(', ', $jpg)) . '" sizes="' . e($sizes) . '"'
        . ' width="' . $default . '" height="' . $h . '" alt="' . e($alt) . '" loading="' . e($loading) . '" decoding="async"'
        . ($loading === 'eager' ? ' fetchpriority="high"' : '') . '>'
        . '</picture>';
}

/** URL direta de uma foto (Open Graph, lightbox em alta). */
function foto_url(string $nome, int $largura = 1200): string
{
    $info = image_manifest()['fotos'][$nome] ?? null;
    if (!$info) {
        return '';
    }
    $w = $info['widths'][0];
    foreach ($info['widths'] as $cand) {
        if ($cand <= $largura) {
            $w = $cand;
        }
    }
    return url("assets/img/fotos/{$nome}-{$w}.jpg");
}

/** Espaço reservado para foto pendente, com identidade da marca (sem simular conteúdo). */
function placeholder_foto(string $descricao, string $class = 'foto'): string
{
    return '<div class="' . e($class) . ' foto--pendente" role="img" aria-label="' . e('Foto pendente: ' . $descricao) . '">'
        . '<img src="' . e(url('assets/img/elementos/borboleta-vermelha.webp')) . '" alt="" width="120" height="120" loading="lazy">'
        . '<span>Foto em breve</span></div>';
}

/** Elemento gráfico decorativo da marca. */
function elemento(string $nome, string $class = '', array $attrs = []): string
{
    $info = image_manifest()['elementos'][$nome] ?? ['w' => 480, 'h' => 480];
    $extra = '';
    foreach ($attrs as $k => $v) {
        $extra .= ' ' . e($k) . '="' . e($v) . '"';
    }
    return '<img class="deco ' . e($class) . '" src="' . e(url("assets/img/elementos/{$nome}.webp")) . '" alt="" aria-hidden="true"'
        . ' width="' . (int) $info['w'] . '" height="' . (int) $info['h'] . '" loading="lazy" decoding="async"' . $extra . '>';
}

function logo(string $variante = 'logo-horizontal', string $class = '', bool $eager = true): string
{
    $info = image_manifest()['marca'][$variante] ?? ['w' => 720, 'h' => 228];
    return '<picture class="' . e($class) . '"><source type="image/webp" srcset="' . e(url("assets/img/marca/{$variante}.webp")) . '">'
        . '<img src="' . e(url("assets/img/marca/{$variante}.png")) . '" alt="Escola Higienópolis" width="' . (int) $info['w'] . '" height="' . (int) $info['h'] . '"'
        . ($eager ? '' : ' loading="lazy"') . '></picture>';
}

/* ---------------------------------------------------------------- ícones (SVG inline) */

function icon(string $name, string $class = 'icon'): string
{
    static $paths = [
        'whatsapp' => '<path d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2Zm0 18.2a8.2 8.2 0 0 1-4.2-1.1l-.3-.2-3 .8.8-2.9-.2-.3A8.2 8.2 0 1 1 12 20.2Zm4.5-6.1c-.2-.1-1.5-.7-1.7-.8s-.4-.1-.6.1-.7.8-.8 1-.3.2-.5.1a6.7 6.7 0 0 1-3.3-2.9c-.3-.4.2-.4.7-1.4.1-.2 0-.3 0-.4l-.8-1.8c-.2-.5-.4-.4-.6-.4h-.5a1 1 0 0 0-.7.3 3 3 0 0 0-.9 2.2 5.2 5.2 0 0 0 1.1 2.8 11.9 11.9 0 0 0 4.6 4c1.7.7 2.3.8 3.2.7a2.7 2.7 0 0 0 1.8-1.3 2.2 2.2 0 0 0 .2-1.3c-.1-.1-.3-.2-.5-.3Z" fill="currentColor"/>',
        'phone' => '<path d="M6.6 10.8a15.1 15.1 0 0 0 6.6 6.6l2.2-2.2a1 1 0 0 1 1-.2 11.4 11.4 0 0 0 3.6.6 1 1 0 0 1 1 1V20a1 1 0 0 1-1 1A17 17 0 0 1 3 4a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1c0 1.2.2 2.4.6 3.6a1 1 0 0 1-.3 1Z" fill="currentColor"/>',
        'mail' => '<path d="M4 5h16a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2Zm0 2v.4l8 5 8-5V7H4Zm16 2.8-7.5 4.7a1 1 0 0 1-1 0L4 9.8V17h16V9.8Z" fill="currentColor"/>',
        'pin' => '<path d="M12 2a7 7 0 0 1 7 7c0 5.2-7 13-7 13S5 14.2 5 9a7 7 0 0 1 7-7Zm0 4.5A2.5 2.5 0 1 0 12 11.5 2.5 2.5 0 0 0 12 6.5Z" fill="currentColor"/>',
        'clock' => '<path d="M12 2a10 10 0 1 1 0 20 10 10 0 0 1 0-20Zm0 2a8 8 0 1 0 0 16 8 8 0 0 0 0-16Zm1 3v4.6l3.2 1.9-1 1.7L11 12.7V7h2Z" fill="currentColor"/>',
        'arrow' => '<path d="M13.2 5.3 20 12l-6.8 6.7-1.4-1.4 4.3-4.3H4v-2h12.1l-4.3-4.3 1.4-1.4Z" fill="currentColor"/>',
        'chevron' => '<path d="m6.4 8.6 5.6 5.6 5.6-5.6L19 10l-7 7-7-7 1.4-1.4Z" fill="currentColor"/>',
        'search' => '<path d="M10.5 3a7.5 7.5 0 0 1 6 12l4.8 4.8-1.4 1.4-4.8-4.8A7.5 7.5 0 1 1 10.5 3Zm0 2a5.5 5.5 0 1 0 0 11 5.5 5.5 0 0 0 0-11Z" fill="currentColor"/>',
        'close' => '<path d="m6.4 5 5.6 5.6L17.6 5 19 6.4 13.4 12l5.6 5.6-1.4 1.4-5.6-5.6L6.4 19 5 17.6l5.6-5.6L5 6.4 6.4 5Z" fill="currentColor"/>',
        'menu' => '<path d="M3 6h18v2H3V6Zm0 5h18v2H3v-2Zm0 5h18v2H3v-2Z" fill="currentColor"/>',
        'check' => '<path d="m9.5 16.2-4.2-4.2-1.4 1.4 5.6 5.6L21 7.4 19.6 6 9.5 16.2Z" fill="currentColor"/>',
        'instagram' => '<path d="M12 7a5 5 0 1 1 0 10 5 5 0 0 1 0-10Zm0 2a3 3 0 1 0 0 6 3 3 0 0 0 0-6Zm5.5-3.2a1.2 1.2 0 1 1 0 2.4 1.2 1.2 0 0 1 0-2.4ZM12 2c2.7 0 3 0 4.1.1 1 0 1.8.2 2.4.5a5 5 0 0 1 2.9 2.9c.3.6.4 1.4.5 2.4.1 1.1.1 1.4.1 4.1s0 3-.1 4.1c0 1-.2 1.8-.5 2.4a5 5 0 0 1-2.9 2.9c-.6.3-1.4.4-2.4.5-1.1.1-1.4.1-4.1.1s-3 0-4.1-.1c-1 0-1.8-.2-2.4-.5a5 5 0 0 1-2.9-2.9c-.3-.6-.4-1.4-.5-2.4C2 15 2 14.7 2 12s0-3 .1-4.1c0-1 .2-1.8.5-2.4a5 5 0 0 1 2.9-2.9c.6-.3 1.4-.4 2.4-.5C9 2 9.3 2 12 2Zm0 2c-2.6 0-2.9 0-4 .1-.8 0-1.4.2-1.7.3a3 3 0 0 0-1.9 1.9c-.1.3-.3.9-.3 1.7C4 9.1 4 9.4 4 12s0 2.9.1 4c0 .8.2 1.4.3 1.7a3 3 0 0 0 1.9 1.9c.3.1.9.3 1.7.3 1.1.1 1.4.1 4 .1s2.9 0 4-.1c.8 0 1.4-.2 1.7-.3a3 3 0 0 0 1.9-1.9c.1-.3.3-.9.3-1.7.1-1.1.1-1.4.1-4s0-2.9-.1-4c0-.8-.2-1.4-.3-1.7a3 3 0 0 0-1.9-1.9c-.3-.1-.9-.3-1.7-.3C14.9 4 14.6 4 12 4Z" fill="currentColor"/>',
        'facebook' => '<path d="M13.5 22v-8h2.7l.4-3.2h-3.1V8.8c0-.9.3-1.5 1.6-1.5h1.7V4.4a22 22 0 0 0-2.5-.1c-2.4 0-4.1 1.5-4.1 4.2v2.3H7.5V14h2.7v8h3.3Z" fill="currentColor"/>',
        'linkedin' => '<path d="M4.98 3.5a2.5 2.5 0 1 1 0 5 2.5 2.5 0 0 1 0-5ZM3 9.75h4v11.5H3V9.75Zm6.5 0h3.8v1.6h.1c.5-1 1.8-2 3.8-2 4 0 4.8 2.6 4.8 6v5.9h-4v-5.2c0-1.3 0-2.9-1.8-2.9s-2.1 1.4-2.1 2.8v5.3h-4V9.75Z" fill="currentColor"/>',
    ];
    $p = $paths[$name] ?? '';
    return '<svg class="' . e($class) . '" viewBox="0 0 24 24" width="24" height="24" aria-hidden="true" focusable="false">' . $p . '</svg>';
}

/* ---------------------------------------------------------------- contato */

function whatsapp_url(string $mensagem = ''): string
{
    $num = preg_replace('/\D/', '', (string) site('contato.whatsapp'));
    return 'https://wa.me/' . $num . ($mensagem !== '' ? '?text=' . rawurlencode($mensagem) : '');
}

function tel_url(): string
{
    return 'tel:+' . preg_replace('/\D/', '', (string) site('contato.telefone'));
}

/* ---------------------------------------------------------------- render */

function render(string $template, array $vars = []): string
{
    $file = EH_APP . '/templates/' . $template . '.php';
    if (!is_file($file)) {
        throw new RuntimeException('Template não encontrado: ' . $template);
    }
    extract($vars, EXTR_SKIP);
    ob_start();
    try {
        include $file;
    } catch (Throwable $ex) {
        ob_end_clean();
        throw $ex;
    }
    return (string) ob_get_clean();
}

function partial(string $name, array $vars = []): string
{
    return render('partials/' . $name, $vars);
}

/**
 * Renderiza uma página completa dentro do layout.
 * $meta: title, description, image (nome de foto), canonical, type, noindex, schema (array JSON-LD)
 */
function page(string $template, array $vars = [], array $meta = [], int $status = 200): void
{
    http_response_code($status);
    $body = render('paginas/' . $template, $vars);
    echo render('layout', ['body' => $body, 'meta' => $meta, 'tema' => $vars['tema'] ?? 'vermelho']);
}

/* ---------------------------------------------------------------- sessão / http */

function session_start_safe(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }
    $secure = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
    session_name('eh_sessao');
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => base_path() ?: '/',
        'secure' => $secure,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    $dir = EH_STORAGE . '/sessions';
    if (is_dir($dir) && is_writable($dir)) {
        session_save_path($dir);
    }
    session_start();
}

function flash_set(string $key, $value): void
{
    session_start_safe();
    $_SESSION['_flash'][$key] = $value;
}

function flash_get(string $key, $default = null)
{
    if (session_status() !== PHP_SESSION_ACTIVE && !isset($_COOKIE['eh_sessao'])) {
        return $default;
    }
    session_start_safe();
    $value = $_SESSION['_flash'][$key] ?? $default;
    unset($_SESSION['_flash'][$key]);
    return $value;
}

function redirect(string $to, int $status = 303): void
{
    header('Location: ' . $to, true, $status);
    exit;
}

function wants_json(): bool
{
    return stripos($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json') !== false;
}

function json_response(array $data, int $status = 200): void
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store');
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

/* ---------------------------------------------------------------- texto */

function sem_acentos(string $s): string
{
    static $map = null;
    if ($map === null) {
        $from = ['á','à','â','ã','ä','é','è','ê','ë','í','ì','î','ï','ó','ò','ô','õ','ö','ú','ù','û','ü','ç','ñ',
                 'Á','À','Â','Ã','Ä','É','È','Ê','Ë','Í','Ì','Î','Ï','Ó','Ò','Ô','Õ','Ö','Ú','Ù','Û','Ü','Ç','Ñ'];
        $to = ['a','a','a','a','a','e','e','e','e','i','i','i','i','o','o','o','o','o','u','u','u','u','c','n',
               'A','A','A','A','A','E','E','E','E','I','I','I','I','O','O','O','O','O','U','U','U','U','C','N'];
        $map = array_combine($from, $to);
    }
    return strtr($s, $map);
}

function normalizar_busca(string $s): string
{
    return mb_strtolower(sem_acentos($s));
}

function data_extenso(string $ymd): string
{
    $meses = ['janeiro','fevereiro','março','abril','maio','junho','julho','agosto','setembro','outubro','novembro','dezembro'];
    $ts = strtotime($ymd);
    if (!$ts) {
        return '';
    }
    return (int) date('j', $ts) . ' de ' . $meses[(int) date('n', $ts) - 1] . ' de ' . date('Y', $ts);
}
