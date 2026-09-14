CREATE DATABASE IF NOT EXISTS bd_backend CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE bd_backend;

CREATE TABLE IF NOT EXISTS categoria (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    informacoes TEXT NOT NULL
);
CREATE TABLE IF NOT EXISTS cliente (
    var_id INT AUTO_INCREMENT PRIMARY KEY,
    var_nome VARCHAR(100) NOT NULL,
    var_email VARCHAR(255) NOT NULL
);
CREATE TABLE IF NOT EXISTS fornecedor (
    var_id INT AUTO_INCREMENT PRIMARY KEY,
    var_nome VARCHAR(100) NOT NULL,
    var_cidade VARCHAR(50) NOT NULL
);

INSERT INTO categoria (nome, informacoes) VALUES ('ELETRÔNICOS', 'SMARTPHONES, NOTEBOOKS E GADGETS');
INSERT INTO cliente (var_nome, var_email) VALUES ('Lucas Almeida', 'lucas.almeida@email.com');
INSERT INTO fornecedor (var_nome, var_cidade) VALUES ('Distribuidora Tech', 'São Paulo');
