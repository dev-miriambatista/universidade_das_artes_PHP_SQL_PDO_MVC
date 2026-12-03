<?php

require_once __DIR__ . '/../config/conexao.php';

function exibirBusca(): void
{
    $titulo_pagina = 'Busca — Universidade das Artes';
    $entradaBusca = filter_input(INPUT_GET, 'q', FILTER_UNSAFE_RAW);
    $termo = trim(is_string($entradaBusca) ? $entradaBusca : '');
    $resultados = [];
    $erro = null;

    if ($termo !== '') {
        $termo = mb_substr($termo, 0, 100);
        $like = '%' . $termo . '%';
        $sql = "
            SELECT 'curso' AS tipo, c.id, c.nome AS titulo,
                   c.grade AS descricao, c.imagem
              FROM cursos c
             WHERE c.nome LIKE :curso_nome OR c.grade LIKE :curso_grade
            UNION ALL
            SELECT 'professor' AS tipo, p.id, p.nome AS titulo,
                   CONCAT(p.tecnica_primordial, ' · ', c.nome) AS descricao,
                   p.imagem
              FROM professores p
              INNER JOIN cursos c ON c.id = p.curso_id
             WHERE p.status = 'ativo'
               AND (p.nome LIKE :professor_nome
                    OR p.email LIKE :professor_email
                    OR p.tecnica_primordial LIKE :professor_tecnica
                    OR c.nome LIKE :professor_curso)
             ORDER BY titulo
             LIMIT 50
        ";

        try {
            $stmt = conectar()->prepare($sql);
            foreach ([':curso_nome', ':curso_grade', ':professor_nome', ':professor_email', ':professor_tecnica', ':professor_curso'] as $parametro) {
                $stmt->bindValue($parametro, $like, PDO::PARAM_STR);
            }
            $stmt->execute();
            $resultados = $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log($e->getMessage());
            $erro = 'Não foi possível fazer a busca agora. Verifique a conexão com o banco e tente novamente.';
        }

        $paginasPublicas = [
            [
                'titulo' => 'Universidade das Artes',
                'descricao' => 'Conheça nossa identidade, o tema do ano, os cursos e os mestres holográficos.',
                'imagem' => '/assets/img/logo.webp',
                'url' => '/',
                'indice' => 'universidade artes identidade tema mestres holograma holográfico inteligência artificial criação ateliês cursos professores diferenciais mostra turmas arte',
            ],
            [
                'titulo' => 'Sobre a Universidade',
                'descricao' => 'Nossa história, missão, visão e valores: a arte de ontem com a tecnologia de hoje.',
                'imagem' => '/assets/img/logo.webp',
                'url' => '/?pagina=sobre',
                'indice' => 'sobre história missão visão valores estrutura tradição tecnologia holograma holográfico inteligência artificial mestres essência legado educação artística rigor encontro presença aula',
            ],
            [
                'titulo' => 'Admissão',
                'descricao' => 'Informações sobre ingresso, vestibular e o caminho até os mestres.',
                'imagem' => '/assets/img/logo.webp',
                'url' => '/?pagina=admissao',
                'indice' => 'admissão ingresso inscrição vestibular processo seletivo inscrição formulário curso',
            ],
            [
                'titulo' => 'Contato',
                'descricao' => 'Visite os ateliês, assista a uma aula holográfica e fale com a Universidade das Artes.',
                'imagem' => '/assets/img/logo.webp',
                'url' => '/?pagina=contato',
                'indice' => 'contato fale conosco endereço mensagem comunicação dúvidas visita aula holográfica mestres',
            ],
        ];
        foreach ($paginasPublicas as $paginaPublica) {
            if (mb_stripos($paginaPublica['indice'] . ' ' . $paginaPublica['descricao'], $termo) !== false) {
                $resultados[] = [
                    'tipo' => 'pagina',
                    'id' => 0,
                    'titulo' => $paginaPublica['titulo'],
                    'descricao' => $paginaPublica['descricao'],
                    'imagem' => $paginaPublica['imagem'],
                    'url' => $paginaPublica['url'],
                ];
            }
        }
    }

    require __DIR__ . '/../view/busca.php';
}
