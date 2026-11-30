<?php
declare(strict_types=1);

defined('EH_ROOT') || exit;

/**
 * Conversor Markdown mínimo e seguro para os artigos do blog.
 * Suporta: ## títulos, parágrafos, listas (- / 1.), > citação, **negrito**, *itálico*,
 * [links](url), ![imagem](nome-da-foto) e [botao: Texto](url). HTML bruto é escapado.
 */
final class Markdown
{
    public static function toHtml(string $md): string
    {
        $md = str_replace(["\r\n", "\r"], "\n", $md);
        $blocks = preg_split('/\n\s*\n/', trim($md));
        $html = [];
        foreach ($blocks as $block) {
            $block = trim($block, "\n");
            if ($block === '') {
                continue;
            }
            if (preg_match('/^(#{2,4})\s+(.+)$/s', $block, $m) && strpos($block, "\n") === false) {
                $lvl = strlen($m[1]);
                $text = trim($m[2]);
                $html[] = "<h{$lvl} id=\"" . e(self::slug($text)) . "\">" . self::inline($text) . "</h{$lvl}>";
                continue;
            }
            $lines = explode("\n", $block);
            if (self::all($lines, '/^\s*[-*]\s+/')) {
                $items = array_map(function ($l) {
                    return '<li>' . self::inline(preg_replace('/^\s*[-*]\s+/', '', $l)) . '</li>';
                }, $lines);
                $html[] = '<ul>' . implode('', $items) . '</ul>';
                continue;
            }
            if (self::all($lines, '/^\s*\d+[.)]\s+/')) {
                $items = array_map(function ($l) {
                    return '<li>' . self::inline(preg_replace('/^\s*\d+[.)]\s+/', '', $l)) . '</li>';
                }, $lines);
                $html[] = '<ol>' . implode('', $items) . '</ol>';
                continue;
            }
            if (self::all($lines, '/^>\s?/')) {
                $text = implode("\n", array_map(function ($l) {
                    return preg_replace('/^>\s?/', '', $l);
                }, $lines));
                $html[] = '<blockquote><p>' . self::inline($text) . '</p></blockquote>';
                continue;
            }
            if (preg_match('/^\[botao:\s*(.+?)\]\((.+?)\)$/u', $block, $m)) {
                $html[] = '<p class="artigo__cta"><a class="btn btn--primario" href="' . e(self::href($m[2])) . '">' . e($m[1]) . '</a></p>';
                continue;
            }
            if (preg_match('/^!\[(.*?)\]\(([a-z0-9\-]+)\)$/', $block, $m)) {
                $html[] = '<figure class="artigo__figura">' . foto($m[2], ['alt' => $m[1], 'sizes' => '(min-width: 900px) 760px, 100vw']) . '</figure>';
                continue;
            }
            $html[] = '<p>' . self::inline(implode("\n", $lines)) . '</p>';
        }
        return implode("\n", $html);
    }

    public static function inline(string $text): string
    {
        $text = e($text);
        $text = preg_replace_callback('/\[([^\]]+)\]\(([^)\s]+)\)/u', function ($m) {
            $href = self::href(html_entity_decode($m[2], ENT_QUOTES, 'UTF-8'));
            $ext = preg_match('#^https?://#', $href) ? ' target="_blank" rel="noopener"' : '';
            return '<a href="' . e($href) . '"' . $ext . '>' . $m[1] . '</a>';
        }, $text);
        $text = preg_replace('/\*\*(.+?)\*\*/su', '<strong>$1</strong>', $text);
        $text = preg_replace('/(?<![\w*])\*(?!\s)(.+?)(?<!\s)\*(?![\w*])/su', '<em>$1</em>', $text);
        return nl2br($text, false);
    }

    /** Links internos começam com "/" e respeitam a subpasta de instalação. */
    private static function href(string $href): string
    {
        if (preg_match('#^(https?:|mailto:|tel:)#i', $href)) {
            return $href;
        }
        if ($href !== '' && $href[0] === '/') {
            return url($href);
        }
        if ($href !== '' && $href[0] === '#') {
            return $href;
        }
        return '#';
    }

    private static function all(array $lines, string $re): bool
    {
        foreach ($lines as $l) {
            if (!preg_match($re, $l)) {
                return false;
            }
        }
        return true;
    }

    public static function slug(string $text): string
    {
        $s = normalizar_busca($text);
        $s = preg_replace('/[^a-z0-9]+/', '-', $s);
        return trim((string) $s, '-');
    }
}
