<?php
require 'auth.php';
require '../config.php';

// خروج: login.php?logout=1
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: login.php');
    exit;
}

if (!empty($_SESSION['admin'])) {
    header('Location: index.php');
    exit;
}

$error = '';
if (isset($_POST['password'])) {
    if (hash_equals($password, (string) $_POST['password'])) {
        session_regenerate_id(true);
        $_SESSION['admin'] = true;
        header('Location: index.php');
        exit;
    }
    $error = 'رمز عبور اشتباه است';
}

page_head('ورود مدیر', '../');
?>
<main class="container narrow">
    <div class="card">
        <h2>ورود به پنل مدیریت</h2>

        <?php if ($error): ?>
            <div class="alert alert-error"><?= e($error) ?></div>
        <?php endif ?>

        <form method="post">
            <div class="field">
                <label for="password">رمز عبور</label>
                <input id="password" name="password" type="password" dir="ltr" autofocus required>
            </div>
            <button class="btn-block">ورود</button>
        </form>
    </div>
</main>
<?php page_foot(); ?>
