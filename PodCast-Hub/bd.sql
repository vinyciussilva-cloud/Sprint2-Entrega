-- PodCast Hub - Sistema de Gerenciamento de Podcasts e Episódios
-- Execute este arquivo no phpMyAdmin ou no cliente MySQL.

CREATE DATABASE IF NOT EXISTS podcast_hub
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE podcast_hub;

-- Tabela de usuários (autenticação)
CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario VARCHAR(50) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabela de podcasts/programas
CREATE TABLE IF NOT EXISTS podcasts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    podcaster VARCHAR(100) NOT NULL,
    descricao TEXT DEFAULT NULL,
    categoria VARCHAR(50) DEFAULT NULL,
    plataforma VARCHAR(50) DEFAULT NULL,
    imagem VARCHAR(255) DEFAULT NULL,
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabela de episódios
CREATE TABLE IF NOT EXISTS episodios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    podcast_id INT NOT NULL,
    titulo VARCHAR(100) NOT NULL,
    numero INT DEFAULT NULL,
    temporada INT DEFAULT NULL,
    descricao TEXT DEFAULT NULL,
    data_publicacao DATE DEFAULT NULL,
    duracao VARCHAR(20) DEFAULT NULL,
    link_externo VARCHAR(255) DEFAULT NULL,
    imagem_capa VARCHAR(255) DEFAULT NULL,
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_episodios_podcasts
      FOREIGN KEY (podcast_id) REFERENCES podcasts(id)
      ON UPDATE CASCADE
      ON DELETE RESTRICT,
    INDEX idx_episodios_podcast (podcast_id),
    INDEX idx_episodios_titulo (titulo),
    INDEX idx_episodios_categoria (podcast_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Usuário de demonstração: admin / 123
-- Hash gerado com password_hash('123', PASSWORD_BCRYPT).
INSERT INTO usuarios (usuario, senha)
VALUES ('admin', '$2y$12$zw1c2aDgt4HHnAzXc3g3dOV6Mn96Dm2UaSIketIhYe1xmtuaJG6qa')
ON DUPLICATE KEY UPDATE usuario = VALUES(usuario);