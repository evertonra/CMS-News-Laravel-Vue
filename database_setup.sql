-- ============================================
-- Script de Configuração do Banco de Dados
-- Projeto: News Full - Laravel + Vue.js
-- ============================================

-- Criar banco de dados
CREATE DATABASE IF NOT EXISTS news_full
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

-- Selecionar o banco de dados
USE news_full;

-- A tabela 'pages' será criada automaticamente através da migration do Laravel
-- Execute: php artisan migrate

-- Para criar manualmente (caso não use migrations), use:
/*
CREATE TABLE pages (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(255) NOT NULL,
    status TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP NULL DEFAULT NULL,
    updated_at TIMESTAMP NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
*/

-- Exemplos de INSERT (opcional)
/*
INSERT INTO pages (nome, status, created_at, updated_at) VALUES
('Página Inicial', 1, NOW(), NOW()),
('Sobre Nós', 1, NOW(), NOW()),
('Contato', 0, NOW(), NOW());
*/

-- ============================================
-- INSTRUÇÕES:
-- ============================================
-- 1. Abra o HeidiSQL
-- 2. Conecte-se ao seu servidor MySQL
-- 3. Vá em Arquivo > Executar arquivo SQL
-- 4. Selecione este arquivo (database_setup.sql)
-- 5. Execute
-- 6. Configure o .env do Laravel com as credenciais
-- 7. Execute: php artisan migrate
-- ============================================

