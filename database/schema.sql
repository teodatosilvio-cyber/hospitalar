-- Base de dados da Hospitalar (MySQL 8 / MariaDB 10.4+)
CREATE DATABASE IF NOT EXISTS hospitalar CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE hospitalar;

CREATE TABLE IF NOT EXISTS especialidades (
  id    INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  slug  VARCHAR(40)  NOT NULL UNIQUE,
  nome  VARCHAR(60)  NOT NULL
);

INSERT IGNORE INTO especialidades (slug, nome) VALUES
 ('clinica-geral','Clínica Geral'),('pediatria','Pediatria'),('ginecologia','Ginecologia'),
 ('cardiologia','Cardiologia'),('dentista','Dentista'),('oftalmologia','Oftalmologia');

CREATE TABLE IF NOT EXISTS clinicas (
  id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nome       VARCHAR(120) NOT NULL,
  municipio  VARCHAR(40)  NOT NULL,
  zona       VARCHAR(60)  NULL,
  latitude   DECIMAL(9,6) NOT NULL,
  longitude  DECIMAL(9,6) NOT NULL,
  telefone   VARCHAR(30)  NULL,
  horario    VARCHAR(40)  NULL,
  ativa      TINYINT(1)   NOT NULL DEFAULT 1,
  INDEX (municipio)
);

CREATE TABLE IF NOT EXISTS marcacoes (
  id                INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  clinica_id        INT UNSIGNED NULL,
  especialidade_id  INT UNSIGNED NOT NULL,
  nome              VARCHAR(120) NOT NULL,
  data_nascimento   DATE         NOT NULL,
  sexo              ENUM('Feminino','Masculino') NOT NULL,
  telefone          VARCHAR(30)  NOT NULL,
  email             VARCHAR(120) NULL,
  municipio_morada  VARCHAR(40)  NOT NULL,
  responsavel       VARCHAR(120) NULL,
  pergunta1         ENUM('Sim','Não') NOT NULL,
  pergunta2         ENUM('Sim','Não') NOT NULL,
  primeira_vez      ENUM('Sim','Não') NOT NULL,
  duracao_sintomas  VARCHAR(60)  NOT NULL,
  alergias          VARCHAR(200) NULL,
  medicamentos      VARCHAR(200) NULL,
  motivo            TEXT         NOT NULL,
  data_preferida    DATE         NOT NULL,
  periodo           ENUM('Manhã','Tarde') NOT NULL,
  consentimento     TINYINT(1)   NOT NULL,
  estado            ENUM('pendente','confirmada','cancelada') NOT NULL DEFAULT 'pendente',
  criado_em         TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (clinica_id)       REFERENCES clinicas(id),
  FOREIGN KEY (especialidade_id) REFERENCES especialidades(id),
  INDEX (estado), INDEX (data_preferida)
);

CREATE TABLE IF NOT EXISTS avaliacoes (
  id               INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nota_geral       TINYINT UNSIGNED NOT NULL,
  nota_uso         TINYINT UNSIGNED NULL,
  nota_rapidez     TINYINT UNSIGNED NULL,
  nota_aparencia   TINYINT UNSIGNED NULL,
  motivos_online   VARCHAR(400) NULL,
  motivo_outro     VARCHAR(200) NULL,
  conseguiu_marcar VARCHAR(40)  NULL,
  recomendaria     TINYINT UNSIGNED NULL,
  melhorias        VARCHAR(400) NULL,
  comentario       TEXT         NULL,
  nome             VARCHAR(80)  NULL,
  criado_em        TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP
);
