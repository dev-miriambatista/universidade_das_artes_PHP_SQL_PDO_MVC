<?php

require_once __DIR__ . "/../../config/conexao.php";

function listarCursos(?int $limite = null, int $offset = 0): array
{
    $sql = "
        SELECT c.id, c.nome, c.grade, c.carga_horaria,
               c.duracao_semestres, c.mensalidade, c.imagem,
               COALESCE(GROUP_CONCAT(p.nome ORDER BY p.nome SEPARATOR ', '), '') AS professores
          FROM cursos c
          LEFT JOIN professores p
            ON p.curso_id = c.id AND p.status = 'ativo'
         GROUP BY c.id, c.nome, c.grade, c.carga_horaria,
                  c.duracao_semestres, c.mensalidade, c.imagem
         ORDER BY c.id
    ";

    return listaPaginada($sql, $limite, $offset);
}

function adminListarCursos(?int $limite = null, int $offset = 0, array $filtros = []): array
{
    $where = [];
    $params = [];
    if (($filtros['busca'] ?? '') !== '') { $where[] = 'c.nome LIKE :busca'; $params[':busca'] = termo_like($filtros['busca']); }
    if (!empty($filtros['duracao'])) { $where[] = 'c.duracao_semestres = :duracao'; $params[':duracao'] = (int) $filtros['duracao']; }
    $ordens = ['nome_az'=>'c.nome ASC','nome_za'=>'c.nome DESC','mensalidade_asc'=>'c.mensalidade ASC','mensalidade_desc'=>'c.mensalidade DESC'];
    $ordem = $ordens[$filtros['ordem'] ?? 'nome_az'] ?? $ordens['nome_az'];
    $sql = 'SELECT c.id,c.nome,c.grade,c.carga_horaria,c.duracao_semestres,c.mensalidade,c.imagem FROM cursos c'
         . ($where ? ' WHERE '.implode(' AND ', $where) : '') . ' ORDER BY '.$ordem.', c.id ASC';
    $stmt = conectar()->prepare($limite !== null ? $sql.' LIMIT :limite OFFSET :offset' : $sql);
    foreach ($params as $k=>$v) $stmt->bindValue($k, $v, is_int($v) ? PDO::PARAM_INT : PDO::PARAM_STR);
    if ($limite !== null) { $stmt->bindValue(':limite',$limite,PDO::PARAM_INT); $stmt->bindValue(':offset',$offset,PDO::PARAM_INT); }
    $stmt->execute(); return $stmt->fetchAll(PDO::FETCH_ASSOC);
}


function adminContarCursos(array $filtros = []): int
{
    $where=[]; $params=[];
    if (($filtros['busca'] ?? '') !== '') { $where[]='nome LIKE :busca'; $params[':busca']=termo_like($filtros['busca']); }
    if (!empty($filtros['duracao'])) { $where[]='duracao_semestres = :duracao'; $params[':duracao']=(int)$filtros['duracao']; }
    $stmt=conectar()->prepare('SELECT COUNT(*) FROM cursos'.($where?' WHERE '.implode(' AND ',$where):''));
    foreach($params as $k=>$v) $stmt->bindValue($k,$v,is_int($v)?PDO::PARAM_INT:PDO::PARAM_STR); $stmt->execute(); return (int)$stmt->fetchColumn();
}

function adminCursoExiste(int $id): bool
{
    if ($id < 1) return false;
    $stmt = conectar()->prepare('SELECT 1 FROM cursos WHERE id = :id LIMIT 1');
    $stmt->bindValue(':id', $id, PDO::PARAM_INT);
    $stmt->execute();
    return (bool) $stmt->fetchColumn();
}

function adminDependenciasCurso(int $id): array
{
    $dependencias = [];
    foreach (['professores' => 'professores', 'alunos' => 'alunos', 'processo seletivo' => 'processo_seletivo', 'avaliações' => 'avaliacoes', 'egressos' => 'egressos'] as $rotulo => $tabela) {
        $stmt = conectar()->prepare("SELECT COUNT(*) FROM {$tabela} WHERE curso_id = :id");
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        if ((int) $stmt->fetchColumn() > 0) $dependencias[] = $rotulo;
    }
    return $dependencias;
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

function adminBuscarCurso(int $id): ?array
{
    $stmt = conectar()->prepare('SELECT * FROM cursos WHERE id = :id');
    $stmt->bindValue(':id', $id, PDO::PARAM_INT);
    $stmt->execute();
    $registro = $stmt->fetch(PDO::FETCH_ASSOC);
    return $registro ?: null;
}

function adminExcluirCurso(int $id): void
{
    $dependencias = adminDependenciasCurso($id);
    if ($dependencias) {
        throw new RuntimeException('Não é possível excluir este curso: ele possui registros relacionados (' . implode(', ', $dependencias) . ').');
    }
    $stmt = conectar()->prepare('DELETE FROM cursos WHERE id = :id');
    $stmt->bindValue(':id', $id, PDO::PARAM_INT);
    $stmt->execute();
}
