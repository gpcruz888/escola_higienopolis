<?php
/**
 * Escola Higienópolis — controlador frontal.
 * Todas as requisições que não são arquivos estáticos passam por aqui (ver .htaccess).
 */
declare(strict_types=1);

// Servidor embutido do PHP (desenvolvimento): entrega arquivos estáticos diretamente.
if (PHP_SAPI === 'cli-server') {
    $path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
    $file = __DIR__ . rawurldecode($path);
    if ($path !== '/' && is_file($file) && !preg_match('#^/(app|conteudo)/#', $path)) {
        return false;
    }
}

define('EH_ROOT', __DIR__);
require EH_ROOT . '/app/bootstrap.php';

eh_dispatch();
