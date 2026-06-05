-- ============================================================
--  Pétalas de Beleza — Schema do Banco de Dados
--  Execute este arquivo antes de rodar a aplicação
-- ============================================================

CREATE DATABASE IF NOT EXISTS petalas_de_beleza
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE petalas_de_beleza;

-- Usuários do sistema (clientes e administradores)
CREATE TABLE IF NOT EXISTS usuarios (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    nome       VARCHAR(100)  NOT NULL,
    email      VARCHAR(150)  NOT NULL UNIQUE,
    senha      VARCHAR(255)  NOT NULL,
    ADM        TINYINT(1)    NOT NULL DEFAULT 0,
    criado_em  TIMESTAMP     DEFAULT CURRENT_TIMESTAMP
);

-- Categorias de serviços (ex: Cabelo, Manicure, Estética)
CREATE TABLE IF NOT EXISTS categorias (
    id   INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL
);

-- Profissionais do salão
CREATE TABLE IF NOT EXISTS profissionais (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    nome         VARCHAR(100) NOT NULL,
    especialidade VARCHAR(100),
    imagem       VARCHAR(255)
);

-- Relação entre profissionais e categorias (N:N)
CREATE TABLE IF NOT EXISTS profissionais_categorias (
    id_profissional INT NOT NULL,
    id_categoria    INT NOT NULL,
    PRIMARY KEY (id_profissional, id_categoria),
    FOREIGN KEY (id_profissional) REFERENCES profissionais(id) ON DELETE CASCADE,
    FOREIGN KEY (id_categoria)    REFERENCES categorias(id)    ON DELETE CASCADE
);

-- Serviços oferecidos pelo salão
CREATE TABLE IF NOT EXISTS servicos (
    id        INT AUTO_INCREMENT PRIMARY KEY,
    nome      VARCHAR(100)   NOT NULL,
    descricao TEXT,
    preco     DECIMAL(10, 2) NOT NULL,
    imagem    VARCHAR(255)
);

-- Agendamentos realizados pelos clientes
CREATE TABLE IF NOT EXISTS agendamentos (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    email        VARCHAR(150) NOT NULL,
    telefone     VARCHAR(20)  NOT NULL,
    servico      VARCHAR(100) NOT NULL,
    profissional VARCHAR(100) NOT NULL,
    data         DATE         NOT NULL,
    hora         TIME         NOT NULL,
    criado_em    TIMESTAMP    DEFAULT CURRENT_TIMESTAMP
);

-- ── Dados iniciais ────────────────────────────────────────────────────────────

-- Usuário administrador padrão
-- Senha: admin123 (troque após o primeiro login)
INSERT INTO usuarios (nome, email, senha, ADM)
VALUES ('Administrador', 'admin@petalasdebeleza.com',
        '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 1);

-- Categorias
INSERT INTO categorias (nome) VALUES ('Cabelo'), ('Manicure'), ('Pedicure'), ('Estética');

-- Serviços
INSERT INTO servicos (nome, descricao, preco, imagem) VALUES
('Corte de Cabelo',  'Corte profissional com acabamento.',               80.00,  'uploads/descontoCorte.jpg'),
('Hidratação',       'Hidratação profunda para cabelos danificados.',     120.00, 'uploads/hidratacao.jpg'),
('Manicure',         'Cuidado completo para suas unhas das mãos.',        50.00,  'uploads/manicure.jpg'),
('Pedicure',         'Cuidado completo para suas unhas dos pés.',         60.00,  'uploads/pedicure.jpg'),
('Depilação',        'Depilação com cera fria ou quente.',               90.00,  'uploads/depilacao.jpg');
