<?php

namespace Tests\Feature;

use App\Models\Usuario;
use App\Services\DemoSandbox;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\File;
use Laravel\Sanctum\PersonalAccessToken;
use Tests\TestCase;

class ModoVisitanteTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    private string $pasta;

    protected function setUp(): void
    {
        parent::setUp();

        $this->pasta = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'sefaz-demo-' . uniqid();
        config(['app.demo_path' => $this->pasta]);
    }

    protected function tearDown(): void
    {
        File::deleteDirectory($this->pasta);

        parent::tearDown();
    }

    private function api(?string $token = null): static
    {
        $this->flushHeaders();
        $this->app['auth']->forgetGuards();

        $headers = [
            'X-Frontend-Token' => config('app.frontend_secret'),
            'Accept' => 'application/json',
        ];

        if ($token) {
            $headers['Authorization'] = "Bearer {$token}";
        }

        return $this->withHeaders($headers);
    }

    private function entrarComoVisitante(): string
    {
        return $this->api()->postJson('/api/login/visitante')
            ->assertOk()
            ->assertJsonPath('usuario.is_demo', true)
            ->assertJsonPath('usuario.is_admin', false)
            ->json('token');
    }

    private function tokenId(string $token): int
    {
        return PersonalAccessToken::findToken($token)->getKey();
    }

    private function imposto(array $extra = []): array
    {
        return [
            'sigla' => 'DEMO',
            'nome_completo' => 'Imposto de Demonstração',
            'icone' => 'dolar',
            'descricao' => 'Criado por um visitante',
            'finalidade' => 'Teste',
            'curiosidades' => ['Só o visitante vê isto'],
            ...$extra,
        ];
    }

    public function test_login_de_visitante_cria_sandbox_com_dados_oficiais(): void
    {
        $token = $this->entrarComoVisitante();

        $this->assertFileExists(app(DemoSandbox::class)->caminho($this->tokenId($token)));

        $this->api($token)->getJson('/api/impostos')->assertOk()->assertJsonCount(3);
    }

    public function test_alteracoes_do_visitante_ficam_apenas_na_sandbox(): void
    {
        $token = $this->entrarComoVisitante();

        $this->api($token)->postJson('/api/impostos', $this->imposto())->assertCreated();
        $this->api($token)->deleteJson('/api/impostos/1')->assertOk();

        $this->api($token)->getJson('/api/impostos')
            ->assertJsonCount(3)
            ->assertJsonFragment(['sigla' => 'DEMO'])
            ->assertJsonMissing(['sigla' => 'IPTU']);

        $this->api()->getJson('/api/impostos')
            ->assertJsonCount(3)
            ->assertJsonFragment(['sigla' => 'IPTU'])
            ->assertJsonMissing(['sigla' => 'DEMO']);

        $this->assertDatabaseMissing('impostos', ['sigla' => 'DEMO']);
        $this->assertDatabaseHas('impostos', ['id' => 1, 'sigla' => 'IPTU']);
    }

    public function test_sandboxes_de_visitantes_diferentes_sao_isoladas(): void
    {
        $primeiro = $this->entrarComoVisitante();
        $segundo = $this->entrarComoVisitante();

        $this->api($primeiro)->postJson('/api/impostos', $this->imposto())->assertCreated();

        $this->api($segundo)->getJson('/api/impostos')->assertJsonMissing(['sigla' => 'DEMO']);
    }

    public function test_visitante_gerencia_usuarios_apenas_na_sandbox(): void
    {
        $token = $this->entrarComoVisitante();

        $this->api($token)->getJson('/api/usuarios')
            ->assertOk()
            ->assertJsonCount(3)
            ->assertJsonFragment(['usuario' => 'maria.silva']);

        $this->api($token)->postJson('/api/usuarios', ['usuario' => 'novo.usuario', 'senha' => '12345678'])
            ->assertCreated();

        $adminDaSandbox = collect($this->api($token)->getJson('/api/usuarios')->json())
            ->firstWhere('usuario', 'admin');

        $this->api($token)->deleteJson("/api/usuarios/{$adminDaSandbox['id']}")->assertForbidden();

        $this->assertDatabaseMissing('usuarios', ['usuario' => 'novo.usuario']);
        $this->assertDatabaseMissing('usuarios', ['usuario' => 'maria.silva']);
    }

    public function test_logout_do_visitante_remove_a_sandbox(): void
    {
        $token = $this->entrarComoVisitante();
        $caminho = app(DemoSandbox::class)->caminho($this->tokenId($token));

        $this->api($token)->postJson('/api/logout')->assertOk();

        $this->assertFileDoesNotExist($caminho);
        $this->api($token)->getJson('/api/me')->assertUnauthorized();
    }

    public function test_sandbox_e_recriada_se_o_arquivo_sumir(): void
    {
        $token = $this->entrarComoVisitante();
        File::delete(app(DemoSandbox::class)->caminho($this->tokenId($token)));

        $this->api($token)->getJson('/api/impostos')->assertOk()->assertJsonCount(3);
    }

    public function test_limpeza_remove_sandboxes_de_tokens_expirados(): void
    {
        $antigo = $this->entrarComoVisitante();
        $caminho = app(DemoSandbox::class)->caminho($this->tokenId($antigo));

        $this->travel(config('sanctum.expiration') + 1)->minutes();
        $this->entrarComoVisitante();

        $this->assertFileDoesNotExist($caminho);
        $this->assertNull(PersonalAccessToken::findToken($antigo));
    }

    public function test_visitante_nao_entra_pelo_login_com_senha(): void
    {
        $this->entrarComoVisitante();

        $this->api()->postJson('/api/login', ['usuario' => DemoSandbox::NOME_USUARIO, 'senha' => 'qualquer'])
            ->assertStatus(422);
    }

    public function test_usuario_visitante_nao_aparece_para_o_admin_real(): void
    {
        $this->entrarComoVisitante();
        $visitante = Usuario::where('is_demo', true)->firstOrFail();

        $admin = Usuario::where('usuario', 'admin')->firstOrFail();
        $token = $admin->createToken('teste')->plainTextToken;

        $this->api($token)->getJson('/api/usuarios')
            ->assertOk()
            ->assertJsonMissing(['usuario' => $visitante->usuario]);

        $this->api($token)->deleteJson("/api/usuarios/{$visitante->id}")->assertNotFound();
    }
}
