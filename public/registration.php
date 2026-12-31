<?php
require __DIR__ . '/../includes/Blake2b.php';
require __DIR__ . '/../includes/db.php';
require __DIR__ . '/../includes/rosette.php';

use blake\Blake2b;

$created = false;
$problem = '';

// If form submitted, insert values into the database.
$input = [field('username'), field('email'), field('password')];
if (!in_array(null, $input, true)) {
    $con = connect('security');
    // escapes special characters in a string
    $username = mysqli_real_escape_string($con, $_POST['username']);
    $email = mysqli_real_escape_string($con, $_POST['email']);
    $trn_date = date('Y-m-d H:i:s');

    $blake2b = new Blake2b();
    $hash = md5($blake2b->hash($_POST['password']));

    $query = "INSERT into `users` (username, password, email, trn_date) VALUES ('$username', '$hash', '$email', '$trn_date')";
    try {
        $created = mysqli_query($con, $query);
    } catch (mysqli_sql_exception $e) {
        // 1062: duplicate username, 1406: value too long for its column
        if (!in_array($e->getCode(), [1062, 1406], true)) {
            throw $e;
        }
        $problem = $e->getCode() === 1062 ? 'That username is already taken. Choose another.' : 'That username or email is too long.';
    }
}

$title = 'Registration Page';
require __DIR__ . '/../includes/header.php';
?>
        <?php if ($created) { ?>
            <div class="note split">
                <div>
                    <h1>A new login has been created for you, <?php echo htmlspecialchars($_POST['username']); ?>.</h1>
                    <p>This is all the bank stored of your password:</p>
                    <p class="serial"><?php echo $hash; ?></p>
                    <p>The rosette is drawn from that fingerprint. Change one letter of the password and you get a different one.</p>
                    <a class="button" href="login">Log in</a>
                </div>
                <?php echo rosette($hash, 'Rosette drawn from your password fingerprint'); ?>
            </div>
        <?php } else { ?>
            <div class="note split">
                <form name="registration" action="" method="post">
                    <h1>Registration</h1>
                    <?php if ($problem) { ?>
                        <p class="error" role="alert"><?php echo $problem; ?></p>
                    <?php } ?>
                    <p>Please don't use your real email or password.</p>
                    <label>Username <input type="text" name="username" maxlength="50" autocomplete="off" required></label>
                    <label>Email <input type="email" name="email" maxlength="100" autocomplete="off" placeholder="made-up@example.com" required></label>
                    <label>Password <input type="password" name="password" autocomplete="new-password" required></label>
                    <button class="button">Register</button>
                    <p>Already have an account? <a href="login">Log in</a></p>
                </form>
            </div>
        <?php } ?>
<?php require __DIR__ . '/../includes/footer.php';
