<?php
/** INFRAESTRUTURA — fonte: Design/copy paginas/03. INFRAESTRUTURA.docx */
return [
    'tema' => 'laranja',
    'seo' => [
        'title' => 'Infraestrutura | Escola Higienópolis | Espaços pensados para a infância',
        'description' => 'Conheça os espaços da Escola Higienópolis: playground, auditório, biblioteca, sala de estimulação, solarium, splash park, tanque de areia e muito mais em Higienópolis, SP.',
        'image' => 'parque-criancas-brincando',
    ],
    'hero' => [
        'kicker' => 'Infraestrutura',
        'titulo' => 'Nossa infraestrutura',
        'texto' => 'Nossa escola possui uma infraestrutura moderna e segura, projetada para proporcionar o máximo desenvolvimento infantil. Cada espaço foi pensado para estimular a criatividade, a interação social e o bem-estar das crianças.',
        // Imagem indicada na copy não está acessível (ver PENDENCIAS). Foto substituta do mesmo acervo:
        'foto' => 'parque-criancas-brincando',
        'foto_alt' => 'Crianças brincando no parque da escola',
        'foto_pos' => '50% 60%',
    ],
    'espacos_titulo' => 'Nossos espaços',
    // filtros: agrupamento derivado das descrições da copy
    'filtros' => [
        'todos' => 'Todos',
        'ar-livre' => 'Ao ar livre',
        'bebes' => 'Para os bebês',
        'convivencia' => 'Convivência e aprendizagem',
    ],
    'espacos' => [
        ['titulo' => 'Parque', 'texto' => 'Espaço seguro, amplo e divertido para brincadeiras ao ar livre.', 'grupos' => ['ar-livre'], 'foto' => 'parque-escalada', 'foto_alt' => 'Crianças brincando na estrutura de escalada do parque', 'pos' => '50% 50%'],
        ['titulo' => 'Refeitório', 'texto' => 'Com foco em alimentação saudável e balanceada.', 'grupos' => ['convivencia'], 'foto' => null, 'foto_alt' => 'Refeitório'],
        ['titulo' => 'Sala de estimulação', 'texto' => 'Dedicada ao desenvolvimento sensorial dos bebês, com cores, sons, formas, espelhos e texturas.', 'grupos' => ['bebes'], 'foto' => null, 'foto_alt' => 'Sala de estimulação'],
        ['titulo' => 'Sala do sono', 'texto' => 'Ambiente tranquilo, com berços individuais e iluminação suave, monitorado para garantir o descanso dos bebês.', 'grupos' => ['bebes'], 'foto' => null, 'foto_alt' => 'Sala do sono'],
        ['titulo' => 'Solarium', 'texto' => 'Espaços para atividades recreativas e sensoriais ao ar livre.', 'grupos' => ['ar-livre', 'bebes'], 'foto' => 'solarium', 'foto_alt' => 'Solarium com piso emborrachado e brinquedos', 'pos' => '50% 60%'],
        ['titulo' => 'Biblioteca', 'texto' => 'Para incentivar a leitura e o desenvolvimento cognitivo em um ambiente rico em cultura e bem-estar.', 'grupos' => ['convivencia'], 'foto' => 'biblioteca', 'foto_alt' => 'Biblioteca com estante em forma de árvore', 'pos' => '50% 35%'],
    ],
    'cta' => [
        'titulo' => 'Quer conhecer nossa escola pessoalmente?',
        'texto' => 'Nada substitui uma visita. Agende um horário e venha ver de perto todos os nossos espaços.',
        'botao' => ['AGENDAR VISITA', 'agende-uma-visita'],
    ],
];
