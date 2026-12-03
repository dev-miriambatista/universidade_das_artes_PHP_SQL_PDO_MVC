<?php
// Roteador: único ponto de entrada do site
require_once __DIR__ . '/../src/helpers/funcoes.php';
require_once __DIR__ . '/../src/config/autenticacao.php';
require_once __DIR__ . '/../src/controller/paginas_controller.php';
require_once __DIR__ . '/../src/controller/cursos_controller.php';
require_once __DIR__ . '/../src/controller/administracao_controller.php';
require_once __DIR__ . '/../src/controller/professores_controller.php';
require_once __DIR__ . '/../src/controller/busca_controller.php';

$pagina = $_GET['pagina'] ?? 'inicio';
$acao   = $_GET['acao']   ?? 'listar';

// Lista de rotas permitidas: página => ação => função do controller
$rotas = [
        'inicio' => ['listar' => 'exibirInicio'],
        'sobre'  => ['listar' => 'exibirSobre'],
        'admissao' => ['listar' => 'exibirAdmissao'],
        'contato'  => ['listar' => 'exibirContato'],
        'professores' => ['listar' => 'exibirProfessores'],
        'busca' => ['listar' => 'exibirBusca'],
        'cursos' => ['listar' => 'exibirCursos'],
        'login' => [
            'listar' => 'adminLogin',
            'entrar' => 'adminEntrar',
        ],
        'administracao' => [
            'listar' => 'adminExibir',
            'dashboard' => 'adminExibir',
            'novo' => 'adminExibir',
            'editar' => 'adminExibir',
            'salvar' => 'adminExibir',
            'excluir' => 'adminExibir',
            'sair' => 'adminSair',
        ],
];

if (is_string($pagina) && is_string($acao) && isset($rotas[$pagina][$acao])) {
    $rotas[$pagina][$acao]();
} else {
    http_response_code(404);
    exibirNaoEncontrado();
}
