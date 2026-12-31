<?php
require __DIR__ . '/../includes/Blake2b.php';
require __DIR__ . '/../includes/db.php';

use blake\Blake2b;

session_start();
$failed = false;
$username = '';
$hash = '';

if (field('username') !== null && field('password') !== null) {
    $con = connect('security');
    // escapes special characters, so input cannot change the query
    $username = mysqli_real_escape_string($con, $_POST['username']);

    // hash the submitted password the same way registration does, then compare
    $blake2b = new Blake2b();
    $hash = md5($blake2b->hash($_POST['password']));

    $result = mysqli_query($con, "SELECT * FROM `users` WHERE username=\"$username\" AND password=\"$hash\"");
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
require __DIR__ . '/../includes/header.php';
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
                <button class="button plain" type="button" id="inject">Fill in the injection</button>
                <p>Not registered yet? <a href="registration">Open an account</a></p>
            </form>
            <div>
                <h2 id="heading"><?php echo $failed ? 'The query that ran' : 'The query this ATM will run'; ?></h2>
                <pre>SELECT * FROM `users` WHERE username="<mark id="u"><?php echo htmlspecialchars($username); ?></mark>" AND password="<mark id="p"><?php echo $hash ?: 'BLAKE2b hash'; ?></mark>"</pre>
                <?php if ($failed) { ?>
                    <p id="hint">It returned 0 users. The database looked for someone whose name is exactly <b><?php echo htmlspecialchars($_POST['username']); ?></b>, and compared hashes instead of passwords.</p>
                <?php } else { ?>
                    <p id="hint">Type in the form. Your username is escaped, and your password is hashed before it reaches the query.</p>
                <?php } ?>
            </div>
        </div>
        <script>
            const form = document.forms.login;
            // Preview only: the server does the real escaping and hashing.
            const escapes = { '\0': '\\0', '\n': '\\n', '\r': '\\r', '\x1a': '\\Z' };
            function show() {
                const name = form.username.value;
                document.getElementById('heading').textContent = 'The query this ATM will run';
                document.getElementById('u').textContent = name.replace(/[\0\n\r\x1a\\'"]/g, c => escapes[c] || '\\' + c);
                document.getElementById('p').textContent = 'BLAKE2b hash';
                document.getElementById('hint').textContent = /['"]/.test(name)
                    ? 'The added backslash keeps your quote mark as plain text, so nothing you typed can run as part of the query.'
                    : 'Type in the form. Your username is escaped, and your password is hashed before it reaches the query.';
            }
            form.addEventListener('input', show);
            document.getElementById('inject').addEventListener('click', () => {
                form.username.value = 'a" or 1 -- ';
                form.password.value = 'anything';
                show();
            });
        </script>
<?php require __DIR__ . '/../includes/footer.php';
