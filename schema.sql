
CREATE DATABASE IF NOT EXISTS the_reading_room
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE the_reading_room;

-- TABELA DE USUÁRIOS
CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(120) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL,
    tipo ENUM('cliente', 'admin') DEFAULT 'cliente',
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- TABELA DE CATEGORIAS
CREATE TABLE categorias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL UNIQUE
);

-- TABELA DE PRODUTOS
CREATE TABLE produtos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    categoria_id INT,
    titulo VARCHAR(180) NOT NULL,
    autor VARCHAR(150) NOT NULL,
    descricao TEXT,
    preco DECIMAL(10,2) NOT NULL,
    estoque INT NOT NULL DEFAULT 0,
    imagem VARCHAR(255),
    cor_capa VARCHAR(50),
    ativo BOOLEAN DEFAULT TRUE,
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (categoria_id) REFERENCES categorias(id)
);

-- TABELA DE PEDIDOS
CREATE TABLE pedidos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    total DECIMAL(10,2) NOT NULL,
    forma_pagamento ENUM('PIX', 'Boleto', 'Cartão') NOT NULL,
    status ENUM('Pendente', 'Pago', 'Cancelado') DEFAULT 'Pendente',
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id)
);

-- TABELA DE ITENS DOS PEDIDOS
CREATE TABLE itens_pedido (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pedido_id INT NOT NULL,
    produto_id INT NOT NULL,
    quantidade INT NOT NULL,
    preco_unitario DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (pedido_id) REFERENCES pedidos(id),
    FOREIGN KEY (produto_id) REFERENCES produtos(id)
);

-- CATEGORIAS INICIAIS
INSERT INTO categorias (nome) VALUES
('Ficção'),
('Romance'),
('Infantil'),
('Desenvolvimento'),
('Suspense');

-- LIVROS INICIAIS
INSERT INTO produtos
(categoria_id, titulo, autor, descricao, preco, estoque, cor_capa)
VALUES
(1, 'A Biblioteca da Meia-Noite', 'Matt Haig',
 'Uma história sobre escolhas, possibilidades e recomeços.',
 49.90, 10, 'capa-verde'),

(2, 'É Assim que Acaba', 'Colleen Hoover',
 'Um romance que aborda relacionamentos e decisões difíceis.',
 39.90, 8, 'capa-rosa'),

(3, 'O Pequeno Príncipe', 'Antoine de Saint-Exupéry',
 'Uma história sobre amizade, afeto e descobertas.',
 29.90, 15, 'capa-azul'),

(4, 'Hábitos Atômicos', 'James Clear',
 'Um livro sobre pequenas mudanças e desenvolvimento pessoal.',
 54.90, 12, 'capa-bege'),

(5, 'Verity', 'Colleen Hoover',
 'Um suspense psicológico cheio de mistérios.',
 44.90, 7, 'capa-vinho'),

(2, 'A Hipótese do Amor', 'Ali Hazelwood',
 'Uma comédia romântica ambientada no universo acadêmico.',
 42.90, 9, 'capa-lilas');
