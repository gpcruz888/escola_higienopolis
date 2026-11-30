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
        'titulo' => 'Dê asas à infância',
        'texto' => 'Do berçário à educação infantil: um ambiente acolhedor para crianças de 4 meses a 5 anos, no coração de Higienópolis.',
        'foto' => 'fachada-escola',
        'foto_alt' => 'Fachada da Escola Higienópolis na Av. Angélica, 1143',
        'foto_pos' => '50% 55%',
        'cta_primario' => ['AGENDE UMA VISITA', 'agende-uma-visita'],
        'cta_secundario' => ['CONHEÇA NOSSOS PROGRAMAS', '#programas'],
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
            ['titulo' => 'Berçário', 'faixa' => '4 meses a 1 ano', 'url' => 'bercario', 'cor' => 'rosa', 'foto' => null, 'foto_alt' => 'Berçário'],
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
        // Imagem indicada na copy não está acessível (ver PENDENCIAS). Foto substituta do mesmo acervo:
        'foto' => 'parque-escalada',
        'foto_alt' => 'Crianças brincando na estrutura de escalada do parque',
    ],
    'contato' => [
        'titulo' => 'Fale conosco',
    ],
];
