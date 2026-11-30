<?php
/**
 * Valores padrão. NÃO coloque credenciais aqui.
 * Copie config.sample.php para fora da pasta pública (../eh-config.php) e preencha.
 */
return [
    'site' => [
        // URL pública sem barra final. Vazio = detecta pelo domínio da requisição.
        'url' => '',
        'force_https' => false,
        'debug' => false,
        // true impede indexação (use em ambiente de homologação)
        'noindex' => false,
    ],
    // Segredo usado para assinar o carimbo de tempo anti-spam. Gere um valor aleatório longo.
    'app_secret' => '',
    'smtp' => [
        'host' => '',
        'port' => 587,
        'encryption' => 'tls', // 'tls' (STARTTLS, porta 587), 'ssl' (porta 465) ou 'none'
        'username' => '',
        'password' => '',
        'from_email' => '',
        'from_name' => 'Site Escola Higienópolis',
        'timeout' => 20,
        'verify_peer' => true,
    ],
    'mail' => [
        // Destinatários por formulário. Vazio = usa 'default'.
        'default' => [],
        'visita' => [],
        'matricula' => [],
        'contato' => [],
        'trabalhe' => [],
    ],
    'forms' => [
        'min_seconds' => 3,          // envio mais rápido que isso é tratado como robô
        'max_age_seconds' => 7200,   // formulário aberto há mais de 2 h precisa ser recarregado
        'rate_limit' => 8,           // envios por IP...
        'rate_window' => 900,        // ...a cada 15 minutos
        'upload_max_mb' => 5,
    ],
];
