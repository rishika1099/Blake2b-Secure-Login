<?php
// DELIBERATELY VULNERABLE, for the SQL injection demo only.
// It connects as a database user that can read nothing but the made-up users in baddb.
require __DIR__ . '/../includes/db.php';

session_start();
$error = '';

if (field('username') !== null && field('password') !== null) {
    $con = connect('baddb');
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Raw input goes straight into the query, and passwords are stored as plain text.
    $query = "SELECT * FROM `users` WHERE username=\"$username\" AND password=\"$password\"";
    try {
        // Read a few short rows at most, so a crafted query cannot exhaust memory.
        $result = mysqli_query($con, $query, MYSQLI_USE_RESULT);
        $rows = [];
        while (count($rows) < 20 && $row = mysqli_fetch_assoc($result)) {
            $rows[] = [substr((string) $row['username'], 0, 100), substr((string) $row['password'], 0, 100)];
        }
        if ($rows) {
            $_SESSION['bad_rows'] = $rows;
            $_SESSION['bad_query'] = substr($query, 0, 500);
            header('Location: bad-inj-show.php');
            exit;
        }
        $error = 'Username or password is incorrect.';
    } catch (mysqli_sql_exception $e) {
        $error = $e->getMessage();
    }
}

$title = 'Login Page';
$carbon = true;
require __DIR__ . '/../includes/header.php';
?>
        <div class="note split">
            <form name="login" action="" method="post">
                <h1>Log In</h1>
                <?php if ($error) { ?>
                    <p class="error" role="alert"><?php echo htmlspecialchars($error, ENT_SUBSTITUTE | ENT_QUOTES); ?></p>
                <?php } ?>
                <label>Username <input type="text" name="username" autocomplete="off" required></label>
                <label>Password <input type="text" name="password" autocomplete="off" required></label>
                <button class="button">Log in</button>
                <button class="button plain" type="button" id="inject">Fill in the injection</button>
            </form>
            <div>
                <h2>The query this ATM will run</h2>
                <pre>SELECT * FROM `users` WHERE username="<mark id="u"></mark>" AND password="<mark id="p"></mark>"</pre>
                <p id="hint">Type in the form and watch your text land inside the query.</p>
            </div>
        </div>
        <script>
            const form = document.forms.login;
            const hint = document.getElementById('hint');
            const plainHint = hint.textContent;
            function show() {
                document.getElementById('u').textContent = form.username.value;
                document.getElementById('p').textContent = form.password.value;
                hint.textContent = form.username.value.includes('"')
                    ? 'Your quote mark closed the bank\'s own. Everything after it now runs as part of the query.'
                    : plainHint;
            }
            form.addEventListener('input', show);
            document.getElementById('inject').addEventListener('click', () => {
                form.username.value = 'a" or 1 -- ';
                form.password.value = 'anything';
                show();
            });
            show();
        </script>
<?php require __DIR__ . '/../includes/footer.php';
