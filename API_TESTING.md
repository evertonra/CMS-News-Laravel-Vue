# 🧪 Guia de Testes da API

Este documento contém exemplos práticos para testar os endpoints da API de Páginas.

## 📍 URL Base

```
http://127.0.0.1:8000/api
```

## 🔍 Testando Endpoints

### 1. Listar Todas as Páginas

**GET** `/api/pages`

#### Via cURL (PowerShell - Windows):

```powershell
curl http://127.0.0.1:8000/api/pages
```

#### Via cURL (CMD - Windows):

```cmd
curl http://127.0.0.1:8000/api/pages
```

#### Via PowerShell (Invoke-WebRequest):

```powershell
Invoke-WebRequest -Uri "http://127.0.0.1:8000/api/pages" -Method GET | Select-Object -ExpandProperty Content
```

#### Via Postman:

-   Método: **GET**
-   URL: `http://127.0.0.1:8000/api/pages`
-   Headers: `Accept: application/json`

#### Resposta Esperada:

```json
[
    {
        "id": 1,
        "nome": "Página Inicial",
        "status": 1,
        "created_at": "2025-10-29T19:30:00.000000Z",
        "updated_at": "2025-10-29T19:30:00.000000Z"
    },
    {
        "id": 2,
        "nome": "Sobre Nós",
        "status": 0,
        "created_at": "2025-10-29T19:31:00.000000Z",
        "updated_at": "2025-10-29T19:31:00.000000Z"
    }
]
```

---

### 2. Criar Nova Página (Ativa)

**POST** `/api/pages`

#### Via cURL (PowerShell - Windows):

```powershell
$body = @{
    nome = "Minha Nova Página"
    status = 1
} | ConvertTo-Json

Invoke-WebRequest -Uri "http://127.0.0.1:8000/api/pages" `
    -Method POST `
    -Headers @{"Content-Type"="application/json"; "Accept"="application/json"} `
    -Body $body | Select-Object -ExpandProperty Content
```

#### Via cURL (CMD/Bash):

```bash
curl -X POST http://127.0.0.1:8000/api/pages ^
  -H "Content-Type: application/json" ^
  -H "Accept: application/json" ^
  -d "{\"nome\":\"Minha Nova Página\",\"status\":1}"
```

#### Via Postman:

-   Método: **POST**
-   URL: `http://127.0.0.1:8000/api/pages`
-   Headers:
    -   `Content-Type: application/json`
    -   `Accept: application/json`
-   Body (raw JSON):

```json
{
    "nome": "Minha Nova Página",
    "status": 1
}
```

#### Resposta Esperada (201 Created):

```json
{
    "id": 3,
    "nome": "Minha Nova Página",
    "status": 1,
    "created_at": "2025-10-29T20:00:00.000000Z",
    "updated_at": "2025-10-29T20:00:00.000000Z"
}
```

---

### 3. Criar Nova Página (Inativa)

**POST** `/api/pages`

#### Via PowerShell:

```powershell
$body = @{
    nome = "Página em Desenvolvimento"
    status = 0
} | ConvertTo-Json

Invoke-WebRequest -Uri "http://127.0.0.1:8000/api/pages" `
    -Method POST `
    -Headers @{"Content-Type"="application/json"; "Accept"="application/json"} `
    -Body $body | Select-Object -ExpandProperty Content
```

#### Via Postman:

Body (raw JSON):

```json
{
    "nome": "Página em Desenvolvimento",
    "status": 0
}
```

---

## ⚠️ Testes de Validação

### Teste 1: Nome Vazio (Deve Falhar)

```json
{
    "nome": "",
    "status": 1
}
```

**Resposta Esperada (422 Unprocessable Entity):**

```json
{
    "message": "The nome field is required.",
    "errors": {
        "nome": ["The nome field is required."]
    }
}
```

### Teste 2: Status Inválido (Deve Falhar)

```json
{
    "nome": "Teste",
    "status": "ativo"
}
```

**Resposta Esperada (422):**

```json
{
    "message": "The status field must be true or false.",
    "errors": {
        "status": ["The status field must be true or false."]
    }
}
```

### Teste 3: Nome Muito Longo (Deve Falhar)

```json
{
    "nome": "Lorem ipsum dolor sit amet consectetur adipiscing elit sed do eiusmod tempor incididunt ut labore et dolore magna aliqua ut enim ad minim veniam quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat duis aute irure dolor in reprehenderit",
    "status": 1
}
```

**Resposta Esperada (422):**

```json
{
    "message": "The nome field must not be greater than 255 characters.",
    "errors": {
        "nome": ["The nome field must not be greater than 255 characters."]
    }
}
```

---

## 🧪 Script de Teste Completo (PowerShell)

Salve este script como `test-api.ps1`:

```powershell
# Script de teste da API de Páginas

