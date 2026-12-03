<?php require __DIR__ . '/partials/cabecalho.php'; ?>

<section class="tema pagina-intro admissao-hero">
    <p class="sobretitulo">Processo seletivo 2027</p>
    <h1>Seu lugar ao lado dos mestres começa com uma inscrição</h1>
    <p>O vestibular da Universidade das Artes combina uma conversa sobre repertório, uma proposta de criação e uma etapa prática específica para cada linguagem, até o encontro com os mestres que vão acompanhar sua formação.</p>
</section>

<section class="cursos admissao-conteudo">
    <div class="datas-vestibular">
        <article><span>Inscrições até</span><strong>12 jan. 2027</strong><p>Envie seus dados e escolha o curso.</p></article>
        <article><span>Prova e conversa</span><strong>18 jan. 2027</strong><p>Etapa comum para todos os candidatos.</p></article>
        <article><span>Audições e práticas</span><strong>20 a 22 jan. 2027</strong><p>Apresente seu processo e sua curiosidade diante dos mestres.</p></article>
        <article><span>Resultado</span><strong>29 jan. 2027</strong><p>Boas-vindas à nova turma, e aos mestres que a esperam.</p></article>
    </div>

    <div class="admissao-duas-colunas">
        <div>
            <p class="sobretitulo">Como funciona</p>
            <h2>Uma seleção que olha para o processo</h2>
            <ol class="etapas-admissao"><li><strong>Inscrição</strong><span>Conte quem você é e qual linguagem quer investigar.</span></li><li><strong>Repertório</strong><span>Traga referências, perguntas e um pequeno portfólio ou registro de processo.</span></li><li><strong>Audição ou prática</strong><span>Vivencie uma proposta orientada de música, teatro, dança ou artes visuais, com a presença holográfica de um mestre.</span></li><li><strong>Conversa final</strong><span>Um encontro para falar sobre expectativas, rotina e o futuro que você quer criar.</span></li></ol>
        </div>
        <div class="admissao-chamada"><p class="sobretitulo">Para se preparar</p><h2>Não procure a resposta perfeita</h2><p>Os mestres não buscam respostas prontas. Queremos conhecer seu olhar, sua disponibilidade para aprender e a forma como você transforma uma ideia em gesto. O material pode ser simples: o importante é que seja seu.</p><a class="botao botao-secundario" href="/?pagina=cursos">Conhecer os cursos</a></div>
    </div>

    <div class="formulario-ingresso">
        <div><p class="sobretitulo">Receba o guia</p><h2>Quero participar do vestibular</h2><p>Cadastre-se para receber o edital completo, os horários das audições e os materiais de preparação para o encontro com os mestres.</p></div>
        <?php if ($mensagem_formulario): ?><p class="alerta alerta-sucesso" role="status"><?= caracter_string($mensagem_formulario) ?></p><?php endif; ?>
        <?php if ($erros_formulario): ?><div class="alerta alerta-erro" role="alert"><strong>Revise seus dados:</strong><ul><?php foreach ($erros_formulario as $item): ?><li><?= caracter_string($item) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
        <form class="formulario" method="post" action="/?pagina=admissao">
            <input type="hidden" name="csrf_token" value="<?= caracter_string(adminTokenCsrf()) ?>">
            <label for="nome">Nome completo</label><input id="nome" name="nome" type="text" maxlength="120" pattern=".*\S.*" required value="<?= caracter_string($nome) ?>">
            <label for="email">E-mail</label><input id="email" name="email" type="email" maxlength="120" required value="<?= caracter_string($email) ?>">
            <label for="curso_interesse">Curso de interesse</label><select id="curso_interesse" name="curso_interesse" required><option value="">Escolha um curso</option><?php foreach ($cursos_admissao as $idCurso => $nomeCurso): ?><option value="<?= (int)$idCurso ?>" <?= (string)$idCurso === $curso_interesse ? "selected" : "" ?>><?= caracter_string($nomeCurso) ?></option><?php endforeach; ?></select>
            <button class="botao" type="submit">Quero receber as informações</button>
        </form>
    </div>
</section>

<?php require __DIR__ . '/partials/rodape.php'; ?>
