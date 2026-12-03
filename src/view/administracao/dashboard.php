<?php require __DIR__ . '/../partials/cabecalho.php'; ?>

<?php
$valor = static function (string $campo, string $padrao = '0') use ($resumo): string {
    return (string) ($resumo[$campo] ?? $padrao);
};
$cursoMaisDisputado = $cursos[0] ?? null;
$cursoMelhorEmpregabilidade = $cursos ? $cursos[array_search(max(array_column($cursos, 'empregabilidade')), array_column($cursos, 'empregabilidade'), true)] : null;
$cursoMelhorNota = $cursos ? $cursos[array_search(max(array_column($cursos, 'nota_media')), array_column($cursos, 'nota_media'), true)] : null;
$maiorInscritosAno = $processoPorAno ? max(array_column($processoPorAno, 'inscritos')) : 1;
$totalSituacoes = array_sum(array_map('intval', array_column($situacoes, 'total')));
$totalBolsas = array_sum(array_map('intval', array_column($bolsas, 'total')));
$situacaoCores = ['cursando' => '#1f5bb5', 'formado' => '#2a9e9e', 'evadido' => '#c8262c', 'trancado' => '#f0a830'];
$situacaoNomes = ['cursando' => 'Cursando', 'formado' => 'Formado', 'evadido' => 'Evadido', 'trancado' => 'Trancado'];
?>

