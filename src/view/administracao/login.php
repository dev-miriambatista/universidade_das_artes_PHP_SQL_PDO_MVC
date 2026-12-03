<?php require __DIR__ . '/../partials/cabecalho.php'; ?>

<section class="pagina-intro login-secao">
    <p class="sobretitulo">Área restrita</p>
    <h1>Entre para cuidar da Universidade</h1>
    <p>Esta área é reservada à administradora. Use suas credenciais para acessar matrículas, mestres e cursos.</p>

    <?php if ($erro): ?>
        <div class="alerta alerta-erro" role="alert"><?= caracter_string($erro) ?></div>
    <?php endif; ?>

    <form class="formulario login-formulario" method="post" action="/?pagina=login&acao=entrar">
        <input type="hidden" name="csrf_token" value="<?= caracter_string(adminTokenCsrf()) ?>">
        <label for="usuario">Usuário</label>
        <input id="usuario" name="usuario" type="text" maxlength="50" autocomplete="username" required autofocus>

        <label for="senha">Senha</label>
        <input id="senha" name="senha" type="password" autocomplete="current-password" required>

        <div class="acoes">
            <button class="botao" type="submit">Entrar na administração</button>
            <a class="botao botao-secundario" href="/">Voltar ao início</a>
        </div>
    </form>
</section>

<?php require __DIR__ . '/../partials/rodape.php'; ?>
