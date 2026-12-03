<?php require __DIR__ . '/../partials/cabecalho.php'; ?>

<?php
$rotulos = ['curso' => 'Cursos', 'professor' => 'Professores', 'aluno' => 'Alunos'];
$tipoLabel = $rotulos[$tipo];
?>

<section class="cursos administracao">
    <div class="cabecalho-secao">
        <div>
            <p class="sobretitulo">Administração</p>
            <h1><?= caracter_string($tipoLabel) ?></h1>
            <p>Cadastre, edite ou exclua registros.</p>
        </div>
        <a class="botao" href="/?pagina=administracao&tipo=<?= caracter_string($tipo) ?>&acao=novo">Novo registro</a>
    </div>

    <p class="admin-links">
        <a href="/?pagina=administracao">Administração</a> |
        <a href="/?pagina=administracao&tipo=aluno">Alunos</a> |
        <a href="/?pagina=administracao&tipo=professor">Professores</a> |
        <a href="/?pagina=administracao&tipo=curso">Cursos</a> |
        <a href="/?pagina=administracao&acao=sair">Sair</a>
    </p>

    <?php if (!empty($mensagem)): ?>
        <p class="alerta <?= $tipo_mensagem === 'erro' ? 'alerta-erro' : 'alerta-sucesso' ?>" role="status">
            <?= caracter_string($mensagem) ?>
        </p>
    <?php endif; ?>
    <?php if (!empty($erro)): ?>
        <p class="alerta alerta-erro" role="alert"><?= caracter_string($erro) ?></p>
    <?php endif; ?>

    <?php $placeholders=['curso'=>'Nome do curso','professor'=>'Nome ou e-mail','aluno'=>'Nome do aluno']; $filtroAtivo=($filtros['busca']??'')!==''||!empty($filtros['curso'])||!empty($filtros['duracao'])||($filtros['status']??'')!==''||($filtros['situacao']??'')!==''; ?>
    <form class="filtros-admin" method="get" action="/" role="search"><input type="hidden" name="pagina" value="administracao"><input type="hidden" name="tipo" value="<?= caracter_string($tipo) ?>"><label>Pesquisar<input type="search" name="q" maxlength="100" placeholder="<?= caracter_string($placeholders[$tipo]) ?>" value="<?= caracter_string($filtros['busca']??'') ?>"></label>
    <?php if($tipo==='curso'): ?><label>Duração<select name="duracao"><option value="">Todas</option><?php foreach($duracoesFiltro as $d): ?><option value="<?=$d?>" <?=$filtros['duracao']==$d?'selected':''?>><?=$d?> semestres</option><?php endforeach; ?></select></label><?php else: ?><label>Curso<select name="curso"><option value="">Todos</option><?php foreach($cursosFiltro as $c): ?><option value="<?=$c['id']?>" <?=$filtros['curso']==$c['id']?'selected':''?>><?=caracter_string($c['nome'])?></option><?php endforeach; ?></select></label><?php endif; ?>
    <?php if($tipo==='professor'): ?><label>Status<select name="estado"><option value="">Todos</option><option value="ativo" <?=$filtros['status']==='ativo'?'selected':''?>>Ativo</option><option value="inativo" <?=$filtros['status']==='inativo'?'selected':''?>>Inativo</option></select></label><?php elseif($tipo==='aluno'): ?><label>Situação<select name="situacao"><option value="">Todas</option><?php foreach(['cursando'=>'Cursando','formado'=>'Formado','evadido'=>'Evadido','trancado'=>'Trancado'] as $k=>$v): ?><option value="<?=$k?>" <?=$filtros['situacao']===$k?'selected':''?>><?=$v?></option><?php endforeach; ?></select></label><?php endif; ?><label>Ordenar<select name="ordem"><?php foreach($ordens as $k=>$o): ?><option value="<?=caracter_string($k)?>" <?=$filtros['ordem']===$k?'selected':''?>><?=caracter_string($o['rotulo'])?></option><?php endforeach; ?></select></label><button class="botao" type="submit">Aplicar</button><a class="botao botao-secundario" href="/?pagina=administracao&amp;tipo=<?=caracter_string($tipo)?>">Limpar</a></form>
    <p class="admin-contagem">Registros encontrados: <strong><?= (int)$totalRegistros ?></strong><?= $filtroAtivo ? " (filtros aplicados)" : "" ?></p>

    <div class="tabela-wrapper">
        <table class="tabela-admin">
            <thead>
                <tr>
                    <?php if ($tipo === 'curso'): ?>
                        <th>Imagem</th><th>Nome</th><th>Grade</th><th>Duração</th><th>Mensalidade</th>
                    <?php elseif ($tipo === 'professor'): ?>
                        <th>Foto</th><th>Nome</th><th>E-mail</th><th>Status</th><th>Curso</th>
                    <?php else: ?>
                        <th>ID</th><th>Nome</th><th>Curso</th><th>Ano</th><th>Situação</th><th>Bolsa</th>
                    <?php endif; ?>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
            <?php if (empty($registros)): ?>
                <tr><td colspan="6">Nenhum registro encontrado.</td></tr>
            <?php else: ?>
                <?php foreach ($registros as $registro): ?>
                    <tr>
                        <?php if ($tipo === 'curso'): ?>
                            <td><img class="admin-professor-foto" src="<?= caracter_string(imagem_curso($registro['nome'])) ?>" alt="Imagem do curso <?= caracter_string($registro['nome']) ?>" loading="lazy"></td>
                            <td><?= caracter_string($registro['nome']) ?></td>
                            <td><?= caracter_string($registro['grade']) ?></td>
                            <td><?= (int) $registro['duracao_semestres'] ?> sem.</td>
                            <td>R$ <?= number_format((float) $registro['mensalidade'], 2, ',', '.') ?></td>
                        <?php elseif ($tipo === 'professor'): ?>
                            <td><img class="admin-professor-foto" src="<?= caracter_string($registro['imagem'] ?: imagem_professor($registro['nome'])) ?>" alt="Retrato de <?= caracter_string($registro['nome']) ?>" loading="lazy"></td>
                            <td><?= caracter_string($registro['nome']) ?></td>
                            <td><?= caracter_string($registro['email']) ?></td>
                            <td><?= caracter_string($registro['status']) ?></td>
                            <td><?= caracter_string($registro['curso_nome']) ?></td>
                        <?php else: ?>
                            <td><?= (int) $registro['id'] ?></td>
                            <td><?= caracter_string($registro['nome']) ?></td>
                            <td><?= caracter_string($registro['curso_nome']) ?></td>
                            <td><?= (int) $registro['ano_ingresso'] ?></td>
                            <td><?= caracter_string($registro['situacao']) ?></td>
                            <td><?= (int) $registro['bolsa'] === 1 ? 'Sim' : 'Não' ?></td>
                        <?php endif; ?>
                        <td>
                            <div class="acoes tabela-acoes">
                                <a class="botao botao-secundario" href="/?pagina=administracao&tipo=<?= caracter_string($tipo) ?>&acao=editar&id=<?= (int) $registro['id'] ?>">Editar</a>
                                <form method="post" action="/?pagina=administracao&tipo=<?= caracter_string($tipo) ?>&acao=excluir" onsubmit="return confirm('Deseja realmente excluir este registro?');">
                                    <input type="hidden" name="csrf_token" value="<?= caracter_string(adminTokenCsrf()) ?>">
                                    <input type="hidden" name="id" value="<?= (int) $registro['id'] ?>">
                                    <button class="botao-perigo" type="submit">Excluir</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>

    <?php $paginaAtual=$pagina; $paginaBase='administracao'; $parametrosExtras=$parametrosUrl; require __DIR__ . '/../partials/paginacao.php'; ?>
</section>

<?php require __DIR__ . '/../partials/rodape.php'; ?>
