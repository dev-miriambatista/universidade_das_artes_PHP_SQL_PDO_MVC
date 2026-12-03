<?php

require_once __DIR__ . "/../../config/conexao.php";

function adminListarProfessores(?int $limite = null, int $offset = 0, array $filtros = []): array
{
    $where=[]; $params=[];
    if (($filtros['busca'] ?? '') !== '') { $where[]='(p.nome LIKE :busca OR p.email LIKE :busca)'; $params[':busca']=termo_like($filtros['busca']); }
    if (!empty($filtros['curso'])) { $where[]='p.curso_id = :curso'; $params[':curso']=(int)$filtros['curso']; }
    if (($filtros['status'] ?? '') !== '') { $where[]='p.status = :status'; $params[':status']=$filtros['status']; }
    $ordens=['nome_az'=>'p.nome ASC','nome_za'=>'p.nome DESC','essencia_desc'=>'p.essencia_extraida DESC','nascimento_recente'=>'p.ano_nascimento DESC','nascimento_antigo'=>'p.ano_nascimento ASC'];
    $ordem=$ordens[$filtros['ordem'] ?? 'nome_az'] ?? $ordens['nome_az'];
    $sql='SELECT p.id,p.nome,p.email,p.status,p.ano_nascimento,p.ano_falecimento,p.tecnica_primordial,p.titulo,p.realizacoes,p.essencia_extraida,p.imagem,p.curso_id,c.nome AS curso_nome FROM professores p INNER JOIN cursos c ON c.id=p.curso_id'.($where?' WHERE '.implode(' AND ',$where):'').' ORDER BY '.$ordem.', p.id ASC';
    $stmt=conectar()->prepare($limite!==null?$sql.' LIMIT :limite OFFSET :offset':$sql);
    foreach($params as $k=>$v) $stmt->bindValue($k,$v,is_int($v)?PDO::PARAM_INT:PDO::PARAM_STR); if($limite!==null){$stmt->bindValue(':limite',$limite,PDO::PARAM_INT);$stmt->bindValue(':offset',$offset,PDO::PARAM_INT);} $stmt->execute(); return $stmt->fetchAll(PDO::FETCH_ASSOC);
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

function adminProfessorEmailExiste(string $email, ?int $id = null): bool
{
    $sql = 'SELECT 1 FROM professores WHERE email = :email';
    if ($id !== null && $id > 0) $sql .= ' AND id <> :id';
    $sql .= ' LIMIT 1';

    $stmt = conectar()->prepare($sql);
    $stmt->bindValue(':email', $email, PDO::PARAM_STR);
    if ($id !== null && $id > 0) $stmt->bindValue(':id', $id, PDO::PARAM_INT);
    $stmt->execute();
    return (bool) $stmt->fetchColumn();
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

function adminBuscarProfessor(int $id): ?array
{
    $stmt = conectar()->prepare('SELECT * FROM professores WHERE id = :id');
    $stmt->bindValue(':id', $id, PDO::PARAM_INT);
    $stmt->execute();
    $registro = $stmt->fetch(PDO::FETCH_ASSOC);
    return $registro ?: null;
}

function adminExcluirProfessor(int $id): void
{
    $stmt = conectar()->prepare('DELETE FROM professores WHERE id = :id');
    $stmt->bindValue(':id', $id, PDO::PARAM_INT);
    $stmt->execute();
}

function adminContarProfessores(array $filtros = []): int
{
    $where=[];$params=[]; if(($filtros['busca']??'')!==''){$where[]='(p.nome LIKE :busca OR p.email LIKE :busca)';$params[':busca']=termo_like($filtros['busca']);} if(!empty($filtros['curso'])){$where[]='p.curso_id=:curso';$params[':curso']=(int)$filtros['curso'];} if(($filtros['status']??'')!==''){$where[]='p.status=:status';$params[':status']=$filtros['status'];}
    $st=conectar()->prepare('SELECT COUNT(*) FROM professores p INNER JOIN cursos c ON c.id=p.curso_id'.($where?' WHERE '.implode(' AND ',$where):'')); foreach($params as $k=>$v)$st->bindValue($k,$v,is_int($v)?PDO::PARAM_INT:PDO::PARAM_STR);$st->execute();return(int)$st->fetchColumn();
}
