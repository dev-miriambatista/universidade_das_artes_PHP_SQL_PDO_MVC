<?php

require_once __DIR__ . '/../model/entity/curso.php';
require_once __DIR__ . '/../model/entity/professor.php';
require_once __DIR__ . '/../model/entity/aluno.php';
require_once __DIR__ . '/../model/entity/dashboard.php';
require_once __DIR__ . '/../config/autenticacao.php';

function adminLogin(): void
{
    if (adminEstaAutenticado()) {
        header('Location: /?pagina=administracao');
        exit;
    }

    $titulo_pagina = 'Login da administração — Universidade das Artes';
    $erro = filter_input(INPUT_GET, 'erro', FILTER_UNSAFE_RAW) ?: null;
    require __DIR__ . '/../view/administracao/login.php';
}

function adminEntrar(): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        exit('Método não permitido.');
    }

    if (!adminValidarTokenCsrf(filter_input(INPUT_POST, 'csrf_token', FILTER_UNSAFE_RAW))) {
        header('Location: /?pagina=login&erro=' . rawurlencode('Formulário expirado. Recarregue a página e tente novamente.'));
        exit;
    }

    $usuario = trim((string) (filter_input(INPUT_POST, 'usuario', FILTER_UNSAFE_RAW) ?: ''));
    $senha = (string) (filter_input(INPUT_POST, 'senha', FILTER_UNSAFE_RAW) ?: '');

    if (adminAutenticar($usuario, $senha)) {
        header('Location: /?pagina=administracao');
        exit;
    }

    header('Location: /?pagina=login&erro=' . rawurlencode('Usuário ou senha inválidos.'));
    exit;
}

function adminSair(): void
{
    adminEncerrarSessao();
    header('Location: /?pagina=login&erro=' . rawurlencode('Sessão encerrada com segurança.'));
    exit;
}

function adminTipos(): array
{
    return [
        'curso' => 'Cursos',
        'professor' => 'Professores',
        'aluno' => 'Alunos',
    ];
}

function adminRotulo(string $tipo): string
{
    return adminTipos()[$tipo] ?? 'Administração';
}

function adminRotuloSingular(string $tipo): string
{
    return ['curso' => 'curso', 'professor' => 'professor', 'aluno' => 'aluno'][$tipo] ?? 'registro';
}

function adminPostTexto(string $campo, int $limite = 255): string
{
    $valor = filter_input(INPUT_POST, $campo, FILTER_UNSAFE_RAW);
    if (!is_string($valor)) return '';
    $valor = trim($valor);
    return $valor;
}

function adminPostInteiro(string $campo): ?int
{
    $valor = filter_input(INPUT_POST, $campo, FILTER_UNSAFE_RAW);
    if (!is_string($valor) || !preg_match('/^[0-9]+$/D', trim($valor))) return null;
    $valor = trim($valor);
    if (strlen($valor) > 9) return null;
    return (int) $valor;
}

function adminPostDecimal(string $campo): ?string
{
    $valor = filter_input(INPUT_POST, $campo, FILTER_UNSAFE_RAW);
    if (!is_string($valor)) return null;
    $valor = trim(str_replace(',', '.', $valor));
    return preg_match('/^[0-9]+(?:\.[0-9]{1,2})?$/D', $valor) ? $valor : null;
}

function adminImagemValida(string $imagem): bool
{
    if ($imagem === '') return false;
    if (!preg_match('#^/assets/img/[a-zA-Z0-9/_-]+\.(?:webp|png|jpe?g)$#D', $imagem)) return false;
    return is_file(__DIR__ . '/../../public' . $imagem);
}

function adminDadosPost(string $tipo): array
{
    if ($tipo === 'curso') {
        return [
            'nome' => adminPostTexto('nome', 80),
            'grade' => adminPostTexto('grade', 255),
            'carga_horaria' => adminPostInteiro('carga_horaria'),
            'duracao_semestres' => adminPostInteiro('duracao_semestres'),
            'mensalidade' => adminPostDecimal('mensalidade'),
            'imagem' => adminPostTexto('imagem', 255),
        ];
    }

    if ($tipo === 'professor') {
        return [
            'nome' => adminPostTexto('nome', 100),
            'email' => adminPostTexto('email', 120),
            'status' => adminPostTexto('status', 10),
            'ano_nascimento' => adminPostInteiro('ano_nascimento'),
            'ano_falecimento' => adminPostInteiro('ano_falecimento'),
            'tecnica_primordial' => adminPostTexto('tecnica_primordial', 100),
            'titulo' => adminPostTexto('titulo', 180),
            'realizacoes' => adminPostTexto('realizacoes', 65535),
            'essencia_extraida' => adminPostInteiro('essencia_extraida'),
            'curso_id' => adminPostInteiro('curso_id'),
            'imagem' => adminPostTexto('imagem', 255),
        ];
    }

    return [
        'nome' => adminPostTexto('nome', 120),
        'ano_ingresso' => adminPostInteiro('ano_ingresso'),
        'situacao' => adminPostTexto('situacao', 20),
        'bolsa' => adminPostInteiro('bolsa'),
        'curso_id' => adminPostInteiro('curso_id'),
    ];
}

