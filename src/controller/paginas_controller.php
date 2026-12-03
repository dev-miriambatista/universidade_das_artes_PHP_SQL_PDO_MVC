<?php

require_once __DIR__ . '/../config/autenticacao.php';
require_once __DIR__ . '/../model/entity/curso.php';
require_once __DIR__ . '/../model/entity/interessado.php';
require_once __DIR__ . '/../service/email.php';

function exibirInicio(): void
{
    $universidade = 'Universidade das Artes';
    $slogan       = 'A arte de ontem, ensinada hoje.';
    $tema         = [
        'titulo'    => 'Os mestres voltam à sala',
        'descricao' => 'Os grandes mestres da arte retornam como presenças holográficas, conduzidas por inteligência artificial, para ensinar a própria arte de forma pessoal. Em 2027, o tema do ano é o encontro entre o gesto feito à mão e a luz que o traz de volta.',
    ];

    $cursos = [
        ['nome' => 'Artes Visuais',        'imagem' => '/assets/img/artes-visuais.webp',      'duracao' => '8 semestres', 'resumo' => 'Pintura, escultura e gravura aprendidas ao lado de mestres que reaparecem no ateliê.'],
        ['nome' => 'Música',               'imagem' => '/assets/img/musica.webp',             'duracao' => '8 semestres', 'resumo' => 'Instrumento, composição e produção com mestres que conduzem a aula em presença de luz.'],
        ['nome' => 'Teatro',               'imagem' => '/assets/img/teatro.webp',             'duracao' => '8 semestres', 'resumo' => 'Atuação, direção e dramaturgia com mestres que sobem ao palco ao seu lado.'],
        ['nome' => 'Design Gráfico',       'imagem' => '/assets/img/design-grafico.webp',     'duracao' => '6 semestres', 'resumo' => 'Identidade visual, tipografia e design editorial guiados por quem moldou o ofício.'],
        ['nome' => 'Cinema e Audiovisual', 'imagem' => '/assets/img/cinema-audiovisual.webp', 'duracao' => '6 semestres', 'resumo' => 'Roteiro, direção, fotografia e montagem com a presença de quem inventou a linguagem do cinema.'],
        ['nome' => 'Dança',                'imagem' => '/assets/img/danca.webp',              'duracao' => '6 semestres', 'resumo' => 'Técnica, criação coreográfica e estudos do corpo, com mestres que dançam diante de você.'],
    ];

    $diferenciais = [
        ['titulo' => 'Mestres holográficos', 'texto' => 'Grandes artistas do passado, recriados por inteligência artificial, presentes em sala para ensinar a própria arte.'],
        ['titulo' => 'Ateliês abertos',      'texto' => 'Espaços de criação abertos também fora do horário de aula, onde a prática continua.'],
        ['titulo' => 'Mostra anual',         'texto' => 'Todo aluno apresenta um trabalho em exposição, palco ou tela, diante do público e dos mestres.'],
        ['titulo' => 'Turmas pequenas',      'texto' => 'No máximo 25 alunos por turma, para que cada mestre alcance cada olhar.'],
    ];

    $titulo_pagina = $universidade . ' — ' . $slogan;
    require __DIR__ . '/../view/inicio.php';
}

function exibirSobre(): void
{
    $titulo_pagina = 'Sobre — Universidade das Artes';
    require __DIR__ . '/../view/sobre.php';
}

function exibirAdmissao(): void
{
    $titulo_pagina='Admissão — Universidade das Artes'; $nome='';$email='';$curso_interesse='';$mensagem_formulario='';$erros_formulario=[];$cursos_admissao=[];
    try { foreach(adminListarCursos() as $c) $cursos_admissao[(int)$c['id']]=$c['nome']; } catch(PDOException $e){ error_log($e->getMessage()); $erros_formulario[]='Não foi possível carregar a lista de cursos agora.'; }
    if($_SERVER['REQUEST_METHOD']==='POST'){
        $nome=trim((string)(filter_input(INPUT_POST,'nome',FILTER_UNSAFE_RAW)?:''));$email=trim((string)(filter_input(INPUT_POST,'email',FILTER_UNSAFE_RAW)?:''));$curso_interesse=trim((string)(filter_input(INPUT_POST,'curso_interesse',FILTER_UNSAFE_RAW)?:''));$cursoId=ctype_digit($curso_interesse)?(int)$curso_interesse:0;
        if(!adminValidarTokenCsrf(filter_input(INPUT_POST,'csrf_token',FILTER_UNSAFE_RAW)))$erros_formulario[]='Formulário expirado. Recarregue a página e tente novamente.'; if($nome===''||mb_strlen($nome)>120)$erros_formulario[]='Informe seu nome completo com até 120 caracteres.'; if(!filter_var($email,FILTER_VALIDATE_EMAIL)||mb_strlen($email)>120)$erros_formulario[]='Informe um e-mail válido com até 120 caracteres.'; if(!isset($cursos_admissao[$cursoId]))$erros_formulario[]='Escolha um curso válido na lista disponível.';
        if(!$erros_formulario)try{if(interessadoJaCadastrado($email,$cursoId))$erros_formulario[]='Este e-mail já está inscrito neste curso.';else{cadastrarInteressado($nome,$email,$cursoId);$enviado=enviarEmailAdmissao($nome,$email,$cursos_admissao[$cursoId]);$mensagem_formulario=$enviado?'Cadastro recebido! Enviamos a confirmação e o guia do vestibular para seu e-mail.':'Cadastro recebido, mas não conseguimos enviar a confirmação agora. Verifique se o e-mail está correto ou entre em contato com a secretaria.';$nome=$email=$curso_interesse='';}}catch(PDOException $e){error_log($e->getMessage());$erros_formulario[]='Não foi possível registrar sua inscrição agora.';}
    }
    require __DIR__ . '/../view/admissao.php';
}

function exibirContato(): void
{
    $titulo_pagina = 'Contato — Universidade das Artes';
    require __DIR__ . '/../view/contato.php';
}

function exibirNaoEncontrado(): void
{
    $titulo_pagina = 'Página não encontrada — Universidade das Artes';
    require __DIR__ . '/../view/nao_encontrado.php';
}