<section class="cursos dashboard">
    <div class="cabecalho-secao dashboard-cabecalho">
        <div>
            <p class="sobretitulo">Administração e diretoria</p>
            <h1>Dashboard</h1>
            <p>Uma visão dos dados para a diretoria conduzir a universidade entre a tradição e o futuro.</p>
        </div>
        <a class="botao botao-secundario" href="/?pagina=administracao">Voltar à administração</a>
    </div>

    <?php if (!empty($erro)): ?><p class="alerta alerta-erro" role="alert"><?= caracter_string($erro) ?></p><?php endif; ?>

    <div class="kpi-grid">
        <article class="kpi kpi-cobalto"><span>Cursos</span><strong><?= (int) $valor('total_cursos') ?></strong><small>oferta ativa</small></article>
        <article class="kpi kpi-magenta"><span>Alunos</span><strong><?= (int) $valor('total_alunos') ?></strong><small>matrículas</small></article>
        <article class="kpi kpi-menta"><span>Professores</span><strong><?= (int) $valor('total_professores') ?></strong><small>mestres em sala</small></article>
        <article class="kpi kpi-acafrao"><span>Egressos</span><strong><?= (int) $valor('total_egressos') ?></strong><small>histórico analisado</small></article>
        <article class="kpi kpi-cobalto"><span>Candidatos/vaga</span><strong><?= number_format(((float) $valor('total_vagas') > 0 ? (float) $valor('total_inscritos') / (float) $valor('total_vagas') : 0), 1, ',', '.') ?></strong><small>processo seletivo</small></article>
        <article class="kpi kpi-menta"><span>Empregabilidade</span><strong><?= number_format((float) $valor('empregabilidade'), 1, ',', '.') ?>%</strong><small>em até 6 meses</small></article>
        <article class="kpi kpi-magenta"><span>Nota média</span><strong><?= number_format((float) $valor('nota_media'), 1, ',', '.') ?></strong><small>avaliações</small></article>
    </div>

    <div class="dashboard-grid dashboard-graficos">
        <article class="painel painel-amplo">
            <div class="painel-titulo"><div><p class="sobretitulo">Captação</p><h2>Inscritos por ano</h2></div><span class="legenda-total"><?= (int) $valor('total_inscritos') ?> inscritos</span></div>
            <div class="grafico-vertical">
                <?php foreach ($processoPorAno as $ano): ?>
                    <div class="coluna-grafico">
                        <strong><?= (int) $ano['inscritos'] ?></strong>
                        <div class="coluna-fundo"><div class="coluna-preenchida" style="height: <?= $maiorInscritosAno > 0 ? round(((int) $ano['inscritos'] / $maiorInscritosAno) * 100, 2) : 0 ?>%"></div></div>
                        <span><?= (int) $ano['ano'] ?></span>
                    </div>
                <?php endforeach; ?>
            </div>
        </article>

        <article class="painel painel-pizza">
            <div class="painel-titulo"><div><p class="sobretitulo">Alunos</p><h2>Situação acadêmica</h2></div></div>
            <?php $inicio = 0; $fatias = []; foreach ($situacoes as $item) { $percentual = $totalSituacoes > 0 ? ((int) $item['total'] / $totalSituacoes) * 100 : 0; $fim = $inicio + $percentual; $fatias[] = ($situacaoCores[$item['situacao']] ?? '#e6e0e8') . ' ' . $inicio . '% ' . $fim . '%'; $inicio = $fim; } ?>
            <div class="pizza-layout"><div class="pizza" style="background: conic-gradient(<?= implode(', ', $fatias) ?>)"></div><div class="legenda-pizza">
                <?php foreach ($situacoes as $item): ?><div><i style="background: <?= $situacaoCores[$item['situacao']] ?? '#e6e0e8' ?>"></i><span><?= $situacaoNomes[$item['situacao']] ?? caracter_string($item['situacao']) ?></span><strong><?= (int) $item['total'] ?></strong></div><?php endforeach; ?>
            </div></div>
        </article>

        <article class="painel painel-pizza">
            <div class="painel-titulo"><div><p class="sobretitulo">Inclusão</p><h2>Bolsas de estudo</h2></div></div>
            <?php $bolsaSim = 0; foreach ($bolsas as $item) { if ((int) $item['bolsa'] === 1) $bolsaSim = (int) $item['total']; } $percentualBolsa = $totalBolsas > 0 ? ($bolsaSim / $totalBolsas) * 100 : 0; ?>
            <div class="pizza-layout"><div class="pizza pizza-bolsa" style="background: conic-gradient(var(--menta) 0 <?= $percentualBolsa ?>%, var(--acafrao) <?= $percentualBolsa ?>% 100%)"></div><div class="legenda-pizza"><div><i class="cor-menta"></i><span>Com bolsa</span><strong><?= $bolsaSim ?></strong></div><div><i class="cor-acafrao"></i><span>Sem bolsa</span><strong><?= $totalBolsas - $bolsaSim ?></strong></div><small><?= number_format($percentualBolsa, 1, ',', '.') ?>% dos alunos recebem bolsa</small></div></div>
        </article>

        <article class="painel painel-amplo">
            <div class="painel-titulo"><div><p class="sobretitulo">Performance</p><h2>Empregabilidade por curso</h2></div><span class="legenda-total">meta visual: 100%</span></div>
            <div class="barras-horizontais">
                <?php foreach ($cursos as $curso): ?><div class="barra-horizontal-item"><div><span><?= caracter_string($curso['nome']) ?></span><strong><?= number_format((float) $curso['empregabilidade'], 1, ',', '.') ?>%</strong></div><div class="barra-horizontal-fundo"><div class="barra-horizontal-preenchida" style="width: <?= min(100, (float) $curso['empregabilidade']) ?>%"></div></div></div><?php endforeach; ?>
            </div>
        </article>

        <article class="painel painel-amplo">
            <div class="painel-titulo"><div><p class="sobretitulo">Experiência</p><h2>Avaliação média por curso</h2></div><span class="legenda-total">escala de 0 a 10</span></div>
            <div class="barras-horizontais barras-notas">
                <?php foreach ($cursos as $curso): ?><div class="barra-horizontal-item"><div><span><?= caracter_string($curso['nome']) ?></span><strong><?= number_format((float) $curso['nota_media'], 1, ',', '.') ?></strong></div><div class="barra-horizontal-fundo"><div class="barra-horizontal-preenchida" style="width: <?= min(100, ((float) $curso['nota_media'] / 10) * 100) ?>%"></div></div></div><?php endforeach; ?>
            </div>
        </article>

        <article class="painel painel-amplo">
            <div class="painel-titulo"><div><p class="sobretitulo">Comparativo</p><h2>Indicadores por curso</h2></div></div>
            <div class="tabela-wrapper"><table class="tabela-admin tabela-dashboard"><thead><tr><th>Curso</th><th>Alunos</th><th>Candidatos/vaga</th><th>Empregabilidade</th><th>Nota</th></tr></thead><tbody><?php foreach ($cursos as $curso): ?><tr><td><strong><?= caracter_string($curso['nome']) ?></strong></td><td><?= (int) $curso['alunos'] ?></td><td><?= number_format((float) $curso['candidatos_por_vaga'], 1, ',', '.') ?></td><td><?= number_format((float) $curso['empregabilidade'], 1, ',', '.') ?>%</td><td><?= number_format((float) $curso['nota_media'], 1, ',', '.') ?></td></tr><?php endforeach; ?></tbody></table></div>
        </article>

        <article class="painel">
            <div class="painel-titulo"><div><p class="sobretitulo">Diretoria</p><h2>Leituras para decisão</h2></div></div>
            <?php if ($cursoMaisDisputado): ?><p><strong>Maior procura:</strong> <?= caracter_string($cursoMaisDisputado['nome']) ?> (<?= number_format((float) $cursoMaisDisputado['candidatos_por_vaga'], 1, ',', '.') ?> candidatos/vaga).</p><?php endif; ?>
            <?php if ($cursoMelhorEmpregabilidade): ?><p><strong>Melhor empregabilidade:</strong> <?= caracter_string($cursoMelhorEmpregabilidade['nome']) ?> (<?= number_format((float) $cursoMelhorEmpregabilidade['empregabilidade'], 1, ',', '.') ?>%).</p><?php endif; ?>
            <?php if ($cursoMelhorNota): ?><p><strong>Melhor avaliação:</strong> <?= caracter_string($cursoMelhorNota['nome']) ?> (nota <?= number_format((float) $cursoMelhorNota['nota_media'], 1, ',', '.') ?>).</p><?php endif; ?>
            <p class="nota-dashboard">Use os indicadores para orientar vagas, comunicação de processos seletivos e investimentos pedagógicos e tecnológicos.</p>
            <div class="acoes"><a class="botao" href="/?pagina=administracao&tipo=aluno&acao=novo">Matricular aluno</a><a class="botao botao-secundario" href="/?pagina=administracao&tipo=professor&acao=novo">Cadastrar professor</a><a class="botao botao-secundario" href="/?pagina=administracao&tipo=curso&acao=novo">Cadastrar curso</a></div>
        </article>
    </div>
</section>

<?php require __DIR__ . '/../partials/rodape.php'; ?>