function adminValidar(string $tipo, array $dados): array
{
    $erros = [];

    if ($tipo === 'curso') {
        if ($dados['nome'] === '' || mb_strlen($dados['nome']) > 80) $erros[] = 'Informe o nome do curso com até 80 caracteres.';
        if ($dados['grade'] === '' || mb_strlen($dados['grade']) > 255) $erros[] = 'Informe a grade curricular com até 255 caracteres.';
        if ($dados['carga_horaria'] === null || $dados['carga_horaria'] < 1 || $dados['carga_horaria'] > 65535) $erros[] = 'A carga horária deve ser um número inteiro entre 1 e 65.535.';
        if ($dados['duracao_semestres'] === null || $dados['duracao_semestres'] < 1 || $dados['duracao_semestres'] > 12) $erros[] = 'A duração deve ser um número inteiro entre 1 e 12 semestres.';
        if ($dados['mensalidade'] === null || (float) $dados['mensalidade'] <= 0 || (float) $dados['mensalidade'] > 999999.99) $erros[] = 'A mensalidade deve ser um número positivo com até duas casas decimais.';
        if (!adminImagemValida($dados['imagem'])) $erros[] = 'Selecione uma imagem local válida da pasta de assets.';
    }

    if ($tipo === 'professor') {
        if ($dados['nome'] === '' || mb_strlen($dados['nome']) > 100) $erros[] = 'Informe o nome do professor com até 100 caracteres.';
        if (!filter_var($dados['email'], FILTER_VALIDATE_EMAIL) || mb_strlen($dados['email']) > 120) $erros[] = 'Informe um e-mail válido com até 120 caracteres.';
        if (!in_array($dados['status'], ['ativo', 'inativo'], true)) $erros[] = 'Informe um status válido.';
        $anoAtual = (int) date('Y');
        if ($dados['ano_nascimento'] === null || $dados['ano_nascimento'] < 1000 || $dados['ano_nascimento'] > $anoAtual) $erros[] = 'Informe um ano de nascimento válido.';
        if ($dados['ano_falecimento'] === null || $dados['ano_falecimento'] < 1000 || $dados['ano_falecimento'] > $anoAtual || ($dados['ano_nascimento'] !== null && $dados['ano_falecimento'] <= $dados['ano_nascimento'])) $erros[] = 'Informe um ano de falecimento válido e posterior ao nascimento.';
        if ($dados['tecnica_primordial'] === '' || mb_strlen($dados['tecnica_primordial']) > 100) $erros[] = 'Informe a técnica primordial com até 100 caracteres.';
        if ($dados['essencia_extraida'] === null || $dados['essencia_extraida'] < 0 || $dados['essencia_extraida'] > 100) $erros[] = 'A essência extraída deve ser um inteiro entre 0 e 100.';
        if ($dados['curso_id'] === null || $dados['curso_id'] < 1 || !adminCursoExiste($dados['curso_id'])) $erros[] = 'Selecione um curso existente.';
        if (mb_strlen($dados['titulo']) > 180) $erros[] = 'O título deve ter até 180 caracteres.';
        if ($dados['realizacoes'] === '') $erros[] = 'Informe ao menos uma realização histórica.';
        if (!adminImagemValida($dados['imagem'])) $erros[] = 'Selecione uma imagem local válida da pasta de assets.';
    }

    if ($tipo === 'aluno') {
        if ($dados['nome'] === '' || mb_strlen($dados['nome']) > 120) $erros[] = 'Informe o nome do aluno com até 120 caracteres.';
        if ($dados['curso_id'] === null || $dados['curso_id'] < 1 || !adminCursoExiste($dados['curso_id'])) $erros[] = 'Selecione um curso existente.';
        if ($dados['ano_ingresso'] === null || $dados['ano_ingresso'] < 1900 || $dados['ano_ingresso'] > ((int) date('Y') + 1)) $erros[] = 'Informe um ano de ingresso válido.';
        if (!in_array($dados['situacao'], ['cursando', 'formado', 'evadido', 'trancado'], true)) $erros[] = 'Informe uma situação acadêmica válida.';
        if (!in_array($dados['bolsa'], [0, 1], true)) $erros[] = 'Informe se o aluno possui bolsa.';
    }

    return $erros;
}

