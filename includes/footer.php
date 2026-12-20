<?php if (!$auth) : ?>
    <footer class="dt">
        <b>TechNic</b>
        <p>Campus clinic information for CTU Daanbantayan students. Confirm details with the clinic.</p>
        <p>Emergency: call 911</p>
    </footer>
<?php endif; ?>
</main>
<nav class="<?= user() ? '' : 'out' ?>">
    <span class="brand dt"><img src="images/mark.svg" alt="">TechNic</span>
    <?php foreach ($links as $key => $link) : ?>
        <a href="<?= $link[1] ?>" class="<?= (isset($link[2]) ? '' : 'dt ') . ($view === $key ? 'on' : '') ?>">
            <svg viewBox="0 0 24 24"><path d="<?= $link[2] ?? '' ?>"/></svg><?= $link[0] ?>
        </a>
    <?php endforeach; ?>
</nav>
</div>
</body>
</html>
