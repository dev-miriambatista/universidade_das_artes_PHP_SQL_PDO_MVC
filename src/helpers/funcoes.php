<?php
function caracter_string(string $texto): string
{
    return htmlspecialchars($texto, ENT_QUOTES, 'UTF-8');
}

function imagem_professor(string $nome): string
{
    static $imagens = [
        'Alfred Hitchcock' => 'alfred-hitchcock.webp',
        'Charlie Chaplin' => 'charlie-chaplin.webp',
        'Constantin Stanislavski' => 'constantin-stanislavski.webp',
        'Frida Kahlo' => 'frida-kahlo.webp',
        'Heitor Villa-Lobos' => 'heitor-villa-lobos.webp',
        'Isadora Duncan' => 'isadora-duncan.webp',
        'Johannes Gutenberg' => 'johannes-gutenberg.webp',
        'Leonardo da Vinci' => 'leonardo-da-vinci.webp',
        'Paul Rand' => 'paul-rand.webp',
        'Vaslav Nijinsky' => 'vaslav-nijinsky.webp',
        'William Shakespeare' => 'william-shakespeare.jpg',
        'Wolfgang Amadeus Mozart' => 'wolfgang-amadeus-mozart.jpg',
    ];

    $arquivo = $imagens[$nome] ?? null;
    return $arquivo !== null
        ? '/assets/img/professores/' . $arquivo
        : '/assets/img/logo.webp';
}

function imagem_curso(string $nome): string
{
    static $imagens = [
        'Artes Visuais' => '/assets/img/artes-visuais.webp',
        'Música' => '/assets/img/musica.webp',
        'Teatro' => '/assets/img/teatro.webp',
        'Design Gráfico' => '/assets/img/design-grafico.webp',
        'Cinema e Audiovisual' => '/assets/img/cinema-audiovisual.webp',
        'Dança' => '/assets/img/danca.webp',
    ];

    return $imagens[$nome] ?? '/assets/img/logo.webp';
}


/** Escapa curingas digitados pelo usuário antes de formar o parâmetro LIKE. */
function termo_like(string $termo): string
{
    return '%' . addcslashes($termo, '%_\\') . '%';
}
