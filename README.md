# 📰 News Full - Laravel + Vue.js

Sistema de gerenciamento de páginas desenvolvido com Laravel (backend) e Vue.js + TailwindCSS (frontend).

## 🚀 Tecnologias Utilizadas

-   **Backend**: Laravel 10 (PHP)
-   **Frontend**: Vue.js 3
-   **Estilização**: TailwindCSS
-   **Banco de Dados**: MySQL
-   **Bundler**: Vite

## 📋 Requisitos

-   PHP 8.1 ou superior
-   Composer
-   Node.js 16+ e NPM
-   MySQL 5.7+ ou 8.0+
-   HeidiSQL (ou outro cliente MySQL)

## 📦 Instalação

### 1. Clone e Configure

```bash
# Já está na pasta do projeto
cd news-full

# Instalar dependências do Composer (se necessário)
composer install

# Instalar dependências do NPM (se necessário)
npm install
```

### 2. Configurar Banco de Dados

#### Opção A: Via HeidiSQL (Interface Gráfica)

1. Abra o **HeidiSQL**
2. Conecte-se ao seu servidor MySQL
3. Clique com botão direito → **Criar novo** → **Banco de dados**
4. Nome: `news_full`
5. Codificação: `utf8mb4_unicode_ci`
6. Clique em **OK**

#### Opção B: Via SQL (Arquivo Incluso)

1. Abra o HeidiSQL
2. Vá em **Arquivo** → **Executar arquivo SQL**
3. Selecione o arquivo `database_setup.sql`
4. Execute

### 3. Configurar Variáveis de Ambiente

Edite o arquivo `.env` na raiz do projeto:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=news_full
DB_USERNAME=root
DB_PASSWORD=sua_senha_mysql
```

> ⚠️ **IMPORTANTE**: Substitua `sua_senha_mysql` pela senha do seu MySQL. Se não houver senha, deixe em branco.

### 4. Executar Migrations

```bash
php artisan migrate
```

Este comando criará a tabela `pages` com a estrutura:

| Campo      | Tipo         | Descrição              |
| ---------- | ------------ | ---------------------- |
| id         | BIGINT (AI)  | ID auto-incremento     |
| nome       | VARCHAR(255) | Nome da página         |
| status     | BOOLEAN      | 1 = ativo, 0 = inativo |
| created_at | TIMESTAMP    | Data de criação        |
| updated_at | TIMESTAMP    | Data de atualização    |

## ▶️ Como Executar

### Inicie 2 Terminais

**Terminal 1 - Servidor Laravel:**

```bash
php artisan serve
```

Servidor rodando em: http://127.0.0.1:8000

**Terminal 2 - Vite (Assets):**

```bash
npm run dev
```

### Acesse a Aplicação

Abra seu navegador em: **http://127.0.0.1:8000**

## 🎯 Funcionalidades

### Endpoints da API

#### `GET /api/pages`

Retorna todas as páginas cadastradas.

**Resposta:**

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

#### `POST /api/pages`

Cria uma nova página.

**Requisição:**

```json
{
    "nome": "Nova Página",
    "status": 1
}
```

**Validações:**

-   `nome`: obrigatório, string, máximo 255 caracteres
-   `status`: obrigatório, boolean (0 ou 1)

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

### Interface Web

A interface Vue.js inclui:

-   ✅ Formulário para adicionar páginas
-   📋 Lista de páginas cadastradas
-   🎨 Design moderno com TailwindCSS
-   🔄 Atualizações em tempo real
-   ✔️ Toggle de status (Ativo/Inativo)
-   💬 Feedback visual de sucesso/erro

## 📁 Estrutura do Projeto

```
news-full/
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       └── PageController.php    # Controller da API
│   └── Models/
│       └── Page.php                  # Model Page
├── database/
│   └── migrations/
│       └── *_create_pages_table.php  # Migration da tabela pages
├── resources/
│   ├── css/
│   │   └── app.css                   # TailwindCSS
│   ├── js/
│   │   ├── app.js                    # Bootstrap Vue
│   │   └── App.vue                   # Componente Principal
│   └── views/
│       └── welcome.blade.php         # View principal
├── routes/
│   └── api.php                       # Rotas da API
├── INSTRUCOES.md                     # Instruções detalhadas
├── database_setup.sql                # Script SQL para HeidiSQL
└── README.md                         # Este arquivo
```

## 🛠️ Comandos Úteis

```bash
# Limpar cache do Laravel
php artisan cache:clear
php artisan config:clear
php artisan route:clear

# Listar todas as rotas
php artisan route:list

# Reverter última migration
php artisan migrate:rollback

# Compilar para produção
npm run build

# Executar testes (se configurado)
php artisan test
```

## ❓ Solução de Problemas

### Erro: "SQLSTATE[HY000] [2002]"

✅ Verifique se o MySQL está rodando
✅ Confirme as credenciais no `.env`
✅ Teste a conexão no HeidiSQL

### Página em branco

✅ Verifique o console do navegador (F12)
✅ Confirme se `npm run dev` está rodando
✅ Execute `php artisan cache:clear`

### Erro ao executar migrations

✅ Verifique se o banco `news_full` existe
✅ Confirme permissões do usuário MySQL
✅ Execute `php artisan config:clear`

### Assets não carregam

✅ Execute `npm install`
✅ Execute `npm run dev`
✅ Limpe o cache do navegador

## 📝 Próximos Passos

-   [ ] Adicionar autenticação de usuários
-   [ ] Implementar método UPDATE e DELETE
-   [ ] Adicionar paginação na listagem
-   [ ] Criar filtros e busca
-   [ ] Adicionar upload de imagens
-   [ ] Implementar soft deletes

## 📄 Licença

Este projeto é de código aberto para fins educacionais.

## 👨‍💻 Desenvolvido com

-   Laravel Framework
-   Vue.js
-   TailwindCSS
-   Axios
-   Vite

---

**Desenvolvido em 29 de Outubro de 2025**

Para mais informações, consulte o arquivo `INSTRUCOES.md`.
