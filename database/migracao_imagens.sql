-- Adiciona caminhos de imagem sem apagar registros existentes.
-- Execute uma única vez no banco universidade_das_artes.
ALTER TABLE cursos ADD COLUMN imagem VARCHAR(255) NOT NULL DEFAULT '/assets/img/logo.webp';
ALTER TABLE professores ADD COLUMN imagem VARCHAR(255) NOT NULL DEFAULT '/assets/img/logo.webp';

UPDATE cursos SET imagem = CASE nome
    WHEN 'Artes Visuais' THEN '/assets/img/artes-visuais.webp'
    WHEN 'Música' THEN '/assets/img/musica.webp'
    WHEN 'Teatro' THEN '/assets/img/teatro.webp'
    WHEN 'Design Gráfico' THEN '/assets/img/design-grafico.webp'
    WHEN 'Cinema e Audiovisual' THEN '/assets/img/cinema-audiovisual.webp'
    WHEN 'Dança' THEN '/assets/img/danca.webp'
    ELSE imagem END;

UPDATE professores SET imagem = CASE nome
    WHEN 'Alfred Hitchcock' THEN '/assets/img/professores/alfred-hitchcock.webp'
    WHEN 'Charlie Chaplin' THEN '/assets/img/professores/charlie-chaplin.webp'
    WHEN 'Constantin Stanislavski' THEN '/assets/img/professores/constantin-stanislavski.webp'
    WHEN 'Frida Kahlo' THEN '/assets/img/professores/frida-kahlo.webp'
    WHEN 'Heitor Villa-Lobos' THEN '/assets/img/professores/heitor-villa-lobos.webp'
    WHEN 'Isadora Duncan' THEN '/assets/img/professores/isadora-duncan.webp'
    WHEN 'Johannes Gutenberg' THEN '/assets/img/professores/johannes-gutenberg.webp'
    WHEN 'Leonardo da Vinci' THEN '/assets/img/professores/leonardo-da-vinci.webp'
    WHEN 'Paul Rand' THEN '/assets/img/professores/paul-rand.webp'
    WHEN 'Vaslav Nijinsky' THEN '/assets/img/professores/vaslav-nijinsky.webp'
    WHEN 'William Shakespeare' THEN '/assets/img/professores/william-shakespeare.jpg'
    WHEN 'Wolfgang Amadeus Mozart' THEN '/assets/img/professores/wolfgang-amadeus-mozart.jpg'
    ELSE imagem END;
