<?php

require_once __DIR__ . '/../config/conexao.php';

function exibirProfessores(): void
{
    $titulo_pagina = 'Professores — Universidade das Artes';
    $professores = [];
    $erro = null;
    $imagensCursos = [
        'Artes Visuais' => '/assets/img/artes-visuais.webp',
        'Música' => '/assets/img/musica.webp',
        'Teatro' => '/assets/img/teatro.webp',
        'Design Gráfico' => '/assets/img/design-grafico.webp',
        'Cinema e Audiovisual' => '/assets/img/cinema-audiovisual.webp',
        'Dança' => '/assets/img/danca.webp',
    ];

    // A listagem usa somente paginação; não há rolagem interna entre os mestres.
    // O parâmetro é "pag" porque "pagina" é o roteador.
    $porPagina = 2;
    $pagina = max(1, (int) ($_GET['pag'] ?? 1));
    $totalPaginas = 0;
    $offset = 0;

    try {
        $totalRegistros = (int) conectar()->query("SELECT COUNT(*) FROM professores p INNER JOIN cursos c ON c.id = p.curso_id WHERE p.status = 'ativo'")->fetchColumn();
        $totalPaginas = (int) ceil($totalRegistros / $porPagina);
        if ($totalPaginas > 0) {
            $pagina = min($pagina, $totalPaginas);
        }
        $offset = ($pagina - 1) * $porPagina;

        $sql = "SELECT p.id, p.nome, p.email, p.status, p.ano_nascimento,
                       p.ano_falecimento, p.tecnica_primordial, p.titulo, p.realizacoes,
                       p.essencia_extraida, p.imagem, c.nome AS curso_nome
                  FROM professores p
                  INNER JOIN cursos c ON c.id = p.curso_id
                 WHERE p.status = 'ativo'
                 ORDER BY p.nome";
        $professores = listaPaginada($sql, $porPagina, $offset);
    } catch (PDOException $e) {
        // Permite que uma instalação existente continue funcionando antes da
        // aplicação da migração que adiciona titulo e realizacoes.
        try {
            $sqlLegado = "SELECT p.id, p.nome, p.email, p.status, p.ano_nascimento,
                                 p.ano_falecimento, p.tecnica_primordial,
                                 p.essencia_extraida, p.imagem, c.nome AS curso_nome
                            FROM professores p
                            INNER JOIN cursos c ON c.id = p.curso_id
                           WHERE p.status = 'ativo'
                           ORDER BY p.nome";
            $professores = listaPaginada($sqlLegado, $porPagina, $offset);
            foreach ($professores as &$professor) {
                $informacoes = informacoesHistoricasProfessor($professor['nome']);
                $professor['titulo'] = $informacoes['titulo'];
                $professor['realizacoes'] = $informacoes['realizacoes'];
            }
            unset($professor);
        } catch (PDOException $erroBanco) {
            error_log($erroBanco->getMessage());
            $erro = 'Não foi possível chamar os mestres à sala agora. Tente novamente em instantes.';
        }
    }

    require __DIR__ . '/../view/professores.php';
}

function informacoesHistoricasProfessor(string $nome): array
{
    $dados = [
        'Leonardo da Vinci' => ['titulo' => 'Pintor, inventor e mestre do Alto Renascimento', 'realizacoes' => 'Pintou Mona Lisa e A Última Ceia; estudou anatomia, engenharia e perspectiva.'],
        'Frida Kahlo' => ['titulo' => 'Pintora mexicana reconhecida por autorretratos autobiográficos', 'realizacoes' => 'Produziu autorretratos de forte dimensão simbólica e tornou-se referência da arte mexicana.'],
        'Wolfgang Amadeus Mozart' => ['titulo' => 'Compositor austríaco e um dos maiores nomes do Classicismo', 'realizacoes' => 'Compôs óperas, sinfonias e concertos, incluindo A Flauta Mágica e Don Giovanni.'],
        'Heitor Villa-Lobos' => ['titulo' => 'Compositor brasileiro de música de concerto', 'realizacoes' => 'Compôs as Bachianas Brasileiras e incorporou ritmos brasileiros à música de concerto.'],
        'William Shakespeare' => ['titulo' => 'Dramaturgo e poeta inglês', 'realizacoes' => 'Escreveu Hamlet, Macbeth e Othello, influenciando o teatro ocidental.'],
        'Constantin Stanislavski' => ['titulo' => 'Ator e diretor russo', 'realizacoes' => 'Sistematizou práticas de atuação que influenciaram escolas de teatro em todo o mundo.'],
        'Johannes Gutenberg' => ['titulo' => 'Inventor associado à prensa de tipos móveis', 'realizacoes' => 'Sua prensa ampliou a circulação de livros e transformou a comunicação escrita.'],
        'Paul Rand' => ['titulo' => 'Designer norte-americano', 'realizacoes' => 'Desenvolveu logotipos para IBM, ABC e UPS e consolidou o design corporativo moderno.'],
        'Charlie Chaplin' => ['titulo' => 'Ator, diretor e roteirista', 'realizacoes' => 'Criou Carlitos e dirigiu O Vagabundo, Luzes da Cidade e Tempos Modernos.'],
        'Alfred Hitchcock' => ['titulo' => 'Diretor britânico, referência do suspense', 'realizacoes' => 'Dirigiu Um Corpo que Cai, Janela Indiscreta, Psicose e Os Pássaros.'],
        'Isadora Duncan' => ['titulo' => 'Pioneira da dança moderna', 'realizacoes' => 'Rompeu com convenções do balé clássico e abriu caminho para a dança moderna.'],
        'Vaslav Nijinsky' => ['titulo' => 'Bailarino e coreógrafo', 'realizacoes' => 'Coreografou A Sagração da Primavera e revolucionou o balé do século XX.'],
    ];
    return $dados[$nome] ?? ['titulo' => '', 'realizacoes' => 'Informações históricas em atualização.'];
}
