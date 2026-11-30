<?php
/**
 * DADOS INSTITUCIONAIS — editáveis sem mexer no layout.
 * Fonte: Design/copy paginas (MATRÍCULAS, HOME) e BRIEFING.
 * Campos com valor vazio ('') não aparecem no site (ver docs/PENDENCIAS.md).
 */
return [
    'nome' => 'Escola Higienópolis',
    'descricao_curta' => 'Berçário e Educação Infantil em Higienópolis, São Paulo',
    'fundacao' => '1983',

    'contato' => [
        'telefone' => '+55 11 3120-4892',
        'telefone_exibicao' => '(11) 3120-4892',
        'whatsapp' => '551131204892',
        'whatsapp_mensagem' => 'Olá! Vim pelo site da Escola Higienópolis e gostaria de mais informações.',
        'email' => 'contato@escolahigienopolis.com.br',
    ],

    'endereco' => [
        'logradouro' => 'Av. Angélica, 1143',
        'bairro' => 'Higienópolis',
        'cidade' => 'São Paulo',
        'uf' => 'SP',
        'cep' => '01227-100',
        'linha' => 'Av. Angélica, 1143 — Higienópolis, São Paulo/SP — CEP 01227-100',
        'mapa_busca' => 'Escola Higienópolis, Av. Angélica, 1143, São Paulo - SP, 01227-100',
    ],

    // PENDENTE: horário de atendimento da secretaria não consta nos materiais.
    'horario_atendimento' => '',

    // PENDENTE: endereços dos perfis não constam nos materiais. Preencha com a URL completa.
    'redes' => [
        'instagram' => '',
        'facebook' => '',
        'linkedin' => '',
    ],

    // Menu principal
    'menu' => [
        ['rotulo' => 'A Escola', 'url' => 'sobre-nos', 'filhos' => [
            ['rotulo' => 'Sobre nós', 'url' => 'sobre-nos', 'resumo' => 'História · 40+ anos'],
            ['rotulo' => 'Filosofia', 'url' => 'filosofia', 'resumo' => 'Proposta · valores'],
            ['rotulo' => 'Nossa equipe', 'url' => 'nossa-equipe', 'resumo' => 'Educadores especializados'],
            ['rotulo' => 'Infraestrutura', 'url' => 'infraestrutura', 'resumo' => 'Espaços pensados para a infância'],
        ]],
        ['rotulo' => 'Programas', 'url' => 'bercario', 'filhos' => [
            ['rotulo' => 'Berçário', 'url' => 'bercario', 'resumo' => '4 meses a 1 ano', 'cor' => 'rosa'],
            ['rotulo' => 'Educação Infantil', 'url' => 'educacao-infantil', 'resumo' => '1 a 5 anos', 'cor' => 'amarelo'],
            ['rotulo' => 'Período Integral', 'url' => 'periodo-integral', 'resumo' => 'Manhã, tarde, semi-integral ou integral', 'cor' => 'laranja'],
            ['rotulo' => 'Atividades Extras', 'url' => 'atividades-extras', 'resumo' => 'Ballet, judô, natação, capoeira e mais', 'cor' => 'roxo'],
        ]],
        ['rotulo' => 'Matrículas', 'url' => 'matriculas'],
        ['rotulo' => 'Blog', 'url' => 'blog'],
        ['rotulo' => 'Contato', 'url' => 'contato'],
    ],

    'cta_menu' => ['rotulo' => 'Agende uma visita', 'url' => 'agende-uma-visita'],

    // Rodapé
    'rodape' => [
        'colunas' => [
            ['titulo' => 'A Escola', 'links' => [
                ['Sobre nós', 'sobre-nos'], ['Filosofia', 'filosofia'], ['Nossa equipe', 'nossa-equipe'], ['Infraestrutura', 'infraestrutura'],
            ]],
            ['titulo' => 'Programas', 'links' => [
                ['Berçário', 'bercario'], ['Educação Infantil', 'educacao-infantil'], ['Período Integral', 'periodo-integral'], ['Atividades Extras', 'atividades-extras'],
            ]],
            ['titulo' => 'Família', 'links' => [
                ['Matrículas', 'matriculas'], ['Agende uma visita', 'agende-uma-visita'], ['Blog', 'blog'], ['Contato', 'contato'], ['Trabalhe conosco', 'trabalhe-conosco'],
            ]],
        ],
        'legal' => 'Escola Higienópolis. Berçário e Educação Infantil.',
    ],
];