function adminListar(string $tipo, ?int $limite = null, int $offset = 0, array $filtros = []): array
{
    if ($tipo === 'curso') return adminListarCursos($limite, $offset, $filtros);
    if ($tipo === 'professor') return adminListarProfessores($limite, $offset, $filtros);
    return adminListarAlunos($limite, $offset, $filtros);
}

function adminContar(string $tipo, array $filtros = []): int
{
    if ($tipo === 'curso') return adminContarCursos($filtros);
    if ($tipo === 'professor') return adminContarProfessores($filtros);
    return adminContarAlunos($filtros);
}

function adminBuscarPorTipo(string $tipo, int $id): ?array
{
    if ($tipo === 'curso') return adminBuscarCurso($id);
    if ($tipo === 'professor') return adminBuscarProfessor($id);
    if ($tipo === 'aluno') return adminBuscarAluno($id);
    return null;
}

function adminExcluirPorTipo(string $tipo, int $id): void
{
    if ($tipo === 'curso') {
        adminExcluirCurso($id);
        return;
    }
    if ($tipo === 'professor') {
        adminExcluirProfessor($id);
        return;
    }
    if ($tipo === 'aluno') {
        adminExcluirAluno($id);
        return;
    }
    throw new InvalidArgumentException('Tipo de registro inválido.');
}

