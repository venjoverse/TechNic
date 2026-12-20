<?php
require __DIR__ . '/config.php';
$view = 'login';
if (user()) {
    go('dashboard.php');
}
$auth = true;
require __DIR__ . '/includes/header.php';
?>
<div class="authbox">
    <div class="art">
        <div class="side dt">
            <img src="images/hl.svg" alt="TechNic">
            <p>Check medicines, clinic hours and doctors before you visit.</p>
        </div>
        <img src="images/logo.svg" alt="TechNic">
    </div>
    <div class="pane">
        <h1 class="dt c">Welcome back</h1>
        <p class="c sm">Sign in to continue.</p>
        <div class="f">
            <form method="post" action="actions/auth.php">
                <?= token() ?>
                <input type="hidden" name="do" value="login">
                <label>NAME
                    <input name="sid" placeholder="Student ID or username" required>
                </label>
                <label>PASSWORD
                    <input name="pw" type="password" placeholder="******" required>
                </label>
                <button class="btn">Log in</button>
            </form>
            <a class="link" href="pages/forgot.php">Forgot Password?</a>
            <a class="link" href="register.php">Signup !</a>
            <a class="link" href="dashboard.php">Browse as guest</a>
        </div>
    </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
