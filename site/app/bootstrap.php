<?php
declare(strict_types=1);

defined('EH_ROOT') || exit;

define('EH_APP', EH_ROOT . '/app');
define('EH_CONTENT', EH_ROOT . '/conteudo');
// Pasta gravável (logs, limite de envios, sessões). Na Vercel o disco é somente leitura,
// então usa o diretório temporário; EH_STORAGE_PATH permite definir outro caminho.
$ehStorage = getenv('EH_STORAGE_PATH') ?: (getenv('VERCEL') ? sys_get_temp_dir() . '/eh-storage' : EH_APP . '/storage');
define('EH_STORAGE', rtrim($ehStorage, '/'));
foreach (['logs', 'ratelimit', 'sessions'] as $ehSub) {
    if (!is_dir(EH_STORAGE . '/' . $ehSub)) {
        @mkdir(EH_STORAGE . '/' . $ehSub, 0775, true);
    }
}
unset($ehStorage, $ehSub);

mb_internal_encoding('UTF-8');
date_default_timezone_set('America/Sao_Paulo');

require EH_APP . '/lib/helpers.php';
require EH_APP . '/lib/Markdown.php';
require EH_APP . '/lib/Blog.php';
require EH_APP . '/lib/SmtpMailer.php';
require EH_APP . '/lib/Forms.php';
require EH_APP . '/routes.php';

$GLOBALS['EH_CONFIG'] = eh_load_config();

if (config('site.debug')) {
    ini_set('display_errors', '1');
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', '0');
    ini_set('log_errors', '1');
    if (is_dir(EH_STORAGE . '/logs') && is_writable(EH_STORAGE . '/logs')) {
        ini_set('error_log', EH_STORAGE . '/logs/php-error.log');
    }
}

/**
 * Carrega a configuração privada (credenciais SMTP etc.).
 * Ordem de busca:
 *   1. caminho na variável de ambiente EH_CONFIG_PATH
 *   2. um nível ACIMA da pasta pública: ../eh-config.php  (recomendado)
 *   3. app/config.local.php (protegido por .htaccess)
 * Sem arquivo, o site funciona normalmente, mas os formulários informam que o envio
 * ainda não está disponível.
 */
function eh_load_config(): array
{
    $defaults = require EH_APP . '/config.defaults.php';
    $candidates = array_filter([
        getenv('EH_CONFIG_PATH') ?: null,
        dirname(EH_ROOT) . '/eh-config.php',
        EH_APP . '/config.local.php',
    ]);
    foreach ($candidates as $file) {
        if (is_file($file) && is_readable($file)) {
            $local = require $file;
            if (is_array($local)) {
                return array_replace_recursive($defaults, $local);
            }
        }
    }
    return $defaults;
}
