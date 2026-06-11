-- =============================================================
--  WOWOW — Base de Dados MySQL (XAMPP)
--  Execute no phpMyAdmin ou: mysql -u root wowow < schema.sql
-- =============================================================

CREATE DATABASE IF NOT EXISTS wowow CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE wowow;

-- ── ROLES ────────────────────────────────────────────────
CREATE TABLE roles (
    id          TINYINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nome        VARCHAR(30) NOT NULL UNIQUE,   -- superadmin | admin | estafeta | cliente
    descricao   VARCHAR(100)
);

INSERT INTO roles (nome, descricao) VALUES
    ('superadmin', 'Acesso total ao sistema'),
    ('admin',      'Gestão de operações'),
    ('estafeta',   'Entregador registado'),
    ('cliente',    'Utilizador da loja');

-- ── UTILIZADORES ─────────────────────────────────────────
CREATE TABLE utilizadores (
    id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nome          VARCHAR(80)  NOT NULL,
    apelido       VARCHAR(80)  NOT NULL,
    email         VARCHAR(120) NOT NULL UNIQUE,
    telefone      VARCHAR(20),
    senha_hash    VARCHAR(255) NOT NULL,
    role_id       TINYINT UNSIGNED NOT NULL DEFAULT 4, -- cliente
    zona          VARCHAR(60),
    morada        TEXT,
    foto          VARCHAR(255),
    estado        ENUM('activo','bloqueado','pendente') NOT NULL DEFAULT 'activo',
    email_verificado_em TIMESTAMP NULL,
    lembrar_token VARCHAR(100),
    criado_em     TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    actualizado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (role_id) REFERENCES roles(id)
);

-- ── CATEGORIAS ────────────────────────────────────────────
CREATE TABLE categorias (
    id     SMALLINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nome   VARCHAR(50) NOT NULL,
    slug   VARCHAR(50) NOT NULL UNIQUE,
    emoji  VARCHAR(10),
    ordem  TINYINT DEFAULT 0
);

INSERT INTO categorias (nome, slug, emoji, ordem) VALUES
    ('Alimentos',  'alimentos',  '🍎', 1),
    ('Tecnologia', 'tecnologia', '💻', 2),
    ('Vestuário',  'vestuario',  '👕', 3),
    ('Casa & Deco','casa',       '🏠', 4),
    ('Beleza',     'beleza',     '💄', 5);

-- ── PRODUTOS ─────────────────────────────────────────────
CREATE TABLE produtos (
    id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nome          VARCHAR(150) NOT NULL,
    descricao     TEXT,
    categoria_id  SMALLINT UNSIGNED NOT NULL,
    emoji         VARCHAR(10),
    preco         DECIMAL(12,2) NOT NULL,
    preco_antigo  DECIMAL(12,2),
    stock         INT UNSIGNED DEFAULT 0,
    badge         ENUM('','Novo','Popular','Sale') DEFAULT '',
    avaliacao_med DECIMAL(3,2) DEFAULT 0.00,
    total_reviews INT UNSIGNED DEFAULT 0,
    total_vendas  INT UNSIGNED DEFAULT 0,
    activo        TINYINT(1) DEFAULT 1,
    criado_por    INT UNSIGNED,
    criado_em     TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    actualizado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (categoria_id) REFERENCES categorias(id),
    FOREIGN KEY (criado_por)   REFERENCES utilizadores(id) ON DELETE SET NULL
);

-- ── COMPRAS (ORDENS DA LOJA) ──────────────────────────────
CREATE TABLE compras (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    codigo          VARCHAR(20) NOT NULL UNIQUE,        -- WW-XXXXXX
    utilizador_id   INT UNSIGNED NOT NULL,
    subtotal        DECIMAL(12,2) NOT NULL,
    taxa_entrega    DECIMAL(12,2) NOT NULL DEFAULT 1500.00,
    total           DECIMAL(12,2) NOT NULL,
    metodo_pagamento ENUM('multicaixa','transferencia','dinheiro','express') NOT NULL,
    referencia_pag  VARCHAR(80),
    zona_entrega    VARCHAR(60) NOT NULL,
    morada_entrega  TEXT NOT NULL,
    data_entrega    DATE,
    hora_entrega    VARCHAR(20),
    observacoes     TEXT,
    estado          ENUM('pendente','a_processar','a_entregar','entregue','cancelado') NOT NULL DEFAULT 'pendente',
    cancelado_motivo TEXT,
    criado_em       TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    actualizado_em  TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (utilizador_id) REFERENCES utilizadores(id)
);

