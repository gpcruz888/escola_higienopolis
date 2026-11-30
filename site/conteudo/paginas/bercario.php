<?php
/** BERÇÁRIO — fonte: Design/copy paginas/04. BERÇARIO.docx */
return [
    'tema' => 'rosa',
    'seo' => [
        'title' => 'Berçário em Higienópolis SP | Escola Higienópolis | 4 meses a 1 ano',
        'description' => 'Berçário acolhedor e estimulante para bebês de 4 meses a 1 ano em Higienópolis, SP. Sala de estimulação, sala de sono monitorada, solarium e alimentação elaborada por nutricionista.',
        'image' => 'solarium',
    ],
    'hero' => [
        'kicker' => 'Programas',
        'titulo' => 'Berçário — 4 meses a 1 ano',
        'texto' => 'Nosso berçário oferece um ambiente acolhedor, seguro e estimulante para bebês de 4 meses a 1 ano. Cada detalhe do espaço foi pensado para promover o desenvolvimento integral dos pequenos, com carinho, cuidado e atenção individualizada.',
        // Imagem indicada na copy não está acessível (ver PENDENCIAS). Foto do solarium (citado como espaço do berçário):
        'foto' => 'solarium',
        'foto_alt' => 'Solarium do berçário com piso emborrachado e brinquedos',
        'foto_pos' => '50% 65%',
    ],
    'espacos' => [
        'titulo' => 'Espaços pensados para os bebês',
        // cada item: cor (rosa|roxo|amarelo|laranja|vermelho), 'foto' opcional ou 'elemento' gráfico da marca
        'itens' => [
            ['cor' => 'rosa', 'elemento' => 'anel-amarelo', 'titulo' => 'Sala de Estimulação', 'texto' => 'Projetada para proporcionar a interação dos bebês com diversos estímulos que favorecem seu desenvolvimento: cores, sons, formas, espelhos, imagens e texturas.'],
            ['cor' => 'roxo', 'elemento' => 'meio-anel-amarelo', 'titulo' => 'Sala do Sono', 'texto' => 'Um ambiente tranquilo e seguro para o descanso dos bebês, equipado com berços individuais confortáveis e iluminação suave. O espaço é monitorado de perto para assegurar o bem-estar durante o repouso.'],
            ['cor' => 'amarelo', 'foto' => 'solarium', 'foto_alt' => 'Solarium com piso emborrachado e brinquedos de madeira', 'titulo' => 'Solarium', 'texto' => 'Área exclusiva para os bebês com piso emborrachado e brinquedos adequados à faixa etária, para momentos seguros ao ar livre.'],
            ['cor' => 'laranja', 'elemento' => 'borboleta-amarela', 'titulo' => 'Alimentação saudável', 'texto' => 'No berçário, a alimentação é oferecida de acordo com as necessidades de cada fase do desenvolvimento. Após os 6 meses, as crianças recebem uma alimentação balanceada que complementa o leite materno ou fórmula, conforme orientação dos pais. Os cardápios são elaborados por nutricionistas, respeitando as particularidades e restrições alimentares de cada bebê.'],
            ['cor' => 'vermelho', 'elemento' => 'anel-rosa', 'titulo' => 'Espaço para carrinhos', 'texto' => 'Na entrada da escola, há uma área exclusiva para o estacionamento de carrinhos de bebê, incentivando que as famílias cheguem caminhando, de bicicleta ou patinete — uma iniciativa que faz parte do nosso compromisso com o meio ambiente e com hábitos mais saudáveis.'],
        ],
    ],
    'blog' => 'adaptacao-ao-bercario',
    'cta' => [
        'titulo' => 'Garanta a vaga do seu bebê',
        'texto' => 'As vagas para o berçário são limitadas. Entre em contato e agende uma visita para conhecer nossa estrutura e tirar todas as suas dúvidas.',
        'botao' => ['AGENDAR VISITA', 'agende-uma-visita'],
    ],
];
