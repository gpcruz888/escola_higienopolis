<?php
declare(strict_types=1);

defined('EH_ROOT') || exit;

/**
 * Blog baseado em arquivos: conteudo/blog/artigos/<slug>.md
 *
 * Cabeçalho (front matter) de cada arquivo:
 * ---
 * titulo: Título exibido na página (H1)
 * titulo_seo: Título para buscadores (opcional)
 * descricao: Resumo / meta description
 * categoria: slug de uma categoria de conteudo/blog/categorias.php
 * imagem: nome da foto em assets (opcional)
 * imagem_alt: descrição da imagem
 * data: AAAA-MM-DD (opcional; sem data, o artigo não exibe data)
 * ordem: número para ordenar artigos sem data (menor primeiro)
 * publicado: sim | nao
 * ---
 */
final class Blog
{
    /** @var array<string,array>|null */
    private static $posts = null;

    public static function config(): array
    {
        return require EH_CONTENT . '/blog/configuracao.php';
    }

    /** @return array<string,array> slug => categoria */
    public static function categorias(): array
    {
        return self::config()['categorias'];
    }

    public static function categoria(string $slug): ?array
    {
        $cats = self::categorias();
        return isset($cats[$slug]) ? $cats[$slug] + ['slug' => $slug] : null;
    }

    /** Todos os artigos publicados, já ordenados. */
    public static function all(): array
    {
        if (self::$posts !== null) {
            return self::$posts;
        }
        $posts = [];
        foreach (glob(EH_CONTENT . '/blog/artigos/*.md') ?: [] as $file) {
            $post = self::parse($file);
            if ($post && $post['publicado']) {
                $posts[$post['slug']] = $post;
            }
        }
        uasort($posts, function ($a, $b) {
            // com data: mais recentes primeiro; sem data: pela ordem
            if ($a['data'] && $b['data'] && $a['data'] !== $b['data']) {
                return strcmp($b['data'], $a['data']);
            }
            if ($a['data'] && !$b['data']) {
                return -1;
            }
            if (!$a['data'] && $b['data']) {
                return 1;
            }
            return $a['ordem'] <=> $b['ordem'] ?: strcmp($a['titulo'], $b['titulo']);
        });
        return self::$posts = $posts;
    }

    public static function find(string $slug): ?array
    {
        return self::all()[$slug] ?? null;
    }

    /** Filtra por categoria e/ou termo de busca (sem acentos, todas as palavras). */
    public static function query(?string $categoria = null, string $busca = ''): array
    {
        $termos = array_filter(preg_split('/\s+/', normalizar_busca(trim($busca))) ?: [], function ($t) {
            return mb_strlen($t) >= 2;
        });
        $out = [];
        foreach (self::all() as $slug => $p) {
            if ($categoria && $p['categoria'] !== $categoria) {
                continue;
            }
            if ($termos) {
                $hay = $p['_indice'];
                foreach ($termos as $t) {
                    if (strpos($hay, $t) === false) {
                        continue 2;
                    }
                }
            }
            $out[$slug] = $p;
        }
        return $out;
    }

    /** @return array{items: array, pagina: int, paginas: int, total: int} */
    public static function paginate(array $posts, int $pagina, ?int $porPagina = null): array
    {
        $porPagina = $porPagina ?: (int) (self::config()['por_pagina'] ?? 6);
        $total = count($posts);
        $paginas = max(1, (int) ceil($total / $porPagina));
        $pagina = max(1, min($pagina, $paginas));
        return [
            'items' => array_slice($posts, ($pagina - 1) * $porPagina, $porPagina, true),
            'pagina' => $pagina,
            'paginas' => $paginas,
            'total' => $total,
        ];
    }

    public static function relacionados(array $post, int $n = 2): array
    {
        $mesma = [];
        $outras = [];
        foreach (self::all() as $slug => $p) {
            if ($slug === $post['slug']) {
                continue;
            }
            if ($p['categoria'] === $post['categoria']) {
                $mesma[$slug] = $p;
            } else {
                $outras[$slug] = $p;
            }
        }
        return array_slice($mesma + $outras, 0, $n, true);
    }

    private static function parse(string $file): ?array
    {
        $raw = (string) file_get_contents($file);
        $raw = preg_replace('/^\xEF\xBB\xBF/', '', $raw);
        $meta = [];
        $body = $raw;
        if (preg_match('/^---\s*\n(.*?)\n---\s*\n(.*)$/s', str_replace("\r\n", "\n", $raw), $m)) {
            foreach (explode("\n", $m[1]) as $line) {
                if (preg_match('/^([a-z_]+)\s*:\s*(.*)$/', trim($line), $kv)) {
                    $meta[$kv[1]] = trim($kv[2], " \t\"'");
                }
            }
            $body = $m[2];
        }
        $slug = basename($file, '.md');
        if (!preg_match('/^[a-z0-9\-]+$/', $slug) || empty($meta['titulo'])) {
            return null;
        }
        $data = $meta['data'] ?? '';
        if ($data !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $data)) {
            $data = '';
        }
        $texto = trim(strip_tags(Markdown::toHtml($body)));
        $palavras = max(1, count(preg_split('/\s+/u', $texto) ?: []));
        return [
            'slug' => $slug,
            'titulo' => $meta['titulo'],
            'titulo_seo' => $meta['titulo_seo'] ?? $meta['titulo'],
            'descricao' => $meta['descricao'] ?? '',
            'categoria' => $meta['categoria'] ?? '',
            'imagem' => $meta['imagem'] ?? '',
            'imagem_alt' => $meta['imagem_alt'] ?? '',
            'imagem_pos' => $meta['imagem_pos'] ?? '',
            'data' => $data,
            'ordem' => (int) ($meta['ordem'] ?? 100),
            'publicado' => !in_array(strtolower($meta['publicado'] ?? 'sim'), ['nao', 'não', 'false', '0'], true),
            'markdown' => $body,
            'leitura' => max(1, (int) round($palavras / 200)),
            '_indice' => normalizar_busca($meta['titulo'] . ' ' . ($meta['descricao'] ?? '') . ' ' . $texto),
        ];
    }

    public static function url(?string $categoria = null, int $pagina = 1, string $busca = ''): string
    {
        $path = $categoria ? 'blog/categoria/' . $categoria : 'blog';
        $q = [];
        if ($busca !== '') {
            $q['busca'] = $busca;
        }
        if ($pagina > 1) {
            $q['pagina'] = $pagina;
        }
        return url($path) . ($q ? '?' . http_build_query($q) : '');
    }
}
