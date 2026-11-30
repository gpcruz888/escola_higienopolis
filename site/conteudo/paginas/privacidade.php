<?php
/**
 * POLÍTICA DE PRIVACIDADE — MINUTA TÉCNICA.
 * Descreve o tratamento de dados que ESTE SITE realmente faz. Não há texto jurídico nos materiais:
 * PENDENTE revisão jurídica e dados do controlador (razão social, CNPJ, encarregado/DPO).
 */
return [
    'tema' => 'roxo',
    'seo' => [
        'title' => 'Política de Privacidade | Escola Higienópolis',
        'description' => 'Como a Escola Higienópolis trata os dados pessoais enviados pelos formulários do site, em conformidade com a LGPD.',
    ],
    'hero' => [
        'kicker' => 'LGPD',
        'titulo' => 'Política de Privacidade',
        'texto' => 'Como tratamos os dados pessoais enviados por este site.',
    ],
    'atualizacao' => '',
    'controlador' => [
        'nome' => 'Escola Higienópolis',
        'razao_social' => '', // PENDENTE
        'cnpj' => '',         // PENDENTE
        'encarregado' => '',  // PENDENTE (nome do encarregado / DPO)
        'email_privacidade' => 'contato@escolahigienopolis.com.br',
    ],
    'secoes' => [
        ['titulo' => 'Quais dados coletamos', 'texto' => "Coletamos somente os dados que você informa nos formulários do site:\n\n- **Matrículas e visitas:** nome do responsável, e-mail, telefone/WhatsApp, nome e idade da criança, preferência de contato e disponibilidade de dias e horários.\n- **Contato:** nome, e-mail, telefone (opcional), assunto e mensagem.\n- **Trabalhe conosco:** nome, e-mail, telefone, área de interesse, mensagem e o currículo anexado."],
        ['titulo' => 'Para que usamos', 'texto' => "Os dados são usados exclusivamente para responder à sua solicitação: retornar o contato, combinar visitas, prestar informações sobre matrículas e atividades ou avaliar candidaturas. A base legal é o seu consentimento, registrado no envio do formulário, e o procedimento preliminar ao contrato solicitado por você."],
        ['titulo' => 'Como os dados são transmitidos e armazenados', 'texto' => "Ao enviar um formulário, os dados são transmitidos por e-mail à equipe da escola. O site não mantém banco de dados com as informações enviadas e não grava os currículos em seus servidores: o arquivo é anexado à mensagem e descartado em seguida.\n\nPara proteção contra envios automatizados, o site registra tecnicamente a data e o tipo de cada envio, sem dados pessoais, e mantém por até 24 horas um identificador cifrado da conexão para limitar tentativas repetidas."],
        ['titulo' => 'Cookies', 'texto' => "O site usa apenas um cookie de sessão estritamente necessário nas páginas com formulário, para proteger os envios contra fraude (CSRF). Ele é apagado ao fechar o navegador. Não utilizamos cookies de publicidade.\n\nO mapa da página de Contato é fornecido pelo Google Maps e só é carregado se você clicar em “Carregar mapa”; a partir daí, aplica-se a política de privacidade do Google."],
        ['titulo' => 'Compartilhamento', 'texto' => "Não vendemos nem compartilhamos seus dados com terceiros para fins comerciais. Os dados trafegam pelos provedores de hospedagem e de e-mail contratados pela escola, apenas para viabilizar o envio."],
        ['titulo' => 'Seus direitos', 'texto' => "Você pode solicitar a qualquer momento a confirmação do tratamento, o acesso, a correção ou a exclusão dos seus dados, bem como revogar o consentimento, escrevendo para o e-mail indicado abaixo."],
    ],
];
