<?php
require_once __DIR__ . '/../../config/conexao.php';
function interessadoJaCadastrado(string $email,int $cursoId): bool { $s=conectar()->prepare('SELECT 1 FROM interessados WHERE email=:email AND curso_id=:curso LIMIT 1');$s->bindValue(':email',$email,PDO::PARAM_STR);$s->bindValue(':curso',$cursoId,PDO::PARAM_INT);$s->execute();return(bool)$s->fetchColumn(); }
function cadastrarInteressado(string $nome,string $email,int $cursoId): void { $s=conectar()->prepare('INSERT INTO interessados (nome,email,curso_id) VALUES (:nome,:email,:curso)');$s->bindValue(':nome',$nome,PDO::PARAM_STR);$s->bindValue(':email',$email,PDO::PARAM_STR);$s->bindValue(':curso',$cursoId,PDO::PARAM_INT);$s->execute(); }
