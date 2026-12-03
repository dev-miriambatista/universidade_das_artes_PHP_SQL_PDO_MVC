<?php
/*
    Navegação de páginas reutilizável.
    Variáveis esperadas:
      $paginaAtual        número da página exibida
      $totalPaginas       total de páginas
      $paginaBase         rota do roteador, ex.: 'cursos'
      $parametrosExtras   parâmetros extras que devem ser preservados (opcional)
*/
$parametrosExtras = $parametrosExtras ?? [];
if (($totalPaginas ?? 0) > 1):
?>
    <nav class="paginacao" aria-label="Paginação">
        <span class="paginacao-rotulo">Página <?= (int) $paginaAtual ?> de <?= (int) $totalPaginas ?></span>
        <?php if ($paginaAtual > 1): ?>
            <?php $linkAnterior = '/?' . http_build_query(array_merge(['pagina' => $paginaBase], $parametrosExtras, ['pag' => $paginaAtual - 1])); ?>
            <a class="pagina-link pagina-anterior" href="<?= caracter_string($linkAnterior) ?>" rel="prev">Anterior</a>
        <?php endif; ?>
        <?php for ($i = 1; $i <= $totalPaginas; $i++): ?>
            <?php if ($i === $paginaAtual): ?>
                <span class="pagina-atual" aria-current="page"><?= $i ?></span>
            <?php else: ?>
                <?php $linkPagina = '/?' . http_build_query(array_merge(['pagina' => $paginaBase], $parametrosExtras, ['pag' => $i])); ?>
                <a class="pagina-link" href="<?= caracter_string($linkPagina) ?>"><?= $i ?></a>
            <?php endif; ?>
        <?php endfor; ?>
        <?php if ($paginaAtual < $totalPaginas): ?>
            <?php $linkProxima = '/?' . http_build_query(array_merge(['pagina' => $paginaBase], $parametrosExtras, ['pag' => $paginaAtual + 1])); ?>
            <a class="pagina-link pagina-proxima" href="<?= caracter_string($linkProxima) ?>" rel="next">Próxima</a>
        <?php endif; ?>
    </nav>
<?php endif; ?>
