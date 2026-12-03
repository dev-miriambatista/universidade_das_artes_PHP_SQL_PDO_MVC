<?php require __DIR__ . '/partials/cabecalho.php'; ?>

    <section class="hero">
        <div class="hero-texto">
            <h1><?= caracter_string($universidade) ?></h1>
            <p class="slogan"><?= caracter_string($slogan) ?></p>
            <a class="botao" href="/?pagina=admissao">Quero aprender com os mestres</a>
        </div>
        <img class="hero-logo" src="/assets/img/logo-marca.png" alt="Logotipo da <?= caracter_string($universidade) ?>: vitral com símbolos de teatro, artes visuais, música, design, cinema e dança" width="640" height="640">
    </section>

    <section class="tema">
        <h2>Tema do ano: <?= caracter_string($tema['titulo']) ?></h2>
        <p><?= caracter_string($tema['descricao']) ?></p>
    </section>

    <section class="cursos">
        <h2>Principais cursos</h2>
        <ul class="lista-cursos">
            <?php foreach ($cursos as $curso): ?>
                <li>
                    <img src="<?= caracter_string($curso['imagem']) ?>" alt="Imagem do curso de <?= caracter_string($curso['nome']) ?>" loading="lazy">
                    <h3><?= caracter_string($curso['nome']) ?></h3>
                    <p><?= caracter_string($curso['resumo']) ?></p>
                    <small><?= caracter_string($curso['duracao']) ?></small>
                </li>
            <?php endforeach; ?>
        </ul>
        <p><a class="botao botao-secundario" href="/?pagina=cursos">Ver todos os cursos</a></p>
    </section>

    <section class="diferenciais">
        <h2>Por que a <?= caracter_string($universidade) ?></h2>
        <dl>
            <?php foreach ($diferenciais as $d): ?>
                <div>
                    <dt><?= caracter_string($d['titulo']) ?></dt>
                    <dd><?= caracter_string($d['texto']) ?></dd>
                </div>
            <?php endforeach; ?>
        </dl>
    </section>

<?php require __DIR__ . '/partials/rodape.php'; ?>
