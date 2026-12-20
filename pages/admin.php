<?php
require __DIR__ . '/../config.php';
require_staff();
$view = 'admin';
require __DIR__ . '/../includes/header.php';

$tabs = [
    'overview' => 'Overview',
    'staff' => 'Doctors and nurses',
    'medicines' => 'Medicines',
    'info' => 'Services and info',
];
$tab = isset($tabs[$_GET['tab'] ?? '']) ? $_GET['tab'] : 'overview';
$edit = $_GET['edit'] ?? '';

// Opens a form that posts to actions/admin.php
function open_form($do, $id = 0)
{
    echo '<form class="card" method="post" enctype="multipart/form-data" action="actions/admin.php">' . token();
    echo '<input type="hidden" name="do" value="' . $do . '">';
    echo '<input type="hidden" name="id" value="' . (int)$id . '">';
}

// Prints a labelled input
function field($label, $name, $value = '', $type = 'text', $class = '')
{
    echo '<label class="' . $class . '">' . $label;
    echo '<input type="' . $type . '" name="' . $name . '" value="' . e($value) . '"></label>';
}

function count_of($sql)
{
    return (int)q($sql)->fetchColumn();
}

function stars($n)
{
    return str_repeat('★', (int)$n) . str_repeat('☆', 5 - (int)$n);
}
?>
<div class="p">
    <h2>Admin panel</h2>
    <div class="admin">
        <div class="admin-tabs">
            <?php foreach ($tabs as $key => $label) : ?>
                <a class="<?= $tab === $key ? 'on' : '' ?>" href="pages/admin.php?tab=<?= $key ?>"><?= $label ?></a>
            <?php endforeach; ?>
        </div>
        <div class="admin-main">

<?php if ($tab === 'overview') : ?>
    <div class="stats">
        <div class="card stat"><b><?= count_of("SELECT COUNT(*) FROM users WHERE role='student'") ?></b><span>Students</span></div>
        <div class="card stat"><b><?= count_of('SELECT COUNT(*) FROM staff_members') ?></b><span>Doctors and nurses</span></div>
        <div class="card stat"><b><?= count_of("SELECT COUNT(*) FROM appointments WHERE status='Pending'") ?></b><span>Pending requests</span></div>
        <div class="card stat"><b><?= count_of('SELECT COUNT(*) FROM medicines WHERE in_stock=0') ?></b><span>Medicines out of stock</span></div>
    </div>

    <div class="sec-head"><h3>Pending requests</h3><a href="pages/appointments.php">See all →</a></div>
    <?php
    $pending = q(
        "SELECT a.*, u.student_id FROM appointments a JOIN users u ON u.id=a.user_id
         WHERE a.status='Pending' ORDER BY a.visit_date, a.id LIMIT 10"
    )->fetchAll();
    ?>
    <div class="card list">
        <?php if (!$pending) : ?>
            <p class="sm">No pending requests right now.</p>
        <?php endif; ?>
        <?php foreach ($pending as $row) : ?>
            <div class="item">
                <div class="grow">
                    <b><?= e($row['title']) ?></b>
                    <div class="sm">Student <?= e($row['student_id']) ?> · <?= e("{$row['visit_date']} {$row['visit_time']}") ?></div>
                    <div class="sm"><?= e($row['reason']) ?></div>
                </div>
                <div class="item-actions">
                    <?= button('admin', 'approve', 'Approve', $row['id']) ?>
                    <?= button('admin', 'decline', 'Decline', $row['id'], '', 'ghost') ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="sec-head"><h3>Latest feedback</h3><a href="pages/feedback.php">See all →</a></div>
    <div class="card list">
        <?php
        $feedback = q(
            'SELECT f.*, u.student_id FROM feedback f JOIN users u ON u.id=f.user_id ORDER BY f.id DESC LIMIT 3'
        )->fetchAll();
        if (!$feedback) :
            ?>
            <p class="sm">No feedback yet.</p>
        <?php endif; ?>
        <?php foreach ($feedback as $row) : ?>
            <div class="item">
                <div class="grow">
                    <?= stars($row['rating']) ?> <span class="sm">Student <?= e($row['student_id']) ?></span>
                    <div><?= e($row['body']) ?></div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

