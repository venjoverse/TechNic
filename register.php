<?php
require __DIR__ . '/config.php';
$view = 'signup';
$auth = true;
require __DIR__ . '/includes/header.php';
?>
<div class="authbox">
    <div class="art hd">
        <div class="side dt">
            <img src="images/hl.svg" alt="TechNic">
            <p>Check medicines, clinic hours and doctors before you visit.</p>
        </div>
        <img src="images/head.svg" alt="TechNic">
        <a class="round" href="index.php" aria-label="Back">←</a>
    </div>
    <div class="pane">
        <h1 class="c">Create new <br>Account</h1>
        <a class="link c" href="index.php">Already Registered? Log in here.</a>
        <div class="f">
            <form method="post" action="actions/auth.php">
                <?= token() ?>
                <input type="hidden" name="do" value="register">
                <label>EMAIL
                    <input name="email" type="email" required>
                </label>
                <label>STUDENT ID
                    <input name="sid" required>
                </label>
                <label>PASSWORD
                    <input name="pw" type="password" minlength="6" required>
                </label>
                <label>DATE OF BIRTH
                    <input name="dob" type="date" required>
                </label>
                <button class="btn">Sign up</button>
            </form>
        </div>
    </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
