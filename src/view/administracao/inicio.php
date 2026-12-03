<?php require __DIR__ . '/../partials/cabecalho.php'; ?>

<section class="cursos administracao">
    <p class="sobretitulo">Área restrita</p>
    <h1>Administração</h1>
    <p>Gerencie as matrículas, os mestres e os cursos da Universidade das Artes.</p>

    <p class="admin-links"><a class="botao" href="/?pagina=administracao&acao=dashboard">Abrir dashboard da diretoria</a> <a class="botao botao-secundario" href="/?pagina=administracao&acao=sair">Sair</a></p>

    <div class="admin-cards">
        <a class="admin-card" href="/?pagina=administracao&tipo=aluno">
            <span class="admin-icone">01</span>
            <h2>Matricular alunos</h2>
            <p>Receba novos artistas: cadastre, edite e exclua matrículas.</p>
        </a>
        <a class="admin-card" href="/?pagina=administracao&tipo=professor">
            <span class="admin-icone">02</span>
            <h2>Cadastrar professores</h2>
            <p>Registre os mestres revividos e vincule cada um a um curso.</p>
        </a>
        <a class="admin-card" href="/?pagina=administracao&tipo=curso">
            <span class="admin-icone">03</span>
            <h2>Cadastrar cursos</h2>
            <p>Defina nome, grade, duração, carga horária e mensalidade de cada caminho de formação.</p>
        </a>
    </div>
</section>

<?php require __DIR__ . '/../partials/rodape.php'; ?>
