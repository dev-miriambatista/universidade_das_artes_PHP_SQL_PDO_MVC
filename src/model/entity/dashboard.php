<?php

require_once __DIR__ . "/../../config/conexao.php";

function adminDadosDashboard(): array
{
    $pdo = conectar();

    $sqlResumo = "
        SELECT
            (SELECT COUNT(*) FROM cursos) AS total_cursos,
            (SELECT COUNT(*) FROM professores) AS total_professores,
            (SELECT COUNT(*) FROM alunos) AS total_alunos,
            (SELECT COUNT(*) FROM egressos) AS total_egressos,
            (SELECT COALESCE(SUM(inscritos), 0) FROM processo_seletivo) AS total_inscritos,
            (SELECT COALESCE(SUM(vagas), 0) FROM processo_seletivo) AS total_vagas,
            (SELECT ROUND(AVG(empregado_em_6_meses) * 100, 1) FROM egressos) AS empregabilidade,
            (SELECT ROUND(AVG((nota_professores + nota_estrutura + nota_atelies) / 3), 1) FROM avaliacoes) AS nota_media
    ";
    $stmtResumo = $pdo->prepare($sqlResumo);
    $stmtResumo->execute();
    $resumo = $stmtResumo->fetch(PDO::FETCH_ASSOC) ?: [];

    $sqlCursos = "
        SELECT
            c.id,
            c.nome,
            c.mensalidade,
            (SELECT COUNT(*) FROM alunos a WHERE a.curso_id = c.id) AS alunos,
            (SELECT COUNT(*) FROM professores p WHERE p.curso_id = c.id) AS professores,
            (SELECT COALESCE(SUM(ps.inscritos), 0) FROM processo_seletivo ps WHERE ps.curso_id = c.id) AS inscritos,
            (SELECT COALESCE(SUM(ps.vagas), 0) FROM processo_seletivo ps WHERE ps.curso_id = c.id) AS vagas,
            CASE
                WHEN (SELECT COALESCE(SUM(ps.vagas), 0) FROM processo_seletivo ps WHERE ps.curso_id = c.id) > 0
                THEN ROUND(
                    (SELECT SUM(ps.inscritos) FROM processo_seletivo ps WHERE ps.curso_id = c.id)
                    / (SELECT SUM(ps.vagas) FROM processo_seletivo ps WHERE ps.curso_id = c.id),
                    1
                )
                ELSE 0
            END AS candidatos_por_vaga,
            COALESCE((SELECT ROUND(AVG(e.empregado_em_6_meses) * 100, 1) FROM egressos e WHERE e.curso_id = c.id), 0) AS empregabilidade,
            COALESCE((SELECT ROUND(AVG((av.nota_professores + av.nota_estrutura + av.nota_atelies) / 3), 1) FROM avaliacoes av WHERE av.curso_id = c.id), 0) AS nota_media
        FROM cursos c
        ORDER BY candidatos_por_vaga DESC, c.nome
    ";
    $stmtCursos = $pdo->prepare($sqlCursos);
    $stmtCursos->execute();
    $cursos = $stmtCursos->fetchAll(PDO::FETCH_ASSOC);

    $sqlAnos = "
        SELECT ano, SUM(inscritos) AS inscritos, SUM(vagas) AS vagas
        FROM processo_seletivo
        GROUP BY ano
        ORDER BY ano
    ";
    $stmtAnos = $pdo->prepare($sqlAnos);
    $stmtAnos->execute();
    $processoPorAno = $stmtAnos->fetchAll(PDO::FETCH_ASSOC);

    $stmtSituacoes = $pdo->prepare(
        'SELECT situacao, COUNT(*) AS total
           FROM alunos
          GROUP BY situacao
          ORDER BY total DESC'
    );
    $stmtSituacoes->execute();
    $situacoes = $stmtSituacoes->fetchAll(PDO::FETCH_ASSOC);

    $stmtBolsas = $pdo->prepare(
        'SELECT bolsa, COUNT(*) AS total
           FROM alunos
          GROUP BY bolsa
          ORDER BY bolsa DESC'
    );
    $stmtBolsas->execute();
    $bolsas = $stmtBolsas->fetchAll(PDO::FETCH_ASSOC);

    return [
        'resumo' => $resumo,
        'cursos' => $cursos,
        'processo_por_ano' => $processoPorAno,
        'situacoes' => $situacoes,
        'bolsas' => $bolsas,
    ];
}
