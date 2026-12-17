<?php

return [
    'required' => 'O campo :attribute é obrigatório.',
    'string' => 'O campo :attribute deve ser um texto.',
    'email' => 'O campo :attribute deve ser um e-mail válido.',
    'unique' => 'Já existe um registro com este valor em :attribute.',
    'exists' => 'O valor selecionado em :attribute é inválido.',
    'integer' => 'O campo :attribute deve ser um número inteiro.',
    'numeric' => 'O campo :attribute deve ser um número.',
    'date' => 'O campo :attribute não é uma data válida.',
    'min' => [
        'numeric' => 'O campo :attribute deve ser no mínimo :min.',
        'string' => 'O campo :attribute deve ter no mínimo :min caracteres.',
    ],
    'max' => [
        'numeric' => 'O campo :attribute não pode ser maior que :max.',
        'string' => 'O campo :attribute não pode ter mais de :max caracteres.',
    ],

    'attributes' => [
        'nome' => 'nome',
        'telefone' => 'telefone',
        'email' => 'e-mail',
        'endereco' => 'endereço',
        'tutor_id' => 'tutor',
        'especie' => 'espécie',
        'raca' => 'raça',
        'idade' => 'idade',
        'peso' => 'peso',
        'crmv' => 'CRMV',
        'especialidade' => 'especialidade',
        'descricao' => 'descrição',
        'pet_id' => 'pet',
        'veterinario_id' => 'veterinário',
        'doenca_id' => 'doença',
        'data_hora' => 'data e hora',
        'motivo' => 'motivo',
        'diagnostico' => 'diagnóstico',
        'valor' => 'valor',
    ],
];
