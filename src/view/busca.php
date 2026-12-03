<?php require __DIR__ . '/partials/cabecalho.php'; ?>

<section class="tema pagina-intro busca-intro">
    <p class="sobretitulo">Explorar</p>
    <h1>Encontre sua próxima inspiração</h1>
    <p>Pesquise cursos, mestres, técnicas e áreas de criação da Universidade das Artes.</p>
</section>

<section class="cursos busca-resultados">
    <?php if ($termo === ''): ?>
        <p>Digite uma palavra no campo de busca acima para explorar os conteúdos.</p>
    <?php elseif ($erro): ?>
        <p class="alerta alerta-erro" role="alert"><?= caracter_string($erro) ?></p>
    <?php elseif (empty($resultados)): ?>
        <p>Nenhum resultado para “<?= caracter_string($termo) ?>”. Tente outro termo, como música, teatro, pintura ou dança.</p>
    <?php else: ?>
        <p class="busca-contagem"><?= count($resultados) ?> resultado(s) para <strong>“<?= caracter_string($termo) ?>”</strong></p>
        <div class="busca-grade">
            <?php foreach ($resultados as $resultado): ?>
                <?php
                    $ehProfessor = $resultado['tipo'] === 'professor';
                    $ehPagina = $resultado['tipo'] === 'pagina';
                    $destino = $ehPagina
                        ? $resultado['url']
                        : ($ehProfessor
                            ? '/?pagina=professores#professor-' . (int) $resultado['id']
                            : '/?pagina=cursos#curso-' . (int) $resultado['id']);
                    $rotulo = $ehPagina ? 'Página' : ($ehProfessor ? 'Mestre' : 'Curso');
                ?>
                <article class="busca-card">
                    <img src="<?= caracter_string($resultado['imagem'] ?: '/assets/img/logo.webp') ?>" alt="Imagem de <?= caracter_string($resultado['titulo']) ?>" loading="lazy">
                    <div>
                        <p class="sobretitulo"><?= $rotulo ?></p>
                        <h2><?= caracter_string($resultado['titulo']) ?></h2>
                        <p><?= caracter_string($resultado['descricao']) ?></p>
                        <a href="<?= caracter_string($destino) ?>"><?= $ehPagina ? 'Acessar página' : 'Ver ' . strtolower($rotulo) ?> &rarr;</a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>

<?php require __DIR__ . '/partials/rodape.php'; ?>