<?php elseif ($tab === 'staff') : ?>
    <?php
    $person = null;
    if ($edit === 'new') {
        $person = ['id' => 0, 'name' => '', 'position' => '', 'days' => '', 'user_id' => null, 'login' => null];
    } elseif ($edit) {
        $person = q(
            'SELECT s.*, u.student_id login FROM staff_members s LEFT JOIN users u ON u.id=s.user_id WHERE s.id=?',
            [(int)$edit]
        )->fetch();
    }
    ?>
    <?php if ($person) : ?>
        <div class="sec-head"><h3><?= $person['id'] ? 'Edit ' . e($person['name']) : 'Add doctor or nurse' ?></h3></div>
        <?php open_form('savedoc', $person['id']); ?>
            <div class="fields">
                <?php
                field('Name', 'name', $person['name']);
                field('Position (Doctor, Nurse...)', 'position', $person['position']);
                field('Days on duty', 'days', $person['days']);
                field('Photo (optional)', 'image', '', 'file');
                ?>
            </div>
            <h3>Login account</h3>
            <?php if ($person['user_id']) : ?>
                <p class="sm">Username: <b><?= e($person['login']) ?></b>. Leave the password blank to keep it.</p>
                <div class="fields"><?php field('New password', 'password', '', 'password'); ?></div>
            <?php else : ?>
                <p class="sm">Optional. Lets this person log in and see their own appointments.</p>
                <div class="fields">
                    <?php
                    field('Username', 'username');
                    field('Email', 'email', '', 'email');
                    field('Password', 'password', '', 'password');
                    ?>
                </div>
            <?php endif; ?>
            <button class="mini">Save</button>
            <a class="mini ghost" href="pages/admin.php?tab=staff">Cancel</a>
        </form>
    <?php else : ?>
        <div class="sec-head"><h3>Doctors and nurses</h3><a class="mini" href="pages/admin.php?tab=staff&edit=new">+ Add</a></div>
        <div class="card list">
            <?php
            $people = q('SELECT s.*, u.student_id login FROM staff_members s LEFT JOIN users u ON u.id=s.user_id')->fetchAll();
            if (!$people) :
                ?>
                <p class="sm">No one added yet.</p>
            <?php endif; ?>
            <?php foreach ($people as $row) : ?>
                <div class="item">
                    <img class="thumb round-thumb" src="<?= e(image_url($row['image']) ?: 'images/av.svg') ?>" alt="">
                    <div class="grow">
                        <b><?= e($row['name']) ?></b> <span class="sm"><?= e($row['position']) ?></span>
                        <div class="sm">On duty: <?= e($row['days']) ?></div>
                        <span class="tag"><?= $row['login'] ? 'Login: ' . e($row['login']) : 'No login' ?></span>
                    </div>
                    <div class="item-actions">
                        <a class="mini" href="pages/admin.php?tab=staff&edit=<?= $row['id'] ?>">Edit</a>
                        <?= button('admin', 'deldoc', 'Delete', $row['id'], 'Delete this person and their login?', 'danger') ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

