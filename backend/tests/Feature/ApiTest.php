<?php

namespace Tests\Feature;

use App\Models\Imposto;
use App\Models\Usuario;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ApiTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    private function api(): static
    {
        return $this->withHeaders([
            'X-Frontend-Token' => config('app.frontend_secret'),
            'Accept' => 'application/json',
        ]);
    }

    private function admin(): Usuario
    {
        return Usuario::where('usuario', 'admin')->firstOrFail();
    }

    private function interno(): Usuario
    {
        return Usuario::create(['usuario' => 'interno', 'senha' => bcrypt('12345678')]);
    }

    private function impostoValido(array $extra = []): array
    {
        return [
            'sigla' => 'TX',
            'nome_completo' => 'Taxa de Teste',
            'icone' => 'dolar',
            'descricao' => 'Descrição',
            'finalidade' => 'Finalidade',
            'curiosidades' => [' primeira ', '', 'segunda'],
            ...$extra,
        ];
    }

    public function test_api_exige_header_do_frontend(): void
    {
        $this->getJson('/api/impostos')->assertForbidden();
    }

    public function test_health_check_nao_exige_header(): void
    {
        $this->get('/up')->assertOk();
    }

    public function test_listagem_de_impostos_e_publica(): void
    {
        $this->api()->getJson('/api/impostos')
            ->assertOk()
            ->assertJsonCount(3)
            ->assertJsonPath('0.curiosidades.0', fn ($v) => is_string($v));
    }

    public function test_escrita_de_impostos_exige_login(): void
    {
        $this->api()->postJson('/api/impostos', $this->impostoValido())->assertUnauthorized();
        $this->api()->deleteJson('/api/impostos/1')->assertUnauthorized();
    }

    public function test_login_e_logout_revogam_o_token(): void
    {
        $this->api()->postJson('/api/login', ['usuario' => 'admin', 'senha' => 'errada'])
            ->assertStatus(422)
            ->assertJsonPath('errors.usuario.0', 'As credenciais estão incorretas.');

        $token = $this->api()->postJson('/api/login', ['usuario' => 'admin', 'senha' => config('app.admin_password')])
            ->assertOk()
            ->assertJsonPath('usuario.is_admin', true)
            ->assertJsonMissingPath('usuario.senha')
            ->json('token');

        $this->api()->withToken($token)->postJson('/api/logout')->assertOk();
        $this->assertDatabaseCount('personal_access_tokens', 0);
    }

    public function test_interno_gerencia_impostos(): void
    {
        Sanctum::actingAs($this->interno());

        $id = $this->api()->postJson('/api/impostos', $this->impostoValido())
            ->assertCreated()
            ->assertJsonPath('curiosidades', ['primeira', 'segunda'])
            ->json('id');

        $this->api()->postJson('/api/impostos', $this->impostoValido(['sigla' => 'T2', 'curiosidades' => null]))
            ->assertCreated()
            ->assertJsonPath('curiosidades', []);

        $this->api()->putJson("/api/impostos/{$id}", $this->impostoValido(['nome_completo' => 'Novo nome']))
            ->assertOk()
            ->assertJsonPath('nome_completo', 'Novo nome');

        $this->api()->deleteJson("/api/impostos/{$id}")->assertOk();
        $this->api()->deleteJson("/api/impostos/{$id}")->assertNotFound();
    }

    public function test_validacao_de_imposto_em_portugues(): void
    {
        Sanctum::actingAs($this->interno());

        $this->api()->postJson('/api/impostos', $this->impostoValido(['sigla' => 'IPTU', 'icone' => 'inexistente']))
            ->assertStatus(422)
            ->assertJsonPath('errors.sigla.0', 'Este valor de sigla já está em uso.')
            ->assertJsonPath('errors.icone.0', 'O valor selecionado para ícone é inválido.');
    }

    public function test_interno_nao_acessa_usuarios(): void
    {
        Sanctum::actingAs($this->interno());

        $this->api()->getJson('/api/usuarios')->assertForbidden();
        $this->api()->postJson('/api/usuarios', ['usuario' => 'x', 'senha' => '12345678'])->assertForbidden();
    }

    public function test_admin_gerencia_usuarios_internos(): void
    {
        Sanctum::actingAs($this->admin());

        $this->api()->postJson('/api/usuarios', ['usuario' => 'com espaco', 'senha' => '12345678'])
            ->assertStatus(422)
            ->assertJsonPath('errors.usuario.0', 'O usuário não pode conter espaços.');

        $id = $this->api()->postJson('/api/usuarios', ['usuario' => 'novo', 'senha' => '12345678'])
            ->assertCreated()
            ->assertJsonPath('is_admin', false)
            ->json('id');

        $this->api()->putJson("/api/usuarios/{$id}", ['usuario' => 'renomeado', 'senha' => ''])
            ->assertOk()
            ->assertJsonPath('usuario', 'renomeado');

        $this->api()->deleteJson("/api/usuarios/{$id}")->assertOk();
    }

    public function test_admin_nao_pode_ser_editado_nem_excluido(): void
    {
        $admin = $this->admin();
        Sanctum::actingAs($admin);

        $this->api()->putJson("/api/usuarios/{$admin->id}", ['usuario' => 'outro'])->assertForbidden();
        $this->api()->deleteJson("/api/usuarios/{$admin->id}")->assertForbidden();
        $this->assertDatabaseHas('usuarios', ['usuario' => 'admin', 'is_admin' => true]);
    }
}