$baseUrl = "http://127.0.0.1:8000/api"

Write-Host "=== Testando API de Páginas ===" -ForegroundColor Cyan

# Teste 1: Listar páginas
Write-Host "`n[1] Listando todas as páginas..." -ForegroundColor Yellow
try {
    $response = Invoke-WebRequest -Uri "$baseUrl/pages" -Method GET
    Write-Host "Status: $($response.StatusCode) OK" -ForegroundColor Green
    $response.Content
} catch {
    Write-Host "Erro: $_" -ForegroundColor Red
}

# Teste 2: Criar página ativa
Write-Host "`n[2] Criando nova página (ativa)..." -ForegroundColor Yellow
$body = @{
    nome = "Teste PowerShell - $(Get-Date -Format 'HH:mm:ss')"
    status = 1
} | ConvertTo-Json

try {
    $response = Invoke-WebRequest -Uri "$baseUrl/pages" `
        -Method POST `
        -Headers @{"Content-Type"="application/json"; "Accept"="application/json"} `
        -Body $body
    Write-Host "Status: $($response.StatusCode) Created" -ForegroundColor Green
    $response.Content
} catch {
    Write-Host "Erro: $_" -ForegroundColor Red
}

# Teste 3: Criar página inativa
Write-Host "`n[3] Criando nova página (inativa)..." -ForegroundColor Yellow
$body = @{
    nome = "Teste Inativo - $(Get-Date -Format 'HH:mm:ss')"
    status = 0
} | ConvertTo-Json

try {
    $response = Invoke-WebRequest -Uri "$baseUrl/pages" `
        -Method POST `
        -Headers @{"Content-Type"="application/json"; "Accept"="application/json"} `
        -Body $body
    Write-Host "Status: $($response.StatusCode) Created" -ForegroundColor Green
    $response.Content
} catch {
    Write-Host "Erro: $_" -ForegroundColor Red
}

# Teste 4: Listar novamente
Write-Host "`n[4] Listando todas as páginas novamente..." -ForegroundColor Yellow
try {
    $response = Invoke-WebRequest -Uri "$baseUrl/pages" -Method GET
    Write-Host "Status: $($response.StatusCode) OK" -ForegroundColor Green
    $response.Content | ConvertFrom-Json | Format-Table -AutoSize
} catch {
    Write-Host "Erro: $_" -ForegroundColor Red
}

Write-Host "`n=== Testes Concluídos ===" -ForegroundColor Cyan
```

**Para executar:**

```powershell
.\test-api.ps1
```

---

## 🌐 Testando via Navegador

Você pode testar o GET diretamente no navegador:

```
http://127.0.0.1:8000/api/pages
```

---

## 📊 Status HTTP

| Código | Descrição                                   |
| ------ | ------------------------------------------- |
| 200    | OK - Requisição bem-sucedida (GET)          |
| 201    | Created - Recurso criado com sucesso (POST) |
| 422    | Unprocessable Entity - Erro de validação    |
| 500    | Internal Server Error - Erro no servidor    |

---

## 💡 Dicas

1. Use o **Postman** ou **Insomnia** para testes mais visuais
2. Salve suas requisições em coleções
3. Configure variáveis de ambiente no Postman para a URL base
4. Sempre verifique os headers `Content-Type` e `Accept`

---

**Última Atualização**: 29 de Outubro de 2025
