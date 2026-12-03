<?php require __DIR__ . '/../partials/cabecalho.php'; ?>

<?php
$explicacoes = [
    'Artes Visuais' => 'Uma formação para investigar imagens, materiais e espaços ao lado de mestres que reaparecem no ateliê e mostram o gesto de perto. Pintura, desenho, escultura, gravura e instalação.',
    'Música' => 'Da prática instrumental à composição, o curso combina escuta, técnica e criação. Os mestres regem a aula em presença de luz e aproximam o estudante da performance e da produção musical.',
    'Teatro' => 'Uma jornada coletiva pelo corpo, pela voz e pela dramaturgia, com mestres que ocupam o palco ao lado da turma. As montagens semestrais transformam pesquisa de cena em experiência para o público.',
    'Design Gráfico' => 'Tipografia, identidade visual e design digital, orientados por quem moldou o ofício, para criar sistemas de comunicação relevantes, acessíveis e consistentes em diferentes meios.',
    'Cinema e Audiovisual' => 'Da ideia à tela, com a presença de quem inventou a linguagem do cinema: roteiro, direção, fotografia, som e montagem em projetos que atravessam documentário, ficção, vídeo-arte e novas mídias.',
    'Dança' => 'O corpo como pensamento e linguagem. Mestres que dançam em projeção diante da turma guiam a pesquisa de técnica, improvisação, composição coreográfica e das relações entre movimento e espaço.',
];
?>

<section class="tema pagina-intro pagina-intro-listagem">
    <p class="sobretitulo">Formação</p>
    <h1>Cursos para aprender a arte com quem a criou</h1>
    <p>Escolha um campo de investigação e estude ao lado dos mestres que o definiram, presentes em sala por holografia e inteligência artificial, com acompanhamento próximo e prática em ateliê.</p>
</section>

<section class="cursos cursos-detalhados">
    <?php if (!empty($mensagem)): ?><p class="alerta <?= $tipo_mensagem === 'erro' ? 'alerta-erro' : 'alerta-sucesso' ?>" role="status"><?= caracter_string($mensagem) ?></p><?php endif; ?>
    <?php if (!empty($erro)): ?>
        <p class="alerta alerta-erro"><?= caracter_string($erro) ?></p>
    <?php elseif (empty($cursos)): ?>
        <p>Nenhum curso cadastrado no momento.</p>
    <?php else: ?>
        <div class="lista-cursos-detalhada">
            <?php foreach ($cursos as $curso): ?>
                <article class="curso-detalhado" id="curso-<?= (int) $curso['id'] ?>">
                    <img src="<?= caracter_string(imagem_curso($curso['nome'])) ?>" alt="Imagem do curso de <?= caracter_string($curso['nome']) ?>" loading="lazy">
                    <div>
                        <p class="sobretitulo"><?= (int) $curso['duracao_semestres'] ?> semestres · <?= (int) $curso['carga_horaria'] ?> horas</p>
                        <h2><?= caracter_string($curso['nome']) ?></h2>
                        <p class="curso-explicacao"><?= caracter_string($explicacoes[$curso['nome']] ?? 'Uma formação artística que une prática, pesquisa e a presença viva dos mestres.') ?></p>
                        <p><strong>Grade curricular:</strong> <?= caracter_string($curso['grade']) ?></p>
                        <p><strong>Mensalidade:</strong> R$ <?= number_format((float) $curso['mensalidade'], 2, ',', '.') ?></p>
                        <p><strong>Mestres em sala:</strong> <?= $curso['professores'] !== '' ? caracter_string($curso['professores']) : 'Em breve, um mestre chegará' ?></p>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <?php
        $paginaAtual = $pagina ?? 1;
        $paginaBase = 'cursos';
        require __DIR__ . '/../partials/paginacao.php';
    ?>
</section>

<?php require __DIR__ . '/../partials/rodape.php'; ?>