-- ── ITENS DA COMPRA ───────────────────────────────────────
CREATE TABLE compra_itens (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    compra_id   INT UNSIGNED NOT NULL,
    produto_id  INT UNSIGNED NOT NULL,
    quantidade  SMALLINT UNSIGNED NOT NULL DEFAULT 1,
    preco_unit  DECIMAL(12,2) NOT NULL,
    subtotal    DECIMAL(12,2) NOT NULL,
    FOREIGN KEY (compra_id)  REFERENCES compras(id)  ON DELETE CASCADE,
    FOREIGN KEY (produto_id) REFERENCES produtos(id) ON DELETE RESTRICT
);

-- ── ESTAFETAS ─────────────────────────────────────────────
CREATE TABLE estafetas (
    id           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    utilizador_id INT UNSIGNED NOT NULL UNIQUE,
    tipo_veiculo ENUM('mota','carro','bicicleta') NOT NULL DEFAULT 'mota',
    matricula    VARCHAR(20),
    bi_numero    VARCHAR(30),
    zona_principal VARCHAR(60),
    disponivel   TINYINT(1) DEFAULT 1,
    estado       ENUM('online','offline','em_entrega') DEFAULT 'offline',
    avaliacao    DECIMAL(3,2) DEFAULT 5.00,
    total_entregas INT UNSIGNED DEFAULT 0,
    ganhos_mes   DECIMAL(12,2) DEFAULT 0.00,
    criado_em    TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (utilizador_id) REFERENCES utilizadores(id)
);

-- ── PEDIDOS DE ENTREGA ────────────────────────────────────
CREATE TABLE pedidos (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    codigo          VARCHAR(20) NOT NULL UNIQUE,   -- PD-XXXXX
    compra_id       INT UNSIGNED,                  -- NULL se pedido avulso
    cliente_id      INT UNSIGNED NOT NULL,
    estafeta_id     INT UNSIGNED,
    tipo            ENUM('standard','expresso','noturno') DEFAULT 'standard',
    origem_morada   TEXT NOT NULL,
    destino_morada  TEXT NOT NULL,
    destino_zona    VARCHAR(60),
    peso_kg         DECIMAL(5,2),
    instrucoes      TEXT,
    taxa            DECIMAL(10,2) NOT NULL DEFAULT 1500.00,
    latitude_dest   DECIMAL(10,7),
    longitude_dest  DECIMAL(10,7),
    estado          ENUM('pendente','aceite','recolhido','em_transito','entregue','falhado') NOT NULL DEFAULT 'pendente',
    data_pedido     TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    data_entregue   TIMESTAMP NULL,
    actualizado_em  TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (compra_id)   REFERENCES compras(id)   ON DELETE SET NULL,
    FOREIGN KEY (cliente_id)  REFERENCES utilizadores(id),
    FOREIGN KEY (estafeta_id) REFERENCES estafetas(id) ON DELETE SET NULL
);

-- ── AVALIAÇÕES ────────────────────────────────────────────
CREATE TABLE avaliacoes_produto (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    produto_id  INT UNSIGNED NOT NULL,
    utilizador_id INT UNSIGNED NOT NULL,
    nota        TINYINT NOT NULL CHECK (nota BETWEEN 1 AND 5),
    comentario  TEXT,
    criado_em   TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uq_user_produto (utilizador_id, produto_id),
    FOREIGN KEY (produto_id)     REFERENCES produtos(id) ON DELETE CASCADE,
    FOREIGN KEY (utilizador_id)  REFERENCES utilizadores(id)
);