<?php elseif ($tab === 'medicines') : ?>
    <?php
    $med = null;
    if ($edit === 'new') {
        $med = ['id' => 0, 'name' => '', 'description' => '', 'requirements' => '', 'rx' => 0, 'in_stock' => 1];
    } elseif ($edit) {
        $med = q('SELECT * FROM medicines WHERE id=?', [(int)$edit])->fetch();
    }
    ?>
    <?php if ($med) : ?>
        <div class="sec-head"><h3><?= $med['id'] ? 'Edit ' . e($med['name']) : 'Add medicine' ?></h3></div>
        <?php open_form('savemed', $med['id']); ?>
            <div class="fields">
                <?php
                field('Name', 'name', $med['name']);
                field('Picture (optional)', 'image', '', 'file');
                ?>
                <label class="wide">What it is for
                    <textarea name="description"><?= e($med['description']) ?></textarea>
                </label>
                <label class="wide">Requirements and steps
                    <textarea name="requirements"><?= e($med['requirements']) ?></textarea>
                </label>
            </div>
            <label class="check"><input type="checkbox" name="in_stock" <?= $med['in_stock'] ? 'checked' : '' ?>> In stock</label>
            <label class="check"><input type="checkbox" name="rx" <?= $med['rx'] ? 'checked' : '' ?>> Needs a prescription</label>
            <button class="mini">Save</button>
            <a class="mini ghost" href="pages/admin.php?tab=medicines">Cancel</a>
        </form>
    <?php else : ?>
        <div class="sec-head"><h3>Medicines</h3><a class="mini" href="pages/admin.php?tab=medicines&edit=new">+ Add</a></div>
        <div class="card list">
            <?php foreach (q('SELECT * FROM medicines ORDER BY name') as $row) : ?>
                <div class="item">
                    <?php if ($row['image']) : ?>
                        <img class="thumb" src="<?= e(image_url($row['image'])) ?>" alt="">
                    <?php else : ?>
                        <div class="thumb ph">✚</div>
                    <?php endif; ?>
                    <div class="grow">
                        <b><?= e($row['name']) ?></b>
                        <div class="sm"><?= e(substr($row['description'], 0, 80)) ?>…</div>
                        <span class="tag"><?= $row['in_stock'] ? 'Available' : 'Out of stock' ?></span>
                        <?php if ($row['rx']) : ?>
                            <span class="tag">Prescription</span>
                        <?php endif; ?>
                    </div>
                    <div class="item-actions">
                        <?= button('admin', 'stock', $row['in_stock'] ? 'Mark out of stock' : 'Mark available', $row['id'], '', 'ghost') ?>
                        <a class="mini" href="pages/admin.php?tab=medicines&edit=<?= $row['id'] ?>">Edit</a>
                        <?= button('admin', 'delmed', 'Delete', $row['id'], 'Delete this medicine?', 'danger') ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

<?php else : ?>
    <div class="sec-head"><h3>Services</h3></div>
    <div class="card list">
        <?php foreach (q('SELECT * FROM services') as $row) : ?>
            <div class="item">
                <div class="grow"><?= e($row['name']) ?></div>
                <div class="item-actions">
                    <?= button('admin', 'delservice', 'Delete', $row['id'], 'Delete this service?', 'danger') ?>
                </div>
            </div>
        <?php endforeach; ?>
        <form class="item" method="post" action="actions/admin.php">
            <?= token() ?>
            <input type="hidden" name="do" value="addservice">
            <input class="grow" name="name" placeholder="New service, e.g. Dental check-up" required>
            <button class="mini">Add</button>
        </form>
    </div>

    <div class="sec-head"><h3>Operating hours</h3></div>
    <form class="card item" method="post" action="actions/admin.php">
        <?= token() ?>
        <input type="hidden" name="do" value="hours">
        <input class="grow" name="hours" value="<?= e(q("SELECT v FROM settings WHERE k='hours'")->fetchColumn()) ?>" required>
        <button class="mini">Save</button>
    </form>

    <div class="sec-head"><h3>Announcements</h3></div>
    <div class="card list">
        <?php foreach (q('SELECT * FROM announcements ORDER BY id DESC') as $row) : ?>
            <div class="item">
                <div class="grow"><?= e($row['body']) ?></div>
                <div class="item-actions">
                    <?= button('admin', 'delnews', 'Delete', $row['id'], 'Delete this announcement?', 'danger') ?>
                </div>
            </div>
        <?php endforeach; ?>
        <form class="item" method="post" action="actions/admin.php">
            <?= token() ?>
            <input type="hidden" name="do" value="news">
            <input class="grow" name="body" placeholder="Write a new announcement" required>
            <button class="mini">Post</button>
        </form>
    </div>
<?php endif; ?>

        </div>
    </div>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