function adminExibir(): void
{
    if (!adminEstaAutenticado()) {
        header('Location: /?pagina=login');
        exit;
    }

    $tipo = (string) (filter_input(INPUT_GET, 'tipo', FILTER_UNSAFE_RAW) ?: '');
    $acao = (string) (filter_input(INPUT_GET, 'acao', FILTER_UNSAFE_RAW) ?: 'listar');
    $tipos = adminTipos();

    if ($tipo !== '' && !isset($tipos[$tipo])) {
        $tipo = '';
    }

    if ($tipo === '') {
        if ($acao === 'dashboard') {
            adminDashboard();
            return;
        }
        $titulo_pagina = 'Administração — Universidade das Artes';
        require __DIR__ . '/../view/administracao/inicio.php';
        return;
    }

    if ($acao === 'novo' || $acao === 'editar') {
        adminFormulario($tipo, $acao === 'editar');
        return;
    }

    if ($acao === 'salvar') {
        adminSalvar($tipo);
        return;
    }

    if ($acao === 'excluir') {
        adminExcluirPost($tipo);
        return;
    }

    $titulo_pagina = adminRotulo($tipo) . ' — Administração';

    $porPagina = ['curso'=>2,'professor'=>2,'aluno'=>10][$tipo] ?? 10;
    $pagina = max(1, (int) ($_GET['pag'] ?? 1));
    $texto = static function(string $campo): string { $v=filter_input(INPUT_GET,$campo,FILTER_UNSAFE_RAW); return is_string($v)?trim($v):''; };
    $filtros=['busca'=>$texto('q'),'curso'=>0,'duracao'=>0,'status'=>'','situacao'=>'','ordem'=>''];
    $filtros['curso']=ctype_digit($texto('curso'))?(int)$texto('curso'):0;
    $filtros['duracao']=ctype_digit($texto('duracao'))?(int)$texto('duracao'):0;
    $filtros['status']=in_array($texto('estado'),['ativo','inativo'],true)?$texto('estado'):'';
    $filtros['situacao']=in_array($texto('situacao'),['cursando','formado','evadido','trancado'],true)?$texto('situacao'):'';
    $ordens=['curso'=>['nome_az'=>['rotulo'=>'Nome A-Z'],'nome_za'=>['rotulo'=>'Nome Z-A'],'mensalidade_asc'=>['rotulo'=>'Menor mensalidade'],'mensalidade_desc'=>['rotulo'=>'Maior mensalidade']], 'professor'=>['nome_az'=>['rotulo'=>'Nome A-Z'],'nome_za'=>['rotulo'=>'Nome Z-A'],'essencia_desc'=>['rotulo'=>'Maior essência'],'nascimento_recente'=>['rotulo'=>'Nascimento mais recente'],'nascimento_antigo'=>['rotulo'=>'Nascimento mais antigo']], 'aluno'=>['id_desc'=>['rotulo'=>'Mais recentes'],'nome_az'=>['rotulo'=>'Nome A-Z'],'nome_za'=>['rotulo'=>'Nome Z-A'],'ingresso_recente'=>['rotulo'=>'Ingresso mais recente'],'ingresso_antigo'=>['rotulo'=>'Ingresso mais antigo']]][$tipo];
    $filtros['ordem']=isset($ordens[$texto('ordem')])?$texto('ordem'):array_key_first($ordens);
    $parametrosUrl=['tipo'=>$tipo]; if($filtros['busca']!=='')$parametrosUrl['q']=$filtros['busca']; if($filtros['curso'])$parametrosUrl['curso']=$filtros['curso']; if($filtros['duracao'])$parametrosUrl['duracao']=$filtros['duracao']; if($filtros['status']!=='')$parametrosUrl['estado']=$filtros['status']; if($filtros['situacao']!=='')$parametrosUrl['situacao']=$filtros['situacao']; if($filtros['ordem']!=='')$parametrosUrl['ordem']=$filtros['ordem'];
    try { $totalRegistros=adminContar($tipo,$filtros); $totalPaginas=(int)ceil($totalRegistros/$porPagina); if($totalPaginas>0)$pagina=min($pagina,$totalPaginas); $offset=($pagina-1)*$porPagina; $registros=adminListar($tipo,$porPagina,$offset,$filtros); $erro=null; } catch(PDOException $e){ error_log($e->getMessage()); $registros=[];$totalRegistros=0;$totalPaginas=0;$erro='O banco de dados está desatualizado. Execute database/schema.sql e database/dados.sql.'; }
    $cursosFiltro=adminListarCursos(); $duracoesFiltro=[1,2,3,4,5,6,7,8,9,10,11,12];
    $mensagem=filter_input(INPUT_GET,'mensagem',FILTER_UNSAFE_RAW)?:null; $tipo_mensagem=filter_input(INPUT_GET,'status',FILTER_UNSAFE_RAW)?:'sucesso';
    require __DIR__ . '/../view/administracao/listar.php';
}

function adminDashboard(): void
{
    $titulo_pagina = 'Dashboard — Administração';

    try {
        $dashboard = adminDadosDashboard();
        $resumo = $dashboard['resumo'];
        $cursos = $dashboard['cursos'];
        $processoPorAno = $dashboard['processo_por_ano'];
        $situacoes = $dashboard['situacoes'];
        $bolsas = $dashboard['bolsas'];
    } catch (PDOException $e) {
        error_log($e->getMessage());
        $erro = 'Não foi possível carregar os indicadores agora.';
        $resumo = [];
        $cursos = [];
        $processoPorAno = [];
        $situacoes = [];
        $bolsas = [];
    }

    require __DIR__ . '/../view/administracao/dashboard.php';
}

function adminFormulario(string $tipo, bool $editar): void
{
    $idBruto = filter_input(INPUT_GET, 'id', FILTER_UNSAFE_RAW);
    $id = is_string($idBruto) && preg_match('/^[0-9]+$/D', trim($idBruto)) ? (int) trim($idBruto) : null;
    $registro = ($editar && $id !== null && $id > 0) ? adminBuscarPorTipo($tipo, $id) : null;
    $erros = [];

    if ($editar && (!$id || !$registro)) {
        http_response_code(404);
        $erro = 'Identificador inválido ou registro não encontrado.';
    }

    $cursos = adminListarCursos();
    $titulo_pagina = ($editar ? 'Editar ' : 'Cadastrar ') . adminRotuloSingular($tipo) . ' — Administração';
    require __DIR__ . '/../view/administracao/formulario.php';
}

