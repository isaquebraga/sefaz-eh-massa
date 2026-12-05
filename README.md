# 💰 Sefaz é Massa!

> Projeto desenvolvido como parte do processo seletivo da **Secretaria Municipal de Fazenda de Maceió (SEFAZ)**.  

> O objetivo é apresentar um **guia explicativo dos impostos** voltado aos cidadãos maceioenses, com uma **interface moderna, responsiva e interativa** para visualização e administração de dados fiscais.

---

## 🧠 Sobre o Projeto

O **Sefaz é Massa!** foi criado para facilitar o acesso à informação sobre os impostos municipais, explicando sua **importância, finalidade e descrição** de forma simples e acessível.

Além disso, o sistema possui uma **camada administrativa** voltada à gestão dos dados fiscais, com diferentes níveis de acesso, garantindo segurança e organização.

---

## 🔐 Níveis de Acesso

O sistema possui **três níveis de usuário**, cada um com permissões específicas. As permissões são verificadas no **backend** (tokens do Laravel Sanctum e a coluna `is_admin` dos usuários), não apenas na interface:

### 👤 Usuário Externo
- Acessa o site público.
- Pode visualizar informações sobre os impostos (sigla, descrição, finalidade, etc).
- Não tem acesso à área administrativa.

### 🧑‍💼 Usuário Interno
- Possui acesso ao **painel administrativo**.
- Pode **criar, editar e excluir impostos**.

### 👑 Usuário Administrador
- Tem todas as permissões do usuário interno.
- Além disso, pode **criar, editar e excluir usuários internos**.
- Usuários administradores não podem ser editados nem excluídos pelo painel.

> 💡 Ao rodar o projeto **localmente**, o seeder cria o administrador com as credenciais abaixo:
> ```
> Usuário: admin
> Senha: admin123
> ```
> A senha vem da variável `ADMIN_PASSWORD` do `backend/.env` (padrão: `admin123`). Em produção, defina uma senha forte nessa variável.

> **Observação:** no ambiente de deploy as credenciais administrativas são diferentes das listadas acima.

### 🧪 Modo Visitante (demonstração)
Quer testar o painel sem credenciais? Na tela de login, clique em **"Entrar como visitante"**.

- Cada visitante recebe uma **cópia isolada do banco** (um arquivo SQLite próprio), criada na hora com os impostos oficiais e alguns usuários de exemplo.
- Dentro da cópia, o visitante tem acesso de administrador: pode **criar, editar e excluir impostos e usuários** à vontade.
- As alterações aparecem **só para ele**, inclusive na página pública de impostos. Para todos os outros, o site continua com o conteúdo oficial.
- A cópia é apagada ao sair ou quando o token expira (8 horas).

Como funciona: um middleware identifica o token do visitante e troca a conexão padrão do banco para a sandbox dele antes de chegar aos controllers. Os testes em `backend/tests/Feature/ModoVisitanteTest.php` garantem que o banco principal nunca é alterado.

---

## 🧩 Requisitos do Desafio

O projeto foi desenvolvido conforme os requisitos definidos pela SEFAZ:

- **Frontend:** Vue.js  
- **Backend:** Laravel (PHP)  
- **Banco de Dados:** SQLite  
- **Deve conter CRUD** completo  
- Extra: **Camada de Login** protegendo o CRUD e **Containerização via Docker**  
- E o principal: **abusar da criatividade!** ✨  

---

## 💻 Tecnologias

### 🧠 Backend
- **PHP 8.2**
- **Laravel 12**
- **SQLite** 
- **Composer** 

### 🎨 Frontend
- **Vue.js 3**
- **Vite** 
- **CSS Puro** 

### 🐳 Containerização
- **Docker & Docker Compose**  

---

## 🚀 Funcionalidades

✅ Visualização pública de impostos (usuário externo)  
✅ CRUD completo de impostos (usuário interno)  
✅ Gerenciamento de usuários internos (usuário administrador)  
✅ Sistema de autenticação e controle de acesso  
✅ Modo visitante com banco isolado por sessão  
✅ Aviso e novas tentativas automáticas enquanto o servidor acorda  
✅ Interface simples, moderna e responsiva  
✅ Ambiente local containerizado com Docker  

