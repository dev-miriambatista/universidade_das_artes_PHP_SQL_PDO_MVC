<?php require __DIR__ . '/../partials/cabecalho.php'; ?>

<?php
$rotulos = ['curso' => 'curso', 'professor' => 'professor', 'aluno' => 'aluno'];
$editando = !empty($registro['id']);
$valor = static function (string $campo) use ($registro): string {
    return caracter_string((string) ($registro[$campo] ?? ''));
};
?>

<section class="cursos formulario-secao">
    <p class="sobretitulo">Administração</p>
    <h1><?= $editando ? 'Editar' : 'Cadastrar' ?> <?= $rotulos[$tipo] ?></h1>

    <?php if (!empty($erro)): ?><p class="alerta alerta-erro" role="alert"><?= caracter_string($erro) ?></p><?php endif; ?>
    <?php if (!empty($erros)): ?>
        <div class="alerta alerta-erro" role="alert"><strong>Verifique os dados:</strong><ul><?php foreach ($erros as $item): ?><li><?= caracter_string($item) ?></li><?php endforeach; ?></ul></div>
    <?php endif; ?>

    <form class="formulario" method="post" action="/?pagina=administracao&tipo=<?= caracter_string($tipo) ?>&acao=salvar">
        <input type="hidden" name="csrf_token" value="<?= caracter_string(adminTokenCsrf()) ?>">
        <?php if ($editando): ?><input type="hidden" name="id" value="<?= (int) $registro['id'] ?>"><?php endif; ?>

        <?php if ($tipo === 'curso'): ?>
            <label for="nome">Nome do curso</label>
            <input id="nome" name="nome" type="text" maxlength="80" required pattern=".*\S.*" value="<?= $valor('nome') ?>">
            <label for="imagem">Caminho da imagem</label><input id="imagem" name="imagem" type="text" maxlength="255" pattern="/assets/img/[A-Za-z0-9/_-]+\.(webp|png|jpg|jpeg)" required value="<?= $valor('imagem') ?: '/assets/img/logo.webp' ?>" placeholder="/assets/img/nome-do-arquivo.webp">
            <label for="grade">Grade curricular</label>
            <textarea id="grade" name="grade" maxlength="255" required rows="4"><?= $valor('grade') ?></textarea>
            <div class="formulario-grid">
                <div><label for="carga_horaria">Carga horária</label><input id="carga_horaria" name="carga_horaria" type="number" min="1" max="65535" step="1" required value="<?= $valor('carga_horaria') ?>"></div>
                <div><label for="duracao_semestres">Duração em semestres</label><input id="duracao_semestres" name="duracao_semestres" type="number" min="1" max="12" step="1" required value="<?= $valor('duracao_semestres') ?>"></div>
                <div><label for="mensalidade">Mensalidade</label><input id="mensalidade" name="mensalidade" type="number" min="0.01" max="999999.99" step="0.01" required value="<?= $valor('mensalidade') ?>"></div>
            </div>
        <?php elseif ($tipo === 'professor'): ?>
            <label for="nome">Nome</label><input id="nome" name="nome" type="text" maxlength="100" required pattern=".*\S.*" value="<?= $valor('nome') ?>">
            <label for="imagem">Caminho da imagem</label><input id="imagem" name="imagem" type="text" maxlength="255" pattern="/assets/img/[A-Za-z0-9/_-]+\.(webp|png|jpg|jpeg)" required value="<?= $valor('imagem') ?: '/assets/img/logo.webp' ?>" placeholder="/assets/img/professores/nome.webp">
            <label for="email">E-mail</label><input id="email" name="email" type="email" maxlength="120" required value="<?= $valor('email') ?>">
            <div class="formulario-grid">
                <div><label for="ano_nascimento">Ano de nascimento</label><input id="ano_nascimento" name="ano_nascimento" type="number" min="1000" max="<?= (int) date('Y') ?>" step="1" required value="<?= $valor('ano_nascimento') ?>"></div>
                <div><label for="ano_falecimento">Ano de falecimento</label><input id="ano_falecimento" name="ano_falecimento" type="number" min="1000" max="<?= (int) date('Y') ?>" step="1" required value="<?= $valor('ano_falecimento') ?>"></div>
                <div><label for="essencia_extraida">Essência extraída (0–100)</label><input id="essencia_extraida" name="essencia_extraida" type="number" min="0" max="100" step="1" required value="<?= $valor('essencia_extraida') ?>"></div>
            </div>
            <label for="tecnica_primordial">Técnica primordial</label><input id="tecnica_primordial" name="tecnica_primordial" type="text" maxlength="100" required pattern=".*\S.*" value="<?= $valor('tecnica_primordial') ?>">
            <label for="titulo">Título / profissão histórica</label><input id="titulo" name="titulo" type="text" maxlength="180" value="<?= $valor('titulo') ?>">
            <label for="realizacoes">Realizações conhecidas</label><textarea id="realizacoes" name="realizacoes" maxlength="65535" rows="4" required><?= $valor('realizacoes') ?></textarea>
            <label for="status">Status</label><select id="status" name="status"><option value="ativo" <?= ($registro['status'] ?? 'ativo') === 'ativo' ? 'selected' : '' ?>>Ativo</option><option value="inativo" <?= ($registro['status'] ?? '') === 'inativo' ? 'selected' : '' ?>>Inativo</option></select>
            <label for="curso_id">Curso</label><select id="curso_id" name="curso_id" required><option value="">Selecione</option><?php foreach ($cursos as $curso): ?><option value="<?= (int) $curso['id'] ?>" <?= (int) ($registro['curso_id'] ?? 0) === (int) $curso['id'] ? 'selected' : '' ?>><?= caracter_string($curso['nome']) ?></option><?php endforeach; ?></select>
        <?php else: ?>
            <label for="nome">Nome do aluno</label><input id="nome" name="nome" type="text" maxlength="120" required pattern=".*\S.*" value="<?= $valor('nome') ?>">
            <label for="curso_id">Curso</label><select id="curso_id" name="curso_id" required><option value="">Selecione</option><?php foreach ($cursos as $curso): ?><option value="<?= (int) $curso['id'] ?>" <?= (int) ($registro['curso_id'] ?? 0) === (int) $curso['id'] ? 'selected' : '' ?>><?= caracter_string($curso['nome']) ?></option><?php endforeach; ?></select>
            <label for="ano_ingresso">Ano de ingresso</label><input id="ano_ingresso" name="ano_ingresso" type="number" min="1900" max="<?= (int) date('Y') + 1 ?>" step="1" required value="<?= $valor('ano_ingresso') ?>">
            <label for="situacao">Situação</label><select id="situacao" name="situacao" required><?php foreach (['cursando' => 'Cursando', 'formado' => 'Formado', 'evadido' => 'Evadido', 'trancado' => 'Trancado'] as $chave => $label): ?><option value="<?= $chave ?>" <?= ($registro['situacao'] ?? '') === $chave ? 'selected' : '' ?>><?= $label ?></option><?php endforeach; ?></select>
            <label for="bolsa">Possui bolsa?</label><select id="bolsa" name="bolsa" required><option value="0" <?= (int) ($registro['bolsa'] ?? 0) === 0 ? 'selected' : '' ?>>Não</option><option value="1" <?= (int) ($registro['bolsa'] ?? 0) === 1 ? 'selected' : '' ?>>Sim</option></select>
        <?php endif; ?>

        <div class="acoes"><button class="botao" type="submit">Salvar</button><a class="botao botao-secundario" href="/?pagina=administracao&tipo=<?= caracter_string($tipo) ?>">Cancelar</a></div>
    </form>
</section>

<?php require __DIR__ . '/../partials/rodape.php'; ?>
