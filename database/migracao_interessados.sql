-- Execute em bancos criados antes da funcionalidade de admissão persistida.
USE universidade_das_artes;
CREATE TABLE IF NOT EXISTS interessados (
 id INT UNSIGNED NOT NULL AUTO_INCREMENT,
 nome VARCHAR(120) NOT NULL,
 email VARCHAR(120) NOT NULL,
 curso_id INT UNSIGNED NOT NULL,
 criado_em TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
 PRIMARY KEY(id),
 UNIQUE KEY uq_interessados_email_curso(email,curso_id),
 KEY idx_interessados_curso(curso_id),
 CONSTRAINT fk_interessados_curso FOREIGN KEY(curso_id) REFERENCES cursos(id) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;
