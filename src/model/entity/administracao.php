<?php

require_once __DIR__ . '/../../config/conexao.php';

function adminListarCursos(): array
{
    $stmt = conectar()->prepare('SELECT id, nome, grade, carga_horaria, duracao_semestres, mensalidade, imagem FROM cursos ORDER BY nome');
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function adminListarProfessores(): array
{
    $sql = 'SELECT p.id, p.nome, p.email, p.status, p.ano_nascimento,
                   p.ano_falecimento, p.tecnica_primordial, p.titulo, p.realizacoes,
                   p.essencia_extraida, p.imagem, p.curso_id, c.nome AS curso_nome
              FROM professores p
              INNER JOIN cursos c ON c.id = p.curso_id
             ORDER BY p.nome';
    $stmt = conectar()->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function adminListarAlunos(): array
{
    $sql = 'SELECT a.id, a.nome, a.ano_ingresso, a.situacao, a.bolsa,
                   a.curso_id, c.nome AS curso_nome
              FROM alunos a
              INNER JOIN cursos c ON c.id = a.curso_id
             ORDER BY a.id DESC';
    $stmt = conectar()->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function adminBuscar(string $tipo, int $id): ?array
{
    $tabelas = [
        'curso' => 'cursos',
        'professor' => 'professores',
        'aluno' => 'alunos',
    ];
    $tabela = $tabelas[$tipo] ?? null;
    if ($tabela === null) {
        return null;
    }

    $stmt = conectar()->prepare("SELECT * FROM {$tabela} WHERE id = :id");
    $stmt->bindValue(':id', $id, PDO::PARAM_INT);
    $stmt->execute();
    $registro = $stmt->fetch(PDO::FETCH_ASSOC);
    return $registro ?: null;
}

function adminCadastrarCurso(array $dados): void
{
    $sql = 'INSERT INTO cursos (nome, grade, carga_horaria, duracao_semestres, mensalidade, imagem)
            VALUES (:nome, :grade, :carga_horaria, :duracao_semestres, :mensalidade, :imagem)';
    $stmt = conectar()->prepare($sql);
    $stmt->bindValue(':nome', $dados['nome'], PDO::PARAM_STR);
    $stmt->bindValue(':grade', $dados['grade'], PDO::PARAM_STR);
    $stmt->bindValue(':carga_horaria', $dados['carga_horaria'], PDO::PARAM_INT);
    $stmt->bindValue(':duracao_semestres', $dados['duracao_semestres'], PDO::PARAM_INT);
    $stmt->bindValue(':mensalidade', $dados['mensalidade']);
    $stmt->bindValue(':imagem', $dados['imagem'], PDO::PARAM_STR);
    $stmt->execute();
}

function adminAtualizarCurso(int $id, array $dados): void
{
    $sql = 'UPDATE cursos SET nome = :nome, grade = :grade,
            carga_horaria = :carga_horaria, duracao_semestres = :duracao_semestres,
            mensalidade = :mensalidade, imagem = :imagem WHERE id = :id';
    $stmt = conectar()->prepare($sql);
    $stmt->bindValue(':nome', $dados['nome'], PDO::PARAM_STR);
    $stmt->bindValue(':grade', $dados['grade'], PDO::PARAM_STR);
    $stmt->bindValue(':carga_horaria', $dados['carga_horaria'], PDO::PARAM_INT);
    $stmt->bindValue(':duracao_semestres', $dados['duracao_semestres'], PDO::PARAM_INT);
    $stmt->bindValue(':mensalidade', $dados['mensalidade']);
    $stmt->bindValue(':imagem', $dados['imagem'], PDO::PARAM_STR);
    $stmt->bindValue(':id', $id, PDO::PARAM_INT);
    $stmt->execute();
}

function adminCadastrarProfessor(array $dados): void
{
    $sql = 'INSERT INTO professores
            (nome, email, status, ano_nascimento, ano_falecimento,
             tecnica_primordial, titulo, realizacoes, essencia_extraida, curso_id, imagem)
            VALUES (:nome, :email, :status, :ano_nascimento, :ano_falecimento,
                    :tecnica_primordial, :titulo, :realizacoes, :essencia_extraida, :curso_id, :imagem)';
    $stmt = conectar()->prepare($sql);
    adminBindProfessor($stmt, $dados);
    $stmt->execute();
}

function adminAtualizarProfessor(int $id, array $dados): void
{
    $sql = 'UPDATE professores SET nome = :nome, email = :email, status = :status,
            ano_nascimento = :ano_nascimento, ano_falecimento = :ano_falecimento,
            tecnica_primordial = :tecnica_primordial, titulo = :titulo, realizacoes = :realizacoes,
            essencia_extraida = :essencia_extraida,
            curso_id = :curso_id, imagem = :imagem WHERE id = :id';
    $stmt = conectar()->prepare($sql);
    adminBindProfessor($stmt, $dados);
    $stmt->bindValue(':id', $id, PDO::PARAM_INT);
    $stmt->execute();
}

function adminBindProfessor(PDOStatement $stmt, array $dados): void
{
    $stmt->bindValue(':nome', $dados['nome'], PDO::PARAM_STR);
    $stmt->bindValue(':email', $dados['email'], PDO::PARAM_STR);
    $stmt->bindValue(':status', $dados['status'], PDO::PARAM_STR);
    $stmt->bindValue(':ano_nascimento', $dados['ano_nascimento'], PDO::PARAM_INT);
    $stmt->bindValue(':ano_falecimento', $dados['ano_falecimento'], PDO::PARAM_INT);
    $stmt->bindValue(':tecnica_primordial', $dados['tecnica_primordial'], PDO::PARAM_STR);
    $stmt->bindValue(':titulo', $dados['titulo'], PDO::PARAM_STR);
    $stmt->bindValue(':realizacoes', $dados['realizacoes'], PDO::PARAM_STR);
    $stmt->bindValue(':essencia_extraida', $dados['essencia_extraida'], PDO::PARAM_INT);
    $stmt->bindValue(':curso_id', $dados['curso_id'], PDO::PARAM_INT);
    $stmt->bindValue(':imagem', $dados['imagem'], PDO::PARAM_STR);
}

function adminCadastrarAluno(array $dados): void
{
    $sql = 'INSERT INTO alunos (nome, curso_id, ano_ingresso, situacao, bolsa)
            VALUES (:nome, :curso_id, :ano_ingresso, :situacao, :bolsa)';
    $stmt = conectar()->prepare($sql);
    adminBindAluno($stmt, $dados);
    $stmt->execute();
}

function adminAtualizarAluno(int $id, array $dados): void
{
    $sql = 'UPDATE alunos SET nome = :nome, curso_id = :curso_id, ano_ingresso = :ano_ingresso,
            situacao = :situacao, bolsa = :bolsa WHERE id = :id';
    $stmt = conectar()->prepare($sql);
    adminBindAluno($stmt, $dados);
    $stmt->bindValue(':id', $id, PDO::PARAM_INT);
    $stmt->execute();
}

function adminBindAluno(PDOStatement $stmt, array $dados): void
{
    $stmt->bindValue(':nome', $dados['nome'], PDO::PARAM_STR);
    $stmt->bindValue(':curso_id', $dados['curso_id'], PDO::PARAM_INT);
    $stmt->bindValue(':ano_ingresso', $dados['ano_ingresso'], PDO::PARAM_INT);
    $stmt->bindValue(':situacao', $dados['situacao'], PDO::PARAM_STR);
    $stmt->bindValue(':bolsa', $dados['bolsa'], PDO::PARAM_INT);
}

function adminExcluir(string $tipo, int $id): void
{
    $tabelas = [
        'curso' => 'cursos',
        'professor' => 'professores',
        'aluno' => 'alunos',
    ];
    if (!isset($tabelas[$tipo])) {
        throw new InvalidArgumentException('Tipo de registro inválido.');
    }

    $stmt = conectar()->prepare("DELETE FROM {$tabelas[$tipo]} WHERE id = :id");
    $stmt->bindValue(':id', $id, PDO::PARAM_INT);
    $stmt->execute();
}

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
