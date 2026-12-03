<?php

require_once __DIR__ . "/../../config/conexao.php";

function adminListarAlunos(?int $limite = null, int $offset = 0, array $filtros = []): array
{
    $where=[];$params=[]; if(($filtros['busca']??'')!==''){$where[]='a.nome LIKE :busca';$params[':busca']=termo_like($filtros['busca']);} if(!empty($filtros['curso'])){$where[]='a.curso_id=:curso';$params[':curso']=(int)$filtros['curso'];} if(($filtros['situacao']??'')!==''){$where[]='a.situacao=:situacao';$params[':situacao']=$filtros['situacao'];}
    $ordens=['nome_az'=>'a.nome ASC','nome_za'=>'a.nome DESC','ingresso_recente'=>'a.ano_ingresso DESC','ingresso_antigo'=>'a.ano_ingresso ASC','id_desc'=>'a.id DESC'];$ordem=$ordens[$filtros['ordem']??'id_desc']??$ordens['id_desc'];
    $sql='SELECT a.id,a.nome,a.ano_ingresso,a.situacao,a.bolsa,a.curso_id,c.nome AS curso_nome FROM alunos a INNER JOIN cursos c ON c.id=a.curso_id'.($where?' WHERE '.implode(' AND ',$where):'').' ORDER BY '.$ordem.', a.id DESC'; $st=conectar()->prepare($limite!==null?$sql.' LIMIT :limite OFFSET :offset':$sql); foreach($params as $k=>$v)$st->bindValue($k,$v,is_int($v)?PDO::PARAM_INT:PDO::PARAM_STR); if($limite!==null){$st->bindValue(':limite',$limite,PDO::PARAM_INT);$st->bindValue(':offset',$offset,PDO::PARAM_INT);} $st->execute(); return $st->fetchAll(PDO::FETCH_ASSOC);
}

function adminCadastrarAluno(array $dados): void
{
    $pdo = conectar();
    $pdo->beginTransaction();

    try {
        // AUTO_INCREMENT não reutiliza IDs excluídos. Como a administração
        // trabalha com uma base acadêmica numerada, preenchemos primeiro a
        // menor lacuna disponível e só depois deixamos o banco gerar um ID.
        $stmtIds = $pdo->query('SELECT id FROM alunos ORDER BY id FOR UPDATE');
        $ids = $stmtIds->fetchAll(PDO::FETCH_COLUMN);
        $proximoId = 1;
        foreach ($ids as $idExistente) {
            $idExistente = (int) $idExistente;
            if ($idExistente < $proximoId) continue;
            if ($idExistente === $proximoId) {
                $proximoId++;
                continue;
            }
            break;
        }

        $sql = $proximoId <= 4294967294
            ? 'INSERT INTO alunos (id, nome, curso_id, ano_ingresso, situacao, bolsa)
               VALUES (:id, :nome, :curso_id, :ano_ingresso, :situacao, :bolsa)'
            : 'INSERT INTO alunos (nome, curso_id, ano_ingresso, situacao, bolsa)
               VALUES (:nome, :curso_id, :ano_ingresso, :situacao, :bolsa)';
        $stmt = $pdo->prepare($sql);
        if (str_contains($sql, '(id,')) {
            $stmt->bindValue(':id', $proximoId, PDO::PARAM_INT);
        }
        adminBindAluno($stmt, $dados);
        $stmt->execute();
        $pdo->commit();
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        throw $e;
    }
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

function adminBuscarAluno(int $id): ?array
{
    $stmt = conectar()->prepare('SELECT * FROM alunos WHERE id = :id');
    $stmt->bindValue(':id', $id, PDO::PARAM_INT);
    $stmt->execute();
    $registro = $stmt->fetch(PDO::FETCH_ASSOC);
    return $registro ?: null;
}

function adminExcluirAluno(int $id): void
{
    $stmt = conectar()->prepare('DELETE FROM alunos WHERE id = :id');
    $stmt->bindValue(':id', $id, PDO::PARAM_INT);
    $stmt->execute();
}

function adminContarAlunos(array $filtros = []): int
{
    $where=[];$params=[]; if(($filtros['busca']??'')!==''){$where[]='a.nome LIKE :busca';$params[':busca']=termo_like($filtros['busca']);} if(!empty($filtros['curso'])){$where[]='a.curso_id=:curso';$params[':curso']=(int)$filtros['curso'];} if(($filtros['situacao']??'')!==''){$where[]='a.situacao=:situacao';$params[':situacao']=$filtros['situacao'];} $st=conectar()->prepare('SELECT COUNT(*) FROM alunos a INNER JOIN cursos c ON c.id=a.curso_id'.($where?' WHERE '.implode(' AND ',$where):'')); foreach($params as $k=>$v)$st->bindValue($k,$v,is_int($v)?PDO::PARAM_INT:PDO::PARAM_STR);$st->execute();return(int)$st->fetchColumn();
}
