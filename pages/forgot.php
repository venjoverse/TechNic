<?php
require __DIR__ . '/../config.php';
$view = 'forgot';
$auth = true;
require __DIR__ . '/../includes/header.php';
?>
<div class="authbox">
    <div class="art">
        <div class="side dt">
            <img src="images/hl.svg" alt="TechNic">
            <p>Check medicines, clinic hours and doctors before you visit.</p>
        </div>
    </div>
    <div class="pane">
        <div class="p">
            <a href="index.php">← Back</a>
            <h2>Reset password</h2>
            <form method="post" action="actions/auth.php">
                <?= token() ?>
                <input type="hidden" name="do" value="reset">
                <label>STUDENT ID
                    <input name="sid" required>
                </label>
                <label>DATE OF BIRTH
                    <input name="dob" type="date" required>
                </label>
                <label>NEW PASSWORD
                    <input name="pw" type="password" minlength="6" required>
                </label>
                <button class="btn">Save new password</button>
            </form>
        </div>
    </div>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
