-- Universidade das Artes — esquema do banco
-- Execute primeiro: mysql -u root -p < database/schema.sql
-- Depois: mysql -u root -p < database/dados.sql

CREATE DATABASE IF NOT EXISTS universidade_das_artes
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE universidade_das_artes;

DROP TABLE IF EXISTS interessados;
DROP TABLE IF EXISTS egressos;
DROP TABLE IF EXISTS avaliacoes;
DROP TABLE IF EXISTS alunos;
DROP TABLE IF EXISTS processo_seletivo;
DROP TABLE IF EXISTS professores;
DROP TABLE IF EXISTS cursos;

-- CRUD 1 -------------------------------------------------------------
CREATE TABLE cursos (
    id                 INT UNSIGNED  NOT NULL AUTO_INCREMENT,
    nome               VARCHAR(80)   NOT NULL,
    grade              VARCHAR(255)  NOT NULL,
    carga_horaria      SMALLINT UNSIGNED NOT NULL,
    duracao_semestres  TINYINT UNSIGNED  NOT NULL,
    mensalidade        DECIMAL(8,2)  NOT NULL,
    imagem             VARCHAR(255) NOT NULL DEFAULT '/assets/img/logo.webp',
    criado_em          TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_cursos_nome (nome),
    CONSTRAINT ck_cursos_carga   CHECK (carga_horaria > 0),
    CONSTRAINT ck_cursos_duracao CHECK (duracao_semestres BETWEEN 1 AND 12),
    CONSTRAINT ck_cursos_mensal  CHECK (mensalidade > 0)
) ENGINE=InnoDB;

-- CRUD 2 -------------------------------------------------------------
-- Cada professor é um "Mestre Revivido": artista real, só com dados factuais.
-- essencia_extraida é o único campo fictício (0 a 100).
CREATE TABLE professores (
    id                  INT UNSIGNED NOT NULL AUTO_INCREMENT,
    nome                VARCHAR(100) NOT NULL,
    email               VARCHAR(120) NOT NULL,
    status              ENUM('ativo','inativo') NOT NULL DEFAULT 'ativo',
    ano_nascimento      SMALLINT     NOT NULL,
    ano_falecimento     SMALLINT     NOT NULL,
    tecnica_primordial  VARCHAR(100) NOT NULL,
    titulo              VARCHAR(180) NOT NULL DEFAULT '',
    realizacoes         TEXT         NOT NULL,
    essencia_extraida   TINYINT UNSIGNED NOT NULL DEFAULT 0,
    curso_id            INT UNSIGNED NOT NULL,
    imagem              VARCHAR(255) NOT NULL DEFAULT '/assets/img/logo.webp',
    criado_em           TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_professores_email (email),
    KEY idx_professores_curso (curso_id),
    CONSTRAINT fk_professores_curso FOREIGN KEY (curso_id)
        REFERENCES cursos (id) ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT ck_professores_essencia CHECK (essencia_extraida BETWEEN 0 AND 100),
    CONSTRAINT ck_professores_vida     CHECK (ano_falecimento > ano_nascimento)
) ENGINE=InnoDB;

-- Tabelas de apoio do dashboard (somente leitura) --------------------
CREATE TABLE processo_seletivo (
    id           INT UNSIGNED NOT NULL AUTO_INCREMENT,
    curso_id     INT UNSIGNED NOT NULL,
    ano          SMALLINT     NOT NULL,
    vagas        SMALLINT UNSIGNED NOT NULL,
    inscritos    SMALLINT UNSIGNED NOT NULL,
    aprovados    SMALLINT UNSIGNED NOT NULL,
    matriculados SMALLINT UNSIGNED NOT NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uq_processo_curso_ano (curso_id, ano),
    CONSTRAINT fk_processo_curso FOREIGN KEY (curso_id) REFERENCES cursos (id),
    CONSTRAINT ck_processo_funil CHECK (matriculados <= aprovados AND aprovados <= inscritos AND matriculados <= vagas)
) ENGINE=InnoDB;

CREATE TABLE alunos (
    id            INT UNSIGNED NOT NULL AUTO_INCREMENT,
    nome          VARCHAR(120) NOT NULL DEFAULT 'Aluno não identificado',
    curso_id      INT UNSIGNED NOT NULL,
    ano_ingresso  SMALLINT     NOT NULL,
    situacao      ENUM('cursando','formado','evadido','trancado') NOT NULL,
    bolsa         TINYINT(1)   NOT NULL DEFAULT 0,
    PRIMARY KEY (id),
    KEY idx_alunos_curso (curso_id),
    CONSTRAINT fk_alunos_curso FOREIGN KEY (curso_id) REFERENCES cursos (id)
) ENGINE=InnoDB;

CREATE TABLE avaliacoes (
    id               INT UNSIGNED NOT NULL AUTO_INCREMENT,
    curso_id         INT UNSIGNED NOT NULL,
    nota_professores TINYINT UNSIGNED NOT NULL,
    nota_estrutura   TINYINT UNSIGNED NOT NULL,
    nota_atelies     TINYINT UNSIGNED NOT NULL,
    recomendaria     TINYINT(1)   NOT NULL,
    PRIMARY KEY (id),
    KEY idx_avaliacoes_curso (curso_id),
    CONSTRAINT fk_avaliacoes_curso FOREIGN KEY (curso_id) REFERENCES cursos (id),
    CONSTRAINT ck_avaliacoes_notas CHECK (
        nota_professores BETWEEN 0 AND 10 AND nota_estrutura BETWEEN 0 AND 10 AND nota_atelies BETWEEN 0 AND 10)
) ENGINE=InnoDB;

CREATE TABLE egressos (
    id                          INT UNSIGNED NOT NULL AUTO_INCREMENT,
    curso_id                    INT UNSIGNED NOT NULL,
    empregado_em_6_meses        TINYINT(1)   NOT NULL,
    atua_na_area                TINYINT(1)   NOT NULL,
    meses_ate_primeiro_trabalho TINYINT UNSIGNED NOT NULL,
    salario_inicial             DECIMAL(8,2) NOT NULL,
    PRIMARY KEY (id),
    KEY idx_egressos_curso (curso_id),
    CONSTRAINT fk_egressos_curso FOREIGN KEY (curso_id) REFERENCES cursos (id)
) ENGINE=InnoDB;


CREATE TABLE interessados (
 id INT UNSIGNED NOT NULL AUTO_INCREMENT, nome VARCHAR(120) NOT NULL, email VARCHAR(120) NOT NULL, curso_id INT UNSIGNED NOT NULL, criado_em TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP, PRIMARY KEY(id), UNIQUE KEY uq_interessados_email_curso(email,curso_id), KEY idx_interessados_curso(curso_id), CONSTRAINT fk_interessados_curso FOREIGN KEY(curso_id) REFERENCES cursos(id) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;
