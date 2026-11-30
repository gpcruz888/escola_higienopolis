<?php
/**
 * Entrada para a Vercel (runtime vercel-php). Hospedagem compartilhada NÃO usa este arquivo:
 * lá o site é a pasta site/ com .htaccess.
 * O site calcula a pasta base a partir de SCRIPT_NAME; aqui ele seria /api/index.php,
 * então informamos a raiz para que os links não ganhem o prefixo /api.
 */
$_SERVER['SCRIPT_NAME'] = '/index.php';
$_SERVER['PHP_SELF'] = '/index.php';
require __DIR__ . '/../site/index.php';
