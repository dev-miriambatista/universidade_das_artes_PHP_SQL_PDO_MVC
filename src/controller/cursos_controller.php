<?php

require_once __DIR__ . '/../model/entity/curso.php';

function exibirCursos(): void
{
    $titulo_pagina = 'Cursos — Universidade das Artes';
    $mensagem = filter_input(INPUT_GET, 'mensagem', FILTER_UNSAFE_RAW) ?: null;
    $tipo_mensagem = filter_input(INPUT_GET, 'tipo', FILTER_UNSAFE_RAW) ?: 'sucesso';
    $erro = null;

    // A listagem usa somente paginação; não há rolagem interna entre os cursos.
    // O parâmetro é "pag" porque "pagina" é o roteador.
    $porPagina = 2;
    $pagina = max(1, (int) ($_GET['pag'] ?? 1));
    $totalPaginas = 0;

    try {
        $totalPaginas = (int) ceil(adminContarCursos() / $porPagina);
        if ($totalPaginas > 0) {
            $pagina = min($pagina, $totalPaginas);
        }
        $offset = ($pagina - 1) * $porPagina;
        $cursos = listarCursos($porPagina, $offset);
    } catch (PDOException $e) {
        error_log($e->getMessage());
        $cursos = [];
        $erro = 'Não foi possível carregar os cursos agora. Tente novamente em instantes.';
    }

    require __DIR__ . '/../view/cursos/listar.php';
}
