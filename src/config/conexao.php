<?php

/**
 * Executa uma listagem com LIMIT/OFFSET opcionais.
 * Sem $limite, a consulta retorna todos os registros (usado nos formulários).
 */
function listaPaginada(string $sql, ?int $limite, int $offset): array
{
    if ($limite !== null) {
        $sql .= ' LIMIT :limite OFFSET :offset';
    }

    $stmt = conectar()->prepare($sql);

    if ($limite !== null) {
        $stmt->bindValue(':limite', $limite, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    }

    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function conectar(): PDO
{
    static $pdo = null;

    if ($pdo === null) {
        $host  = getenv('DB_HOST') ?: '127.0.0.1';
        $banco = getenv('DB_NAME') ?: 'universidade_das_artes';
        $user  = getenv('DB_USER') ?: 'root';
        $senha = getenv('DB_PASS') ?: '';

        $dsn = "mysql:host=$host;dbname=$banco;charset=utf8mb4";

        $pdo = new PDO($dsn, $user, $senha, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]);
    }

    return $pdo;
}
