</main>

<footer class="rodape">
    <img class="rodape-simbolo" src="/assets/img/logo-monocromatica-branca.png" alt="" width="56" height="56">
    <p>&copy; <?= date('Y') ?> <?= caracter_string($universidade) ?> · A arte de ontem, ensinada hoje.</p>
    <ul>
        <?php foreach ($menu as $item): ?>
            <li><a href="<?= caracter_string($item['url']) ?>"><?= caracter_string($item['rotulo']) ?></a></li>
        <?php endforeach; ?>
    </ul>
</footer>

</body>
</html>
