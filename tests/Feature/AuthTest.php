<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\User;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function utilizador_nao_autenticado_e_redirecionado_para_iniciar_sessao()
    {
        $response = $this->get('/dashboard');
        $response->assertRedirect('/login');
    }

    /** @test */
    public function utilizador_consegue_registar_e_iniciar_sessao()
    {
        $responseRegisto = $this->post('/register', [
            'name' => 'Utilizador Teste',
            'email' => '[email protected]',
            'password' => 'senha-segura',
            'password_confirmation' => 'senha-segura',
        ]);
        $responseRegisto->assertRedirect('/dashboard');
        $this->assertDatabaseHas('users', ['email' => '[email protected]']);
        auth()->logout();

        $user = User::factory()->create(['password' => bcrypt('senha-teste')]);
        $responseLogin = $this->post('/login', [
            'email' => $user->email,
            'password' => 'senha-teste',
        ]);
        $responseLogin->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($user);
    }
}
