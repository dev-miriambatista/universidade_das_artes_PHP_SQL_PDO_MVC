<?php require __DIR__ . '/../partials/cabecalho.php'; ?>

<?php
$editando = !empty($curso['id']);
$valor = static function (string $campo) use ($curso): string {
    return caracter_string((string) ($curso[$campo] ?? ''));
};
?>

<section class="cursos formulario-secao">
    <p class="sobretitulo">Administração</p>
    <h1><?= $editando ? 'Editar curso' : 'Novo curso' ?></h1>
    <p>Preencha os dados acadêmicos do curso que receberá os mestres.</p>

    <?php if (!empty($erro)): ?>
        <p class="alerta alerta-erro" role="alert"><?= caracter_string($erro) ?></p>
    <?php endif; ?>

    <?php if (!empty($erros)): ?>
        <div class="alerta alerta-erro" role="alert">
            <strong>Revise os campos:</strong>
            <ul>
                <?php foreach ($erros as $item): ?>
                    <li><?= caracter_string($item) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form class="formulario" method="post" action="/?pagina=cursos&acao=salvar">
        <?php if ($editando): ?>
            <input type="hidden" name="id" value="<?= (int) $curso['id'] ?>">
        <?php endif; ?>

        <label for="nome">Nome do curso</label>
        <input id="nome" name="nome" type="text" maxlength="80" required value="<?= $valor('nome') ?>">

        <label for="grade">Grade curricular</label>
        <textarea id="grade" name="grade" maxlength="255" required rows="4"><?= $valor('grade') ?></textarea>

        <label for="imagem">Caminho da imagem</label>
        <input id="imagem" name="imagem" type="text" maxlength="255" value="<?= $valor('imagem') ?: '/assets/img/logo.webp' ?>" placeholder="/assets/img/imagem-do-curso.webp">

        <div class="formulario-grid">
            <div>
                <label for="carga_horaria">Carga horária (horas)</label>
                <input id="carga_horaria" name="carga_horaria" type="number" min="1" required value="<?= $valor('carga_horaria') ?>">
            </div>
            <div>
                <label for="duracao_semestres">Duração (semestres)</label>
                <input id="duracao_semestres" name="duracao_semestres" type="number" min="1" max="12" required value="<?= $valor('duracao_semestres') ?>">
            </div>
            <div>
                <label for="mensalidade">Mensalidade (R$)</label>
                <input id="mensalidade" name="mensalidade" type="number" min="0.01" step="0.01" required value="<?= $valor('mensalidade') ?>">
            </div>
        </div>

        <div class="acoes">
            <button class="botao" type="submit">Salvar curso</button>
            <a class="botao botao-secundario" href="/?pagina=cursos">Cancelar</a>
        </div>
    </form>
</section>

<?php require __DIR__ . '/../partials/rodape.php'; ?>
