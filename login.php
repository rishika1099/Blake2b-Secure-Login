<?php
require './Blake2b.php';
require './db.php';
require './rosette.php';

use blake\Blake2b;

session_start();
$failed = false;

if (field('username') !== null && field('password') !== null) {
    $con = connect('security');
    // escapes special characters, so input cannot change the query
    $username = mysqli_real_escape_string($con, $_POST['username']);

    // hash the submitted password the same way registration does, then compare
    $blake2b = new Blake2b();
    $hash = md5($blake2b->hash($_POST['password']));

    $result = mysqli_query($con, "SELECT * FROM `users` WHERE username='$username' AND password='$hash'");
    if (mysqli_num_rows($result) === 1) {
        session_regenerate_id(true);
        $_SESSION['username'] = mysqli_fetch_assoc($result)['username'];
        $_SESSION['fingerprint'] = $hash;
        header('Location: index');
        exit;
    }
    $failed = true;
}

$title = 'Login Page';
require './header.php';
?>
        <div class="note split">
            <form name="login" action="" method="post">
                <h1>Log In</h1>
                <?php if ($failed) { ?>
                    <p class="error" role="alert">Username or password is incorrect.</p>
                <?php } ?>
                <label>Username <input type="text" name="username" autocomplete="off" required></label>
                <label>Password <input type="password" name="password" autocomplete="off" required></label>
                <button class="button">Log in</button>
                <p>Not registered yet? <a href="registration">Open an account</a></p>
            </form>
            <?php echo rosette(md5('login')); ?>
        </div>
<?php require './footer.php';
