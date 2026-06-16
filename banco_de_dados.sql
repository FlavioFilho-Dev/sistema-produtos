-- ============================================
-- Script SQL - Sistema de Gerenciamento de Produtos
-- ============================================

CREATE DATABASE IF NOT EXISTS sistema_produtos
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE sistema_produtos;

CREATE TABLE IF NOT EXISTS produtos (
    id          INT UNSIGNED    NOT NULL AUTO_INCREMENT,
    nome        VARCHAR(100)    NOT NULL,
    descricao   TEXT            NOT NULL,
    preco       DECIMAL(10, 2)  NOT NULL CHECK (preco >= 0),
    criado_em   DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
    atualizado_em DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dados de exemplo para demonstração
INSERT INTO produtos (nome, descricao, preco) VALUES
    ('Notebook Dell Inspiron', 'Notebook com processador Intel Core i5, 8GB RAM e SSD de 256GB.', 3299.90),
    ('Mouse sem fio Logitech', 'Mouse ergonômico sem fio com autonomia de 18 meses.', 129.90),
    ('Teclado mecânico HyperX', 'Teclado mecânico com switches Blue, retroiluminado RGB.', 459.00);
