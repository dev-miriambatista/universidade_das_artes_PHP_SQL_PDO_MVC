<?php require __DIR__ . '/partials/cabecalho.php'; ?>

<section class="tema pagina-intro pagina-intro-listagem">
    <p class="sobretitulo">Os mestres</p>
    <h1>Mestres que voltaram para ensinar</h1>
    <p>Cada professor da Universidade das Artes foi, em vida, a personificação da sua arte. Hoje, a inteligência artificial os traz de volta como presenças holográficas, para ensinar em sala, ao vivo, o que só eles sabiam fazer. Conheça os mestres que conduzem nossos ateliês.</p>
</section>

<section class="cursos professores-secao">
    <?php if ($erro): ?>
        <p class="alerta alerta-erro"><?= caracter_string($erro) ?></p>
    <?php else: ?>
        <div class="professores-grid">
            <?php foreach ($professores as $professor): ?>
                <?php $imagem = $professor['imagem'] ?: imagem_professor($professor['nome']); ?>
                <article class="professor-card" id="professor-<?= (int) $professor['id'] ?>">
                    <img src="<?= caracter_string($imagem) ?>" alt="Retrato de <?= caracter_string($professor['nome']) ?>" loading="lazy">
                    <div class="professor-conteudo">
                        <p class="professor-curso"><?= caracter_string($professor['curso_nome']) ?></p>
                        <h2><?= caracter_string($professor['nome']) ?></h2>
                        <?php if (!empty($professor['titulo'])): ?><p><strong><?= caracter_string($professor['titulo']) ?></strong></p><?php endif; ?>
                        <p class="professor-trajetoria"><?= (int) $professor['ano_nascimento'] ?> — <?= (int) $professor['ano_falecimento'] ?></p>
                        <p><strong>Técnica primordial:</strong> <?= caracter_string($professor['tecnica_primordial']) ?></p>
                        <p><strong>Realizações:</strong> <?= caracter_string($professor['realizacoes']) ?></p>
                        <p><strong>Essência extraída:</strong> <?= (int) $professor['essencia_extraida'] ?>%</p>
                        <p class="professor-depoimento">Em sala, o mestre reaparece em holograma e ensina a própria arte de forma pessoal, ao lado de cada aluno.</p>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <?php
        $paginaAtual = $pagina ?? 1;
        $paginaBase = 'professores';
        require __DIR__ . '/partials/paginacao.php';
    ?>
</section>

<?php require __DIR__ . '/partials/rodape.php'; ?>
