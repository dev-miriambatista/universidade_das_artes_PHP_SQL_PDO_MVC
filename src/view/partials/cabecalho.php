<?php
$universidade = 'Universidade das Artes';
$menu = [
        ['rotulo' => 'Sobre',       'url' => '/?pagina=sobre'],
        ['rotulo' => 'Cursos',      'url' => '/?pagina=cursos'],
        ['rotulo' => 'Professores', 'url' => '/?pagina=professores'],
        ['rotulo' => 'Admissão',    'url' => '/?pagina=admissao'],
        ['rotulo' => 'Contato',     'url' => '/?pagina=contato'],
        ['rotulo' => 'Administração', 'url' => '/?pagina=administracao'],
];
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" href="/favicon.ico" sizes="any">
    <link rel="icon" type="image/png" sizes="32x32" href="/assets/img/logo-favicon-32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="/assets/img/logo-favicon-16.png">
    <link rel="apple-touch-icon" sizes="180x180" href="/assets/img/apple-touch-icon.png">
    <meta name="theme-color" content="#1c2350">
    <meta property="og:image" content="/assets/img/logo-app-512.png">
    <title><?= caracter_string($titulo_pagina ?? $universidade) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,400;12..96,600;12..96,800&family=Caveat:wght@500;600;700&family=Cormorant+Garamond:ital,wght@0,500;0,600;1,500;1,600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>

<header class="topo">
    <a class="marca" href="/">
        <img src="/assets/img/logo-cabecalho-96.png" alt="" width="40" height="40">
        <?= caracter_string($universidade) ?>
    </a>
    <nav aria-label="Principal">
        <ul>
            <?php foreach ($menu as $item): ?>
                <li><a href="<?= caracter_string($item['url']) ?>"><?= caracter_string($item['rotulo']) ?></a></li>
            <?php endforeach; ?>
        </ul>
    </nav>
    <form class="busca-global" method="get" action="/" role="search">
        <input type="hidden" name="pagina" value="busca">
        <label class="visualmente-oculto" for="busca-global">Buscar cursos, mestres e conteúdos</label>
        <input id="busca-global" type="search" name="q" maxlength="100" placeholder="Buscar cursos, mestres, arte..." value="<?= caracter_string(is_string($_GET['q'] ?? null) ? $_GET['q'] : '') ?>">
        <button type="submit" aria-label="Buscar">Buscar</button>
    </form>
</header>

<main>
