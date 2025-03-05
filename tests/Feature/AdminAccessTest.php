<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\User;

class AdminAccessTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function utilizador_normal_nao_pode_aceder_a_rotas_de_admin()
    {
        $user = User::factory()->create(['is_admin' => false]);
        $this->actingAs($user);
        $response = $this->get('/admin/utilizadores');
        $response->assertStatus(403);
    }

    /** @test */
    public function admin_consegue_aceder_a_rotas_de_admin()
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $this->actingAs($admin);
        $response = $this->get('/admin/utilizadores');
        $response->assertStatus(200);
        $response->assertViewIs('users.index');
    }
}