function adminSalvar(string $tipo): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        exit('Método não permitido.');
    }

    if (!adminValidarTokenCsrf(filter_input(INPUT_POST, 'csrf_token', FILTER_UNSAFE_RAW))) {
        http_response_code(403);
        exit('Formulário expirado ou inválido. Recarregue a página e tente novamente.');
    }

    $dados = adminDadosPost($tipo);
    $erros = adminValidar($tipo, $dados);
    $id = adminPostInteiro('id');

    if ($id !== null && $id < 1) $erros[] = 'Identificador de registro inválido.';
    if ($id !== null && !adminBuscarPorTipo($tipo, $id)) $erros[] = 'O registro que você tentou editar não existe mais.';
    if ($tipo === 'professor' && $dados['email'] !== '' && adminProfessorEmailExiste($dados['email'], $id)) {
        $erros[] = 'Já existe um professor cadastrado com este e-mail.';
    }

    if ($erros) {
        $registro = $dados;
        $registro['id'] = $id ?: null;
        $cursos = adminListarCursos();
        $titulo_pagina = ($id ? 'Editar ' : 'Cadastrar ') . adminRotuloSingular($tipo) . ' — Administração';
        require __DIR__ . '/../view/administracao/formulario.php';
        return;
    }

    try {
        if ($tipo === 'curso') $id ? adminAtualizarCurso($id, $dados) : adminCadastrarCurso($dados);
        if ($tipo === 'professor') $id ? adminAtualizarProfessor($id, $dados) : adminCadastrarProfessor($dados);
        if ($tipo === 'aluno') $id ? adminAtualizarAluno($id, $dados) : adminCadastrarAluno($dados);

        adminRedirecionar($tipo, 'Registro salvo com sucesso.', 'sucesso');
    } catch (PDOException $e) {
        error_log($e->getMessage());
        $registro = $dados;
        $registro['id'] = $id ?: null;
        $cursos = adminListarCursos();
        $erroBanco = $e->getMessage();
        if (str_contains($erroBanco, 'Unknown column') && (str_contains($erroBanco, 'titulo') || str_contains($erroBanco, 'realizacoes'))) {
            $mensagemBanco = 'O banco está desatualizado para professores. Execute database/migracao_atualizacao.sql no MySQL/XAMPP e tente novamente.';
        } elseif (str_contains($erroBanco, 'Duplicate entry') && str_contains($erroBanco, 'email')) {
            $mensagemBanco = 'Já existe um professor cadastrado com este e-mail.';
        } elseif (str_contains($erroBanco, 'Cannot add or update a child row')) {
            $mensagemBanco = 'O curso selecionado não existe mais. Atualize a página e escolha outro curso.';
        } elseif (str_contains($erroBanco, 'Data too long') || str_contains($erroBanco, 'Out of range')) {
            $mensagemBanco = 'Um dos valores excede o limite permitido pelo banco. Revise os campos e tente novamente.';
        } else {
            $mensagemBanco = 'Não foi possível salvar. Verifique a conexão com o banco e os dados informados.';
        }
        $erros = [$mensagemBanco];
        $titulo_pagina = ($id ? 'Editar ' : 'Cadastrar ') . adminRotuloSingular($tipo) . ' — Administração';
        require __DIR__ . '/../view/administracao/formulario.php';
    }
}

function adminExcluirPost(string $tipo): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        exit('Método não permitido.');
    }

    if (!adminValidarTokenCsrf(filter_input(INPUT_POST, 'csrf_token', FILTER_UNSAFE_RAW))) {
        adminRedirecionar($tipo, 'Formulário expirado ou inválido. Recarregue a página e tente novamente.', 'erro');
    }

    $id = adminPostInteiro('id');
    if ($id === null || $id < 1) {
        adminRedirecionar($tipo, 'Identificador inválido.', 'erro');
    }

    try {
        adminExcluirPorTipo($tipo, $id);
        adminRedirecionar($tipo, 'Registro excluído com sucesso.', 'sucesso');
    } catch (RuntimeException $e) {
        adminRedirecionar($tipo, $e->getMessage(), 'erro');
    } catch (PDOException $e) {
        error_log($e->getMessage());
        $mensagem = ((int) ($e->errorInfo[1] ?? 0) === 1451)
            ? 'Não é possível excluir: existem registros relacionados a este item.'
            : 'Não foi possível excluir o registro.';
        adminRedirecionar($tipo, $mensagem, 'erro');
    }
}

function adminRedirecionar(string $tipo, string $mensagem, string $status): never
{
    header('Location: /?pagina=administracao&tipo=' . rawurlencode($tipo)
        . '&mensagem=' . rawurlencode($mensagem)
        . '&status=' . rawurlencode($status));
    exit;
}
