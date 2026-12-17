<?php

namespace Tests\Feature;

use App\Models\Consulta;
use App\Models\Doenca;
use App\Models\Pet;
use App\Models\Tutor;
use App\Models\Veterinario;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ClinicaTest extends TestCase
{
    use RefreshDatabase;

    private function tutor(array $o = []): Tutor
    {
        return Tutor::create($o + ['nome' => 'Maria', 'telefone' => '8199999', 'email' => 'maria@x.com', 'endereco' => 'Rua A']);
    }

    private function pet(?Tutor $t = null, array $o = []): Pet
    {
        return Pet::create($o + ['tutor_id' => ($t ?? $this->tutor())->id, 'nome' => 'Rex', 'especie' => 'Cachorro', 'raca' => 'SRD', 'idade' => 4, 'peso' => 12.5]);
    }

    private function vet(array $o = []): Veterinario
    {
        return Veterinario::create($o + ['nome' => 'Dra. Ana', 'crmv' => 'PE-1', 'especialidade' => 'Geral', 'telefone' => '8188888']);
    }

    private function consulta(?Pet $p = null, ?Veterinario $v = null): Consulta
    {
        return Consulta::create([
            'pet_id' => ($p ?? $this->pet())->id,
            'veterinario_id' => ($v ?? $this->vet())->id,
            'data_hora' => '2026-10-10 14:30:00',
            'motivo' => 'Check-up',
            'valor' => 100,
        ]);
    }

    public function test_todas_as_paginas_de_listagem_e_formularios_abrem()
    {
        $tutor = $this->tutor();
        $pet = $this->pet($tutor);
        $vet = $this->vet();
        $doenca = Doenca::create(['nome' => 'Otite']);
        $consulta = $this->consulta($pet, $vet);

        foreach (['/', '/tutors', '/tutors/create', "/tutors/{$tutor->id}/edit",
                  '/pets', '/pets/create', "/pets/{$pet->id}/edit",
                  '/veterinarios', '/veterinarios/create', "/veterinarios/{$vet->id}/edit",
                  '/doencas', '/doencas/create', "/doencas/{$doenca->id}/edit",
                  '/consultas', '/consultas/create', "/consultas/{$consulta->id}/edit"] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_crud_de_tutor()
    {
        $this->post('/tutors', ['nome' => 'João', 'telefone' => '81', 'email' => 'j@x.com'])
            ->assertRedirect('/tutors');
        $t = Tutor::first();
        $this->assertSame('João', $t->nome);

        $this->put("/tutors/{$t->id}", ['nome' => 'João Silva', 'telefone' => '81', 'email' => 'j@x.com'])
            ->assertRedirect('/tutors');
        $this->assertSame('João Silva', $t->fresh()->nome);

        $this->delete("/tutors/{$t->id}")->assertRedirect('/tutors');
        $this->assertDatabaseCount('tutors', 0);
    }

    public function test_tutor_exige_campos_e_email_unico()
    {
        $this->tutor(['email' => 'dup@x.com']);
        $this->post('/tutors', ['nome' => '', 'telefone' => '', 'email' => 'dup@x.com'])
            ->assertSessionHasErrors(['nome', 'telefone', 'email']);
    }

    public function test_tutor_pode_manter_o_proprio_email_ao_editar()
    {
        $t = $this->tutor(['email' => 'eu@x.com']);
        $this->put("/tutors/{$t->id}", ['nome' => 'Novo', 'telefone' => '1', 'email' => 'eu@x.com'])
            ->assertSessionHasNoErrors();
    }

    public function test_tutor_com_pets_nao_pode_ser_excluido()
    {
        $t = $this->tutor();
        $this->pet($t);
        $this->delete("/tutors/{$t->id}")->assertSessionHas('error');
        $this->assertDatabaseHas('tutors', ['id' => $t->id]);
    }

    public function test_crud_de_pet()
    {
        $t = $this->tutor();
        $this->post('/pets', ['tutor_id' => $t->id, 'nome' => 'Lua', 'especie' => 'Gato', 'idade' => 3, 'peso' => 4.5])
            ->assertRedirect('/pets');
        $p = Pet::first();
        $this->assertSame('Lua', $p->nome);

        $this->put("/pets/{$p->id}", ['tutor_id' => $t->id, 'nome' => 'Luna', 'especie' => 'Gato'])
            ->assertRedirect('/pets');
        $this->assertSame('Luna', $p->fresh()->nome);

        $this->delete("/pets/{$p->id}")->assertRedirect('/pets');
        $this->assertDatabaseCount('pets', 0);
    }

    public function test_pet_exige_tutor_existente()
    {
        $this->post('/pets', ['tutor_id' => 999, 'nome' => 'X', 'especie' => 'Y'])
            ->assertSessionHasErrors('tutor_id');
    }

    public function test_pet_com_consultas_nao_pode_ser_excluido()
    {
        $c = $this->consulta();
        $this->delete("/pets/{$c->pet_id}")->assertSessionHas('error');
        $this->assertDatabaseHas('pets', ['id' => $c->pet_id]);
    }

    public function test_crud_de_veterinario_e_crmv_unico()
    {
        $this->post('/veterinarios', ['nome' => 'Dr. A', 'crmv' => 'PE-9'])->assertRedirect('/veterinarios');
        $v = Veterinario::first();

        $this->post('/veterinarios', ['nome' => 'Dr. B', 'crmv' => 'PE-9'])->assertSessionHasErrors('crmv');

        $this->put("/veterinarios/{$v->id}", ['nome' => 'Dr. A2', 'crmv' => 'PE-9'])->assertSessionHasNoErrors();
        $this->assertSame('Dr. A2', $v->fresh()->nome);

        $this->delete("/veterinarios/{$v->id}")->assertRedirect('/veterinarios');
        $this->assertDatabaseCount('veterinarios', 0);
    }

    public function test_veterinario_com_consultas_nao_pode_ser_excluido()
    {
        $c = $this->consulta();
        $this->delete("/veterinarios/{$c->veterinario_id}")->assertSessionHas('error');
        $this->assertDatabaseHas('veterinarios', ['id' => $c->veterinario_id]);
    }

    public function test_crud_de_doenca()
    {
        $this->post('/doencas', ['nome' => 'Sarna', 'descricao' => 'Ácaros'])->assertRedirect('/doencas');
        $d = Doenca::first();

        $this->post('/doencas', ['nome' => 'Sarna'])->assertSessionHasErrors('nome');

        $this->put("/doencas/{$d->id}", ['nome' => 'Sarna sarcóptica'])->assertSessionHasNoErrors();
        $this->assertSame('Sarna sarcóptica', $d->fresh()->nome);

        $this->delete("/doencas/{$d->id}")->assertRedirect('/doencas');
        $this->assertDatabaseCount('doencas', 0);
    }

    public function test_excluir_doenca_nao_apaga_consultas()
    {
        $d = Doenca::create(['nome' => 'Otite']);
        $c = $this->consulta();
        $c->update(['doenca_id' => $d->id]);

        $this->delete("/doencas/{$d->id}");

        $this->assertDatabaseHas('consultas', ['id' => $c->id, 'doenca_id' => null]);
    }

    public function test_crud_de_consulta()
    {
        $pet = $this->pet();
        $vet = $this->vet();
        $d = Doenca::create(['nome' => 'Otite']);

        $this->post('/consultas', [
            'pet_id' => $pet->id, 'veterinario_id' => $vet->id, 'doenca_id' => $d->id,
            'data_hora' => '2026-10-15T09:00', 'motivo' => 'Coceira', 'diagnostico' => 'Otite', 'valor' => 150.5,
        ])->assertRedirect('/consultas');

        $c = Consulta::first();
        $this->assertSame('150.50', $c->valor);
        $this->assertSame('15/10/2026 09:00', $c->data_hora->format('d/m/Y H:i'));

        $this->get('/consultas')->assertSee('Coceira')->assertSee('150,50')->assertSee('Otite');
        $this->get("/consultas/{$c->id}/edit")->assertSee('2026-10-15T09:00');

        $this->put("/consultas/{$c->id}", [
            'pet_id' => $pet->id, 'veterinario_id' => $vet->id, 'doenca_id' => '',
            'data_hora' => '2026-10-16T10:15', 'motivo' => 'Retorno', 'valor' => 80,
        ])->assertRedirect('/consultas');
        $this->assertSame('Retorno', $c->fresh()->motivo);
        $this->assertNull($c->fresh()->doenca_id);

        $this->delete("/consultas/{$c->id}")->assertRedirect('/consultas');
        $this->assertDatabaseCount('consultas', 0);
    }

    public function test_consulta_valida_campos_obrigatorios()
    {
        $this->post('/consultas', [])
            ->assertSessionHasErrors(['pet_id', 'veterinario_id', 'data_hora', 'motivo', 'valor']);
    }

    public function test_mensagens_de_validacao_em_portugues()
    {
        $this->post('/tutors', [])->assertSessionHasErrors(['nome' => 'O campo nome é obrigatório.']);
    }

    public function test_seeder_roda_sem_erros()
    {
        $this->seed();
        $this->assertDatabaseCount('consultas', 2);
        $this->get('/consultas')->assertOk()->assertSee('Paçoca');
    }
}