---

## 📦 Instalação

### 🔧 Requisitos

Antes de iniciar, você precisa ter instalado em sua máquina:

- [Docker](https://www.docker.com/)
- [Docker Compose](https://docs.docker.com/compose/)

---

### ▶️ Executando o Projeto com Docker

1. **Clone o repositório:**
   ```bash
   git clone https://github.com/isaquebraga/sefaz-eh-massa.git
   cd sefaz-eh-massa
   ```

2. **Construa e inicie os containers:**
   ```bash
   docker compose up --build
   ```

3. **Aguarde a inicialização completa dos serviços.**

4. **Acesse o [site](http://127.0.0.1:5173).**

> ⚙️ O backend usa banco SQLite, criado e populado automaticamente na primeira execução. Nas execuções seguintes, apenas as migrations pendentes são aplicadas.

### ⚙️ Variáveis de ambiente

| Onde | Variável | Para que serve |
|---|---|---|
| `backend/.env` | `FRONTEND_SECRET` | Valor esperado no header `X-Frontend-Token` |
| `backend/.env` | `ADMIN_PASSWORD` | Senha do usuário `admin` criado pelo seeder |
| `backend/.env` | `SANCTUM_EXPIRATION` | Validade do login, em minutos (padrão: 480) |
| `frontend/.env` | `VITE_API_URL` | URL do backend (com ou sem `/api`). Padrão: `http://127.0.0.1:8000` em dev e o backend do Render no build de produção |
| `frontend/.env` | `VITE_FRONTEND_TOKEN` | Deve ser igual ao `FRONTEND_SECRET` |

Veja os arquivos `.env.example` de cada pasta.

### 🧪 Testes

```bash
cd backend
php artisan test
```

---

## 🌐 Deploy Online

🔗 Back: https://sefaz-eh-massa.onrender.com

🔗 Front: https://sefaz-eh-massa.vercel.app/

> 💡 O backend está no plano gratuito do Render, que hiberna o servidor após um tempo sem uso. Para lidar com isso:
> - um monitor externo acessa o health check (`/up`) a cada poucos minutos, mantendo o servidor acordado;
> - o frontend já começa a acordar o backend assim que o site abre;
> - se ainda assim a resposta demorar, o site mostra um aviso de "Acordando o servidor…" e tenta de novo sozinho.
>
> Basta abrir o front normalmente.

---

## 💡 Estrutura do Projeto
    sefaz-eh-massa/
    ├── backend/            # Aplicação Laravel (API e lógica de negócios)
    │   ├── app/
    │   ├── database/
    │   ├── routes/
    │   └── Dockerfile
    ├── frontend/           # Aplicação Vue.js (interface do usuário)
    │   ├── src/
    │   ├── public/
    │   └── Dockerfile
    ├── docker-compose.yml  # Orquestração dos containers
    └── README.md           # Documentação do projeto

---

## 🤝 Contribuindo

Contribuições são sempre bem-vindas!

Sinta-se à vontade para abrir issues, enviar PRs ou sugerir melhorias criativas.

1. Faça um fork do projeto

2. Crie uma branch para sua feature:
    ```bash
    git checkout -b feature/minha-feature
    ```

3. Faça o commit:
    ```bash
    git commit -m "feat: adiciona nova funcionalidade"
    ```

4. Envie para o repositório remoto:
    ```bash
    git push origin feature/minha-feature
    ```

---

## 📝 Licença

Este projeto está sob a Licença MIT.

Consulte o arquivo [LICENSE](https://github.com/isaquebraga/sefaz-eh-massa/blob/main/LICENSE) para mais detalhes.

---

## ✨ Agradecimentos

Desenvolvido com 💙 e criatividade para a Secretaria Municipal de Fazenda de Maceió ([SEFAZ](https://maceio.al.gov.br/secretarias-e-orgaos/sefaz)).