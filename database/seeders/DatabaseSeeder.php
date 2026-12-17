<?php

namespace Database\Seeders;

use App\Models\Consulta;
use App\Models\Doenca;
use App\Models\Pet;
use App\Models\Tutor;
use App\Models\Veterinario;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $maria = Tutor::create([
            'nome' => 'Maria Souza',
            'telefone' => '(81) 99999-1111',
            'email' => 'maria@exemplo.com',
            'endereco' => 'Rua das Flores, 100 - Recife/PE',
        ]);
        $joao = Tutor::create([
            'nome' => 'João Pereira',
            'telefone' => '(81) 98888-2222',
            'email' => 'joao@exemplo.com',
            'endereco' => 'Av. Boa Viagem, 2000 - Recife/PE',
        ]);

        $paçoca = Pet::create(['tutor_id' => $maria->id, 'nome' => 'Paçoca', 'especie' => 'Cachorro', 'raca' => 'Poodle', 'idade' => 6, 'peso' => 15]);
        $lua = Pet::create(['tutor_id' => $joao->id, 'nome' => 'Lua', 'especie' => 'Gato', 'raca' => 'SRD', 'idade' => 3, 'peso' => 4.5]);

        $ana = Veterinario::create(['nome' => 'Dra. Ana Lima', 'crmv' => 'CRMV-PE 1234', 'especialidade' => 'Clínica Geral', 'telefone' => '(81) 97777-3333']);
        Veterinario::create(['nome' => 'Dr. Carlos Melo', 'crmv' => 'CRMV-PE 5678', 'especialidade' => 'Cirurgia', 'telefone' => '(81) 96666-4444']);

        $otite = Doenca::create(['nome' => 'Otite', 'descricao' => 'Inflamação do ouvido externo ou médio.']);
        Doenca::create(['nome' => 'Dermatite', 'descricao' => 'Inflamação da pele, geralmente com coceira.']);

        Consulta::create([
            'pet_id' => $paçoca->id,
            'veterinario_id' => $ana->id,
            'doenca_id' => $otite->id,
            'data_hora' => now()->subDays(2)->setTime(10, 30),
            'motivo' => 'Coceira frequente nas orelhas',
            'diagnostico' => 'Otite leve. Prescrito limpeza e medicação tópica.',
            'valor' => 150,
        ]);
        Consulta::create([
            'pet_id' => $lua->id,
            'veterinario_id' => $ana->id,
            'data_hora' => now()->addDay()->setTime(15, 0),
            'motivo' => 'Check-up anual e vacinas',
            'valor' => 120,
        ]);
    }
}
