<?php
/**
 * MODELO DE CONFIGURAÇÃO PRIVADA — Escola Higienópolis
 *
 * 1. Copie este arquivo para UM NÍVEL ACIMA da pasta pública, com o nome eh-config.php
 *    Ex.: /home/usuario/eh-config.php  (o site fica em /home/usuario/public_html)
 *    Se a hospedagem não permitir, salve como app/config.local.php (bloqueado pelo .htaccess).
 * 2. Preencha os dados abaixo. Nunca envie este arquivo para repositórios públicos.
 */
return [
    'site' => [
        'url' => 'https://www.escolahigienopolis.com.br',
        'force_https' => true,
        'debug' => false,
        'noindex' => false, // use true em homologação
    ],

    // Gere com: php -r "echo bin2hex(random_bytes(32));"
    'app_secret' => 'COLE_AQUI_UM_VALOR_ALEATORIO_LONGO',

    'smtp' => [
        'host' => 'smtp.seuprovedor.com.br',
        'port' => 587,
        'encryption' => 'tls',   // 'tls' = STARTTLS (587) | 'ssl' = SMTPS (465)
        'username' => 'site@escolahigienopolis.com.br',
        'password' => 'SENHA_DA_CAIXA_DE_ENVIO',
        'from_email' => 'site@escolahigienopolis.com.br', // deve ser do mesmo domínio autenticado
        'from_name' => 'Site Escola Higienópolis',
    ],

    'mail' => [
        'default' => ['contato@escolahigienopolis.com.br'],
        'visita' => [],     // vazio = usa default
        'matricula' => [],
        'contato' => [],
        'trabalhe' => [],   // ex.: ['direcao@escolahigienopolis.com.br']
    ],
];
