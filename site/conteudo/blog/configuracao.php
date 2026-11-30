<?php
/**
 * BLOG — categorias e paginação.
 * Categorias conforme estrutura do site: "Berçário · rotina · família" + "dev. infantil".
 * 'cor': vermelho | laranja | amarelo | roxo | rosa
 */
return [
    'por_pagina' => 6,
    'categorias' => [
        'bercario' => ['nome' => 'Berçário', 'cor' => 'rosa', 'descricao' => 'Artigos sobre o berçário, a adaptação e os primeiros meses na escola.'],
        'desenvolvimento-infantil' => ['nome' => 'Desenvolvimento infantil', 'cor' => 'amarelo', 'descricao' => 'As fases e conquistas do desenvolvimento infantil de 0 a 5 anos.'],
        'rotina' => ['nome' => 'Rotina', 'cor' => 'laranja', 'descricao' => 'Rotina das crianças na escola e em casa.'],
        'familia' => ['nome' => 'Família', 'cor' => 'roxo', 'descricao' => 'Escolhas e parceria entre família e escola.'],
    ],
];