-- ── WISHLIST ──────────────────────────────────────────────
CREATE TABLE wishlist (
    utilizador_id INT UNSIGNED NOT NULL,
    produto_id    INT UNSIGNED NOT NULL,
    criado_em     TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (utilizador_id, produto_id),
    FOREIGN KEY (utilizador_id) REFERENCES utilizadores(id) ON DELETE CASCADE,
    FOREIGN KEY (produto_id)    REFERENCES produtos(id)     ON DELETE CASCADE
);

-- ── LOG DE AUDITORIA ──────────────────────────────────────
CREATE TABLE audit_log (
    id          BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id     INT UNSIGNED,
    accao       VARCHAR(100) NOT NULL,   -- ex: 'compra.cancelar', 'admin.criar'
    tabela      VARCHAR(50),
    registo_id  INT UNSIGNED,
    valor_antes JSON,
    valor_depois JSON,
    ip          VARCHAR(45),
    criado_em   TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES utilizadores(id) ON DELETE SET NULL
);

-- ── PERMISSÕES DO SISTEMA ─────────────────────────────────
CREATE TABLE permissoes (
    id     SMALLINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    chave  VARCHAR(60) NOT NULL UNIQUE,   -- ex: 'compras.gerir'
    label  VARCHAR(80) NOT NULL,
    grupo  VARCHAR(40)
);

CREATE TABLE role_permissoes (
    role_id      TINYINT UNSIGNED NOT NULL,
    permissao_id SMALLINT UNSIGNED NOT NULL,
    PRIMARY KEY (role_id, permissao_id),
    FOREIGN KEY (role_id)      REFERENCES roles(id)      ON DELETE CASCADE,
    FOREIGN KEY (permissao_id) REFERENCES permissoes(id) ON DELETE CASCADE
);

-- ── DADOS DE EXEMPLO ──────────────────────────────────────
-- Super Admin
INSERT INTO utilizadores (nome, apelido, email, telefone, senha_hash, role_id, zona, estado)
VALUES ('Carlos', 'Mendes', 'carlos@wowow.ao', '+244923000001',
        '$2y$10$exampleHashHere', 1, 'Luanda Centro', 'activo');

-- Admin
INSERT INTO utilizadores (nome, apelido, email, telefone, senha_hash, role_id, zona, estado)
VALUES ('Rosa', 'Teixeira', 'rosa@wowow.ao', '+244923000002',
        '$2y$10$exampleHashHere', 2, 'Luanda Centro', 'activo');

-- Produtos exemplo
INSERT INTO produtos (nome, descricao, categoria_id, emoji, preco, preco_antigo, stock, badge, avaliacao_med, total_reviews)
VALUES
  ('Cesta de Frutas Premium','Frutas frescas seleccionadas',1,'🍎',4500.00,5500.00,18,'Popular',4.8,32),
  ('Café Angolano Premium','Grãos do Huambo, torrado artesanalmente',1,'☕',3200.00,3800.00,45,'Sale',4.9,56),
  ('Smartphone Xiaomi 13T','6.67'' AMOLED, 256GB',2,'📱',85000.00,95000.00,7,'Sale',4.6,87),
  ('Auriculares JBL Tune 770','70h bateria, noise cancel',2,'🎧',22000.00,NULL,12,'Popular',4.7,43),
  ('Vestido Capulana','Design angolano, tecido capulana',3,'👗',7500.00,NULL,24,'Popular',4.9,38),
  ('Kit Skincare Coreano','Sérum + tónico + hidratante COSRX',5,'✨',12500.00,NULL,15,'Novo',4.7,35),
  ('Chapinha Ghd Gold','Temperatura 185°C',5,'💇',35000.00,42000.00,3,'Popular',4.9,61);

-- Índices para performance
CREATE INDEX idx_compras_utilizador ON compras(utilizador_id);
CREATE INDEX idx_compras_estado     ON compras(estado);
CREATE INDEX idx_compras_criado     ON compras(criado_em);
CREATE INDEX idx_pedidos_estafeta   ON pedidos(estafeta_id);
CREATE INDEX idx_pedidos_estado     ON pedidos(estado);
CREATE INDEX idx_produtos_categoria ON produtos(categoria_id);
CREATE INDEX idx_audit_user         ON audit_log(user_id);
