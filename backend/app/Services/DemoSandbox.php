<?php

namespace App\Services;

use App\Models\Usuario;
use Illuminate\Database\Connection;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Sanctum\PersonalAccessToken;
use RuntimeException;

class DemoSandbox
{
    public const CONEXAO = 'demo';

    public const NOME_USUARIO = 'visitante';

    private const LIMITE_SANDBOXES = 100;

    private const USUARIOS_EXEMPLO = ['maria.silva', 'joao.santos'];

    public function diretorio(): string
    {
        return config('app.demo_path');
    }

    public function caminho(int $tokenId): string
    {
        return $this->diretorio() . DIRECTORY_SEPARATOR . "sandbox-{$tokenId}.sqlite";
    }

    public function usuarioVisitante(): Usuario
    {
        $usuario = Usuario::where('is_demo', true)->first();

        if ($usuario) {
            return $usuario;
        }

        $nome = Usuario::where('usuario', self::NOME_USUARIO)->exists()
            ? self::NOME_USUARIO . '_' . Str::lower(Str::random(6))
            : self::NOME_USUARIO;

        $usuario = new Usuario(['usuario' => $nome, 'senha' => Hash::make(Str::random(64))]);
        $usuario->is_demo = true;
        $usuario->is_admin = false;
        $usuario->save();

        return $usuario;
    }

    public function criar(int $tokenId): string
    {
        $this->garantirDiretorio();

        $destino = $this->caminho($tokenId);
        $temporario = $destino . '.' . Str::random(8) . '.tmp';

        $impostos = DB::connection($this->conexaoPrincipal())
            ->table('impostos')
            ->get()
            ->map(fn ($imposto) => (array) $imposto)
            ->all();

        File::copy($this->modelo(), $temporario);

        try {
            $demo = $this->conectar($temporario);

            $demo->transaction(function () use ($demo, $impostos) {
                foreach (array_chunk($impostos, 50) as $lote) {
                    $demo->table('impostos')->insert($lote);
                }

                $agora = now();
                $senha = Hash::make(Str::random(64));
                $linha = fn (string $nome, bool $admin) => [
                    'usuario' => $nome,
                    'senha' => $senha,
                    'is_admin' => $admin,
                    'is_demo' => false,
                    'created_at' => $agora,
                    'updated_at' => $agora,
                ];

                $demo->table('usuarios')->insert([
                    $linha('admin', true),
                    ...array_map(fn ($nome) => $linha($nome, false), self::USUARIOS_EXEMPLO),
                ]);
            });
        } finally {
            DB::purge(self::CONEXAO);
        }

        rename($temporario, $destino);

        return $destino;
    }

    public function ativar(int $tokenId): void
    {
        $caminho = $this->caminho($tokenId);

        if (!File::exists($caminho)) {
            $this->criar($tokenId);
        }

        $this->conectar($caminho);
        DB::setDefaultConnection(self::CONEXAO);
    }

    public function remover(int $tokenId): void
    {
        DB::purge(self::CONEXAO);
        File::delete($this->caminho($tokenId));
    }

    public function limpar(): void
    {
        $this->garantirDiretorio();

        $visitante = Usuario::where('is_demo', true)->first();

        if ($visitante) {
            $expiracao = config('sanctum.expiration');

            if ($expiracao) {
                $visitante->tokens()->where('created_at', '<', now()->subMinutes($expiracao))->delete();
            }

            $excedentes = $visitante->tokens()->count() - (self::LIMITE_SANDBOXES - 1);

            if ($excedentes > 0) {
                $visitante->tokens()->orderBy('id')->limit($excedentes)->delete();
            }
        }

        foreach (File::glob($this->diretorio() . DIRECTORY_SEPARATOR . 'sandbox-*.sqlite') as $arquivo) {
            $tokenId = (int) Str::between(basename($arquivo), 'sandbox-', '.sqlite');

            if (!PersonalAccessToken::whereKey($tokenId)->exists()) {
                File::delete($arquivo);
            }
        }

        foreach (File::glob($this->diretorio() . DIRECTORY_SEPARATOR . '*.tmp') as $arquivo) {
            if (File::lastModified($arquivo) < now()->subHour()->getTimestamp()) {
                File::delete($arquivo);
            }
        }

        foreach (File::glob($this->diretorio() . DIRECTORY_SEPARATOR . 'modelo-*.sqlite') as $arquivo) {
            if ($arquivo !== $this->caminhoModelo()) {
                File::delete($arquivo);
            }
        }
    }

    private function modelo(): string
    {
        $modelo = $this->caminhoModelo();

        if (File::exists($modelo)) {
            return $modelo;
        }

        $temporario = $modelo . '.' . Str::random(8) . '.tmp';
        File::put($temporario, '');

        try {
            $this->conectar($temporario);

            $codigo = Artisan::call('migrate', [
                '--database' => self::CONEXAO,
                '--force' => true,
            ]);

            if ($codigo !== 0) {
                throw new RuntimeException('Falha ao criar o banco modelo do modo visitante: ' . Artisan::output());
            }
        } finally {
            DB::purge(self::CONEXAO);
        }

        if (File::exists($modelo)) {
            File::delete($temporario);
        } else {
            rename($temporario, $modelo);
        }

        return $modelo;
    }

    private function caminhoModelo(): string
    {
        $migrations = collect(File::files(database_path('migrations')))
            ->map(fn ($arquivo) => $arquivo->getFilename())
            ->sort()
            ->implode(',');

        return $this->diretorio() . DIRECTORY_SEPARATOR . 'modelo-' . substr(md5($migrations), 0, 12) . '.sqlite';
    }

    private function conectar(string $caminho): Connection
    {
        config(['database.connections.' . self::CONEXAO . '.database' => $caminho]);
        DB::purge(self::CONEXAO);

        return DB::connection(self::CONEXAO);
    }

    private function conexaoPrincipal(): string
    {
        $padrao = DB::getDefaultConnection();

        if ($padrao === self::CONEXAO) {
            throw new RuntimeException('A sandbox não pode ser criada a partir de outra sandbox.');
        }

        return $padrao;
    }

    private function garantirDiretorio(): void
    {
        File::ensureDirectoryExists($this->diretorio());
    }
}
