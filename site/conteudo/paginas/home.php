<?php
/** HOME — fonte: Design/copy paginas/01. HOME.docx */
return [
    'tema' => 'vermelho',
    'seo' => [
        'title' => 'Escola Higienópolis | Berçário e Educação Infantil em São Paulo',
        'description' => 'Há mais de 40 anos formando crianças de 4 meses a 5 anos em Higienópolis, SP. Educação integral e afetiva, ambiente acolhedor e profissionais especializados. Agende sua visita!',
        'image' => 'fachada-escola',
    ],
    'hero' => [
        'kicker' => 'Berçário e Educação Infantil',
        // título em duas linhas; a palavra em 'destaque' ganha o sublinhado animado
        'titulo' => ['Dê asas', 'à infância.'],
        'destaque' => 'infância',
        'texto' => "Um lugar para descobrir, aprender e crescer.\nDos 4 meses aos 5 anos, no coração de Higienópolis.",
        'assinatura' => 'Mais de 40 anos acolhendo a infância.',
        'foto' => 'parque-professora-criancas',
        'foto_alt' => 'Professora conversa com crianças no parque',
        'foto_pos' => '45% 40%',
        'cta_primario' => ['Agende uma visita', 'agende-uma-visita'],
        'cta_secundario' => ['Conheça a escola', 'sobre-nos'],
    ],
    'escola' => [
        'titulo' => 'Nossa Escola',
        'texto' => 'Fundada em 1983, a Escola Higienópolis tem mais de 40 anos de história formando crianças com cuidado, afeto e excelência pedagógica. Atendemos bebês e crianças de 4 meses a 5 anos, com uma proposta educacional que respeita a individualidade de cada um e promove o desenvolvimento integral: cognitivo, emocional, social e físico.',
        'cta' => ['SAIBA MAIS SOBRE NÓS', 'sobre-nos'],
        'foto' => 'historia-anos-80',
        'foto_alt' => 'Foto de arquivo: crianças comemorando um aniversário na escola',
        'numeros' => [
            ['valor' => '40+', 'rotulo' => 'anos de história'],
            ['valor' => '4 meses', 'rotulo' => 'a 5 anos: do berçário à educação infantil'],
        ],
    ],
    'diferenciais' => [
        'titulo' => 'Por que escolher a Escola Higienópolis?',
        'itens' => [
            ['titulo' => 'Educação integral e afetiva', 'texto' => 'Uma proposta pedagógica que une cuidado e aprendizado, contemplando as dimensões cognitiva, emocional, social e física de cada criança.', 'cor' => 'vermelho'],
            ['titulo' => 'Parcerias educacionais', 'texto' => 'Trabalhamos em parceria com instituições renomadas que enriquecem nosso currículo e ampliam as oportunidades de aprendizado.', 'cor' => 'amarelo'],
            ['titulo' => 'Profissionais qualificados', 'texto' => 'Nossa equipe é formada por educadores especializados em educação infantil, comprometidos com o desenvolvimento de cada aluno.', 'cor' => 'roxo'],
            ['titulo' => 'Infraestrutura moderna e lúdica', 'texto' => 'Salas equipadas, parque, solarium, biblioteca e muito mais! Tudo pensado para estimular e acolher as crianças.', 'cor' => 'rosa'],
        ],
    ],
    'programas' => [
        'titulo' => 'Nossos programas',
        'itens' => [
            ['titulo' => 'Berçário', 'faixa' => '4 meses a 1 ano', 'url' => 'bercario', 'cor' => 'rosa', 'foto' => 'blog-adaptacao-bercario', 'foto_alt' => 'Educadora acompanha bebê em brinquedo de madeira'],
            ['titulo' => 'Educação Infantil', 'faixa' => '1 a 5 anos', 'url' => 'educacao-infantil', 'cor' => 'amarelo', 'foto' => 'parque-professora-criancas', 'foto_alt' => 'Professora conversa com crianças no parque'],
            ['titulo' => 'Período Integral', 'faixa' => 'manhã, tarde, semi-integral ou integral', 'url' => 'periodo-integral', 'cor' => 'laranja', 'foto' => 'parque-criancas-brincando', 'foto_alt' => 'Crianças brincando no parque da escola'],
            ['titulo' => 'Atividades Extras', 'faixa' => 'ballet, judô, natação, capoeira e mais', 'url' => 'atividades-extras', 'cor' => 'roxo', 'foto' => 'ballet', 'foto_alt' => 'Aula de ballet com crianças'],
        ],
        'cta' => ['VER TODOS OS PROGRAMAS', 'bercario'],
    ],
    'vagas' => [
        'titulo' => 'Vagas abertas para 2026',
        'texto' => 'Garanta já a vaga do seu filho. O processo é simples: preencha o formulário, agende uma visita e conheça nossa escola pessoalmente.',
        'cta' => ['QUERO AGENDAR UMA VISITA', 'agende-uma-visita'],
        // Carrossel de fotos da seção (ordem de exibição): [nome da foto, texto alternativo]
        'fotos' => [
            ['parque-escalada', 'Crianças brincando na estrutura de escalada do parque'],
            ['artes-mao-na-massa', 'Mãos de criança pintando com rolinho e tinta amarela'],
            ['parque-criancas-brincando', 'Crianças brincando no parque da escola'],
            ['ballet', 'Crianças sentadas no chão durante aula de ballet com a professora'],
            ['biblioteca', 'Biblioteca com estante de livros em forma de árvore'],
            ['solarium', 'Solarium com piso emborrachado e brinquedos de madeira'],
            ['capoeira', 'Crianças em atividade corporal no chão da sala de movimento'],
        ],
    ],
    'contato' => [
        'titulo' => 'Fale conosco',
    ],
];
