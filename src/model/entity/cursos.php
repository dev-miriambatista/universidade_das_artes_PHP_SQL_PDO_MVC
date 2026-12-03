<?php

require_once __DIR__ . '/../../config/conexao.php';

function listarCursos(): array
{
    $sql = "
        SELECT
            c.id,
            c.nome,
            c.grade,
            c.carga_horaria,
            c.duracao_semestres,
            c.mensalidade,
            c.imagem,
            COALESCE(
                GROUP_CONCAT(p.nome ORDER BY p.nome SEPARATOR ', '),
                ''
            ) AS professores
        FROM cursos c
        LEFT JOIN professores p
            ON p.curso_id = c.id
            AND p.status = 'ativo'
        GROUP BY
            c.id,
            c.nome,
            c.grade,
            c.carga_horaria,
            c.duracao_semestres,
            c.mensalidade,
            c.imagem
        ORDER BY c.id
    ";

    $stmt = conectar()->prepare($sql);
    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function buscarCurso(int $id): ?array
{
    $sql = "
        SELECT id, nome, grade, carga_horaria,
               duracao_semestres, mensalidade, imagem
        FROM cursos
        WHERE id = :id
    ";

    $stmt = conectar()->prepare($sql);
    $stmt->bindValue(':id', $id, PDO::PARAM_INT);
    $stmt->execute();

    $curso = $stmt->fetch(PDO::FETCH_ASSOC);
    return $curso ?: null;
}

function criarCurso(array $dados): int
{
    $sql = "
        INSERT INTO cursos
            (nome, grade, carga_horaria, duracao_semestres, mensalidade, imagem)
        VALUES
            (:nome, :grade, :carga_horaria, :duracao_semestres, :mensalidade, :imagem)
    ";

    $stmt = conectar()->prepare($sql);
    $stmt->bindValue(':nome', $dados['nome'], PDO::PARAM_STR);
    $stmt->bindValue(':grade', $dados['grade'], PDO::PARAM_STR);
    $stmt->bindValue(':carga_horaria', $dados['carga_horaria'], PDO::PARAM_INT);
    $stmt->bindValue(':duracao_semestres', $dados['duracao_semestres'], PDO::PARAM_INT);
    $stmt->bindValue(':mensalidade', $dados['mensalidade']);
    $stmt->bindValue(':imagem', $dados['imagem'], PDO::PARAM_STR);
    $stmt->execute();

    return (int) conectar()->lastInsertId();
}

function atualizarCurso(int $id, array $dados): bool
{
    $sql = "
        UPDATE cursos
        SET nome = :nome,
            grade = :grade,
            carga_horaria = :carga_horaria,
            duracao_semestres = :duracao_semestres,
            mensalidade = :mensalidade,
            imagem = :imagem
        WHERE id = :id
    ";

    $stmt = conectar()->prepare($sql);
    $stmt->bindValue(':nome', $dados['nome'], PDO::PARAM_STR);
    $stmt->bindValue(':grade', $dados['grade'], PDO::PARAM_STR);
    $stmt->bindValue(':carga_horaria', $dados['carga_horaria'], PDO::PARAM_INT);
    $stmt->bindValue(':duracao_semestres', $dados['duracao_semestres'], PDO::PARAM_INT);
    $stmt->bindValue(':mensalidade', $dados['mensalidade']);
    $stmt->bindValue(':imagem', $dados['imagem'], PDO::PARAM_STR);
    $stmt->bindValue(':id', $id, PDO::PARAM_INT);
    $stmt->execute();

    return $stmt->rowCount() >= 0;
}

function excluirCurso(int $id): bool
{
    $sql = "DELETE FROM cursos WHERE id = :id";

    $stmt = conectar()->prepare($sql);
    $stmt->bindValue(':id', $id, PDO::PARAM_INT);
    $stmt->execute();

    return $stmt->rowCount() === 1;
}
