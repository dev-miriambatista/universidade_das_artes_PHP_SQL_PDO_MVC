-- Migração para bancos já existentes.
-- Execute no banco universidade_das_artes.
-- Compatível com versões de MySQL/MariaDB que não aceitam
-- ALTER TABLE ... ADD COLUMN IF NOT EXISTS.

USE universidade_das_artes;

SET @existe_titulo := (
    SELECT COUNT(*)
      FROM INFORMATION_SCHEMA.COLUMNS
     WHERE TABLE_SCHEMA = DATABASE()
       AND TABLE_NAME = 'professores'
       AND COLUMN_NAME = 'titulo'
);
SET @sql_titulo := IF(
    @existe_titulo = 0,
    'ALTER TABLE professores ADD COLUMN titulo VARCHAR(180) NOT NULL DEFAULT '''' AFTER tecnica_primordial',
    'SELECT 1'
);
PREPARE stmt_titulo FROM @sql_titulo;
EXECUTE stmt_titulo;
DEALLOCATE PREPARE stmt_titulo;

SET @existe_realizacoes := (
    SELECT COUNT(*)
      FROM INFORMATION_SCHEMA.COLUMNS
     WHERE TABLE_SCHEMA = DATABASE()
       AND TABLE_NAME = 'professores'
       AND COLUMN_NAME = 'realizacoes'
);
SET @sql_realizacoes := IF(
    @existe_realizacoes = 0,
    'ALTER TABLE professores ADD COLUMN realizacoes TEXT NOT NULL AFTER titulo',
    'SELECT 1'
);
PREPARE stmt_realizacoes FROM @sql_realizacoes;
EXECUTE stmt_realizacoes;
DEALLOCATE PREPARE stmt_realizacoes;

SET @existe_nome := (
    SELECT COUNT(*)
      FROM INFORMATION_SCHEMA.COLUMNS
     WHERE TABLE_SCHEMA = DATABASE()
       AND TABLE_NAME = 'alunos'
       AND COLUMN_NAME = 'nome'
);
SET @sql_nome := IF(
    @existe_nome = 0,
    'ALTER TABLE alunos ADD COLUMN nome VARCHAR(120) NOT NULL DEFAULT ''Aluno não identificado'' AFTER id',
    'SELECT 1'
);
PREPARE stmt_nome FROM @sql_nome;
EXECUTE stmt_nome;
DEALLOCATE PREPARE stmt_nome;

UPDATE alunos
   SET nome = CONCAT(
       ELT(MOD(id - 1, 30) + 1,
           'Ana', 'Beatriz', 'Camila', 'Carolina', 'Daniel', 'Eduardo',
           'Felipe', 'Gabriela', 'Helena', 'Igor', 'Isabela', 'João',
           'Júlia', 'Larissa', 'Lucas', 'Marcelo', 'Mariana', 'Mateus',
           'Nathalia', 'Pedro', 'Rafael', 'Renata', 'Rodrigo', 'Sofia',
           'Thiago', 'Valentina', 'Vinícius', 'Aline', 'Bruno', 'Clara'),
       ' ',
       ELT(FLOOR((id - 1) / 30) + 1,
           'Almeida', 'Alves', 'Araújo', 'Barbosa', 'Barros', 'Batista',
           'Campos', 'Cardoso', 'Carvalho', 'Castro', 'Costa', 'Dias',
           'Duarte', 'Fernandes', 'Ferreira', 'Freitas', 'Garcia', 'Gomes',
           'Gonçalves', 'Lima', 'Lopes', 'Martins', 'Medeiros', 'Melo',
           'Mendes', 'Monteiro', 'Moraes', 'Moreira', 'Nascimento',
           'Oliveira', 'Pacheco', 'Pereira', 'Ramos', 'Ribeiro'))
 WHERE nome = 'Aluno não identificado' OR nome = '' OR nome LIKE 'Aluno %';

UPDATE professores SET titulo = CASE nome
    WHEN 'Leonardo da Vinci' THEN 'Pintor, inventor e mestre do Alto Renascimento'
    WHEN 'Frida Kahlo' THEN 'Pintora mexicana reconhecida por autorretratos autobiográficos'
    WHEN 'Wolfgang Amadeus Mozart' THEN 'Compositor austríaco e um dos maiores nomes do Classicismo'
    WHEN 'Heitor Villa-Lobos' THEN 'Compositor brasileiro de música de concerto'
    WHEN 'William Shakespeare' THEN 'Dramaturgo e poeta inglês'
    WHEN 'Constantin Stanislavski' THEN 'Ator e diretor russo'
    WHEN 'Johannes Gutenberg' THEN 'Inventor associado à prensa de tipos móveis'
    WHEN 'Paul Rand' THEN 'Designer norte-americano'
    WHEN 'Charlie Chaplin' THEN 'Ator, diretor e roteirista'
    WHEN 'Alfred Hitchcock' THEN 'Diretor britânico, referência do suspense'
    WHEN 'Isadora Duncan' THEN 'Pioneira da dança moderna'
    WHEN 'Vaslav Nijinsky' THEN 'Bailarino e coreógrafo'
    ELSE titulo END;

UPDATE professores SET realizacoes = CASE nome
    WHEN 'Leonardo da Vinci' THEN 'Pintou Mona Lisa e A Última Ceia; estudou anatomia, engenharia e perspectiva.'
    WHEN 'Frida Kahlo' THEN 'Produziu autorretratos de forte dimensão simbólica e tornou-se referência da arte mexicana.'
    WHEN 'Wolfgang Amadeus Mozart' THEN 'Compôs óperas, sinfonias e concertos, incluindo A Flauta Mágica e Don Giovanni.'
    WHEN 'Heitor Villa-Lobos' THEN 'Compôs as Bachianas Brasileiras e incorporou ritmos brasileiros à música de concerto.'
    WHEN 'William Shakespeare' THEN 'Escreveu Hamlet, Macbeth e Othello, influenciando o teatro ocidental.'
    WHEN 'Constantin Stanislavski' THEN 'Sistematizou práticas de atuação que influenciaram escolas de teatro em todo o mundo.'
    WHEN 'Johannes Gutenberg' THEN 'Sua prensa ampliou a circulação de livros e transformou a comunicação escrita.'
    WHEN 'Paul Rand' THEN 'Desenvolveu logotipos para IBM, ABC e UPS e consolidou o design corporativo moderno.'
    WHEN 'Charlie Chaplin' THEN 'Criou Carlitos e dirigiu O Vagabundo, Luzes da Cidade e Tempos Modernos.'
    WHEN 'Alfred Hitchcock' THEN 'Dirigiu Um Corpo que Cai, Janela Indiscreta, Psicose e Os Pássaros.'
    WHEN 'Isadora Duncan' THEN 'Rompeu com convenções do balé clássico e abriu caminho para a dança moderna.'
    WHEN 'Vaslav Nijinsky' THEN 'Coreografou A Sagração da Primavera e revolucionou o balé do século XX.'
    ELSE realizacoes END;
