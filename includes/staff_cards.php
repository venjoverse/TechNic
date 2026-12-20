<div class="cards">
    <?php foreach (q('SELECT * FROM staff_members') as $person) : ?>
        <div class="card row">
            <?php if ($person['image']) : ?>
                <img class="av" src="<?= e(image_url($person['image'])) ?>" alt="">
            <?php endif; ?>
            <div>
                <b><?= e($person['name']) ?></b>
                <div><?= e($person['position']) ?></div>
                <div class="sm">On duty: <?= e($person['days']) ?></div>
                <?php if (is_staff() && $view === 'doctors') : ?>
                    <?= button('staff', 'deldoc', 'Remove', $person['id'], 'Remove this person?') ?>
                <?php endif; ?>
            </div>
        </div>
    <?php endforeach; ?>
</div>
