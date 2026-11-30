<?php
/**
 * FORMULÁRIOS — campos, rótulos e mensagens.
 * Campos do formulário de matrícula conforme Design/copy paginas/MATRÍCULAS.docx.
 *
 * tipos: text, email, tel, textarea, select, radio, checkboxes, aceite, arquivo
 * 'paginas': rotas onde o formulário aparece (a primeira é o retorno padrão sem JavaScript).
 */
$dias = ['seg' => 'Segunda', 'ter' => 'Terça', 'qua' => 'Quarta', 'qui' => 'Quinta', 'sex' => 'Sexta'];
$horarios = ['manha' => 'Manhã', 'tarde' => 'Tarde', 'indiferente' => 'Indiferente'];
$preferencia = ['whatsapp' => 'WhatsApp', 'email' => 'E-mail'];
$aceite = [
    'tipo' => 'aceite',
    'rotulo' => 'Li e aceito a Política de Privacidade (LGPD)',
    'obrigatorio' => true,
    'erro' => 'Para enviar, é preciso aceitar a Política de Privacidade.',
];

return [
    'matricula' => [
        'paginas' => ['matriculas'],
        'titulo' => 'Preencha o formulário',
        'botao' => 'Enviar',
        'assunto' => 'Matrícula — {responsavel}',
        'titulo_email' => 'Novo interesse em matrícula pelo site',
        'mensagem_sucesso' => 'Recebemos seus dados. Nossa equipe entrará em contato pelo canal escolhido para combinar a visita. A visita é confirmada somente após esse contato.',
        'campos' => [
            'responsavel' => ['tipo' => 'text', 'rotulo' => 'Nome do responsável', 'obrigatorio' => true, 'autocomplete' => 'name', 'nome_remetente' => true, 'erro' => 'Informe o nome do responsável.'],
            'email' => ['tipo' => 'email', 'rotulo' => 'E-mail', 'obrigatorio' => true, 'autocomplete' => 'email'],
            'telefone' => ['tipo' => 'tel', 'rotulo' => 'Telefone / WhatsApp', 'obrigatorio' => true, 'autocomplete' => 'tel', 'placeholder' => '(11) 90000-0000', 'erro' => 'Informe um telefone com DDD.'],
            'estudante' => ['tipo' => 'text', 'rotulo' => 'Nome do estudante', 'autocomplete' => 'off', 'meia' => true],
            'idade' => ['tipo' => 'text', 'rotulo' => 'Idade da criança', 'placeholder' => 'Ex.: 8 meses, 3 anos', 'max' => 40, 'meia' => true],
            'preferencia' => ['tipo' => 'radio', 'rotulo' => 'Preferência de contato', 'opcoes' => $preferencia],
            'dias' => ['tipo' => 'checkboxes', 'rotulo' => 'Disponibilidade de dias', 'opcoes' => $dias],
            'horario' => ['tipo' => 'radio', 'rotulo' => 'Disponibilidade de horário', 'opcoes' => $horarios],
            'lgpd' => $aceite,
        ],
    ],

    'visita' => [
        'paginas' => ['agende-uma-visita', ''],
        'titulo' => 'Solicite sua visita',
        'botao' => 'Solicitar visita',
        'assunto' => 'Solicitação de visita — {responsavel}',
        'titulo_email' => 'Nova solicitação de visita pelo site',
        'observacao_email' => 'Atenção: o horário NÃO foi reservado automaticamente. Entre em contato com a família para confirmar a data.',
        'mensagem_sucesso' => 'Recebemos sua solicitação de visita. Nossa equipe entrará em contato para combinar o dia e o horário. A visita é confirmada somente após esse contato.',
        'campos' => [
            'responsavel' => ['tipo' => 'text', 'rotulo' => 'Nome do responsável', 'obrigatorio' => true, 'autocomplete' => 'name', 'nome_remetente' => true, 'erro' => 'Informe o nome do responsável.'],
            'telefone' => ['tipo' => 'tel', 'rotulo' => 'Telefone / WhatsApp', 'obrigatorio' => true, 'autocomplete' => 'tel', 'placeholder' => '(11) 90000-0000', 'erro' => 'Informe um telefone com DDD.', 'meia' => true],
            'email' => ['tipo' => 'email', 'rotulo' => 'E-mail', 'obrigatorio' => true, 'autocomplete' => 'email', 'meia' => true],
            'idade' => ['tipo' => 'text', 'rotulo' => 'Idade da criança', 'placeholder' => 'Ex.: 8 meses, 3 anos', 'max' => 40],
            'dias' => ['tipo' => 'checkboxes', 'rotulo' => 'Disponibilidade de dias', 'opcoes' => $dias],
            'horario' => ['tipo' => 'radio', 'rotulo' => 'Disponibilidade de horário', 'opcoes' => $horarios],
            'preferencia' => ['tipo' => 'radio', 'rotulo' => 'Preferência de contato', 'opcoes' => $preferencia],
            'lgpd' => $aceite,
        ],
    ],

    'contato' => [
        'paginas' => ['contato', 'periodo-integral', 'atividades-extras'],
        'titulo' => 'Envie uma mensagem',
        'botao' => 'Enviar mensagem',
        'assunto' => 'Contato pelo site — {nome}',
        'titulo_email' => 'Nova mensagem pelo formulário de contato',
        'mensagem_sucesso' => 'Sua mensagem foi enviada para a escola. Responderemos pelo e-mail ou telefone informado.',
        'campos' => [
            'nome' => ['tipo' => 'text', 'rotulo' => 'Seu nome', 'obrigatorio' => true, 'autocomplete' => 'name', 'nome_remetente' => true, 'erro' => 'Informe seu nome.'],
            'email' => ['tipo' => 'email', 'rotulo' => 'E-mail', 'obrigatorio' => true, 'autocomplete' => 'email', 'meia' => true],
            'telefone' => ['tipo' => 'tel', 'rotulo' => 'Telefone / WhatsApp', 'autocomplete' => 'tel', 'placeholder' => '(11) 90000-0000', 'meia' => true],
            'assunto' => ['tipo' => 'select', 'rotulo' => 'Assunto', 'obrigatorio' => true, 'erro' => 'Escolha um assunto.', 'opcoes' => [
                '' => 'Selecione',
                'matriculas' => 'Matrículas e visitas',
                'periodo-integral' => 'Período integral',
                'atividades-extras' => 'Atividades extras',
                'outros' => 'Outros assuntos',
            ]],
            'mensagem' => ['tipo' => 'textarea', 'rotulo' => 'Mensagem', 'obrigatorio' => true, 'max' => 3000, 'erro' => 'Escreva sua mensagem.'],
            'lgpd' => $aceite,
        ],
    ],

    'trabalhe' => [
        'paginas' => ['trabalhe-conosco'],
        'titulo' => 'Envie seu currículo',
        'botao' => 'Enviar currículo',
        'assunto' => 'Trabalhe conosco — {nome}',
        'titulo_email' => 'Novo currículo enviado pelo site',
        'mensagem_sucesso' => 'Seu currículo foi enviado para a escola. Entraremos em contato caso haja uma oportunidade compatível com seu perfil.',
        'campos' => [
            'nome' => ['tipo' => 'text', 'rotulo' => 'Nome completo', 'obrigatorio' => true, 'autocomplete' => 'name', 'nome_remetente' => true, 'erro' => 'Informe seu nome.'],
            'email' => ['tipo' => 'email', 'rotulo' => 'E-mail', 'obrigatorio' => true, 'autocomplete' => 'email', 'meia' => true],
            'telefone' => ['tipo' => 'tel', 'rotulo' => 'Telefone / WhatsApp', 'obrigatorio' => true, 'autocomplete' => 'tel', 'placeholder' => '(11) 90000-0000', 'meia' => true, 'erro' => 'Informe um telefone com DDD.'],
            'area' => ['tipo' => 'select', 'rotulo' => 'Área de interesse', 'obrigatorio' => true, 'erro' => 'Escolha uma área.', 'opcoes' => [
                '' => 'Selecione',
                'pedagogica' => 'Pedagógica (professores e auxiliares)',
                'administrativa' => 'Administrativa',
                'apoio' => 'Apoio e serviços',
                'outra' => 'Outra',
            ]],
            'mensagem' => ['tipo' => 'textarea', 'rotulo' => 'Conte um pouco sobre você', 'max' => 2000],
            'curriculo' => ['tipo' => 'arquivo', 'rotulo' => 'Currículo (PDF, DOC ou DOCX, até 5 MB)', 'obrigatorio' => true, 'erro' => 'Anexe seu currículo.', 'tipos' => [
                'pdf' => ['application/pdf'],
                'doc' => ['application/msword', 'application/vnd.ms-office', 'application/octet-stream'],
                'docx' => ['application/vnd.openxmlformats-officedocument.wordprocessingml.document'],
            ]],
            'lgpd' => $aceite,
        ],
    ],
];
