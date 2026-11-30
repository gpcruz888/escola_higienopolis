<?php
/**
 * Diagnóstico da configuração SMTP (somente linha de comando).
 *
 *   php app/cli/testar-smtp.php                 -> conecta e autentica, sem enviar
 *   php app/cli/testar-smtp.php voce@dominio.com -> envia uma mensagem de teste
 */
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}
define('EH_ROOT', dirname(__DIR__, 2));
require EH_ROOT . '/app/bootstrap.php';

$smtp = (array) config('smtp', []);
if (!SmtpMailer::isConfigured($smtp)) {
    fwrite(STDERR, "SMTP não configurado. Crie ../eh-config.php (veja app/config.sample.php).\n");
    exit(1);
}
echo 'Servidor: ' . $smtp['host'] . ':' . $smtp['port'] . ' (' . $smtp['encryption'] . ")\n";
$mailer = new SmtpMailer($smtp);
try {
    if (!empty($argv[1])) {
        $id = $mailer->send([$argv[1]], 'Teste de envio — site Escola Higienópolis', "Mensagem de teste enviada pelo diagnóstico do site em " . date('d/m/Y H:i') . '.');
        echo "OK: mensagem aceita pelo servidor ({$id}).\n";
    } else {
        $mailer->test();
        echo "OK: conexão e autenticação bem-sucedidas.\n";
    }
    echo 'Destinatários configurados: ' . implode(', ', (array) config('mail.default', [])) . "\n";
} catch (MailException $ex) {
    fwrite(STDERR, 'ERRO: ' . $ex->getMessage() . "\n");
    foreach ($mailer->transcript() as $l) {
        fwrite(STDERR, '  ' . $l . "\n");
    }
    exit(1);
}
