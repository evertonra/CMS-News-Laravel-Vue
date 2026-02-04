# Instruções de Instalação e Configuração

## ✅ Projeto Criado com Sucesso!

Seu projeto Laravel + Vue.js com TailwindCSS foi criado com sucesso!

## 📋 Estrutura do Projeto

### Backend (Laravel)

-   **Migration**: `database/migrations/2025_10_29_192449_create_pages_table.php`
-   **Model**: `app/Models/Page.php`
-   **Controller**: `app/Http/Controllers/PageController.php`
-   **Rotas API**: `routes/api.php`

### Frontend (Vue.js + TailwindCSS)

-   **Componente Principal**: `resources/js/App.vue`
-   **CSS**: `resources/css/app.css`
-   **JavaScript**: `resources/js/app.js`
-   **View**: `resources/views/welcome.blade.php`

## 🗄️ Configuração do Banco de Dados MySQL no HeidiSQL

### Passo 1: Criar o Banco de Dados no HeidiSQL

1. Abra o **HeidiSQL**
2. Conecte-se ao seu servidor MySQL
3. Clique com o botão direito em "Unnamed" (ou seu servidor) e selecione **"Criar novo" → "Banco de dados"**
4. Digite o nome do banco de dados: **`news_full`**
5. Selecione a codificação: **`utf8mb4_unicode_ci`**
6. Clique em **OK**

### Passo 2: Configurar o arquivo .env

Edite o arquivo `.env` na raiz do projeto e configure as seguintes linhas:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=news_full
DB_USERNAME=root
DB_PASSWORD=root
```

**Importante**: Substitua `sua_senha_aqui` pela senha do seu MySQL. Se não houver senha, deixe em branco.

### Passo 3: Executar as Migrations

Abra o terminal na pasta do projeto e execute:

```bash
php artisan migrate
```

Este comando criará a tabela `pages` no banco de dados com a seguinte estrutura:

-   **id** (bigint, auto-increment, chave primária)
-   **nome** (varchar)
-   **status** (boolean: 1 = ativo, 0 = inativo)
-   **created_at** (timestamp)
-   **updated_at** (timestamp)

## 🚀 Como Executar o Projeto

### Terminal 1 - Backend (Laravel)

```bash
php artisan serve
```

O servidor Laravel estará rodando em: **http://127.0.0.1:8000**

### Terminal 2 - Frontend (Vite)

```bash
npm run dev
```

O Vite compilará os assets do Vue.js e TailwindCSS.

### Acessar a Aplicação

Abra o navegador e acesse: **http://127.0.0.1:8000**

## 📡 Endpoints da API

### GET /api/pages

Retorna todas as páginas cadastradas.

**Resposta (exemplo):**

```json
[
    {
        "id": 1,
        "nome": "Página Inicial",
        "status": 1,
        "created_at": "2025-10-29T19:30:00.000000Z",
        "updated_at": "2025-10-29T19:30:00.000000Z"
    }
]
```

### POST /api/pages

Cria uma nova página.

**Corpo da Requisição:**

```json
{
    "nome": "Nova Página",
    "status": 1
}
```

**Resposta:**

```json
{
    "id": 2,
    "nome": "Nova Página",
    "status": 1,
    "created_at": "2025-10-29T19:35:00.000000Z",
    "updated_at": "2025-10-29T19:35:00.000000Z"
}
```

**Validações:**

-   `nome`: obrigatório, string, máximo 255 caracteres
-   `status`: obrigatório, boolean (0 ou 1)

## 🎨 Interface do Usuário

A interface Vue.js inclui:

-   ✨ Design moderno com TailwindCSS
-   📝 Formulário para adicionar novas páginas
-   📋 Lista de páginas cadastradas
-   🎯 Status visual (ativo/inativo)
-   ⚡ Atualizações em tempo real
-   💬 Mensagens de feedback

## 📝 Observações

-   O ID é gerado automaticamente pelo MySQL (auto-increment)
-   O status padrão é 1 (ativo)
-   O CORS já está configurado para aceitar requisições do frontend
-   O projeto usa Laravel 10 e Vue 3

## 🛠️ Comandos Úteis

```bash
# Limpar cache
php artisan cache:clear
php artisan config:clear

# Ver rotas
php artisan route:list

# Criar nova migration
php artisan make:migration nome_da_migration

# Reverter última migration
php artisan migrate:rollback

# Compilar assets para produção
npm run build
```

## ❓ Problemas Comuns

### "SQLSTATE[HY000] [2002] No connection could be made"

-   Verifique se o MySQL está rodando
-   Confirme as credenciais no arquivo `.env`

### "npm run dev" não funciona

-   Execute `npm install` novamente
-   Verifique se o Node.js está instalado

### Página em branco

-   Verifique o console do navegador (F12)
-   Confirme se o `npm run dev` está rodando
-   Limpe o cache do Laravel

## 🎉 Pronto!

Seu projeto está configurado e pronto para uso. Você pode começar a adicionar páginas através da interface web!
