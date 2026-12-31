<?php
// Prints every row the vulnerable login query returned.
session_start();
if (!isset($_SESSION['bad_rows'], $_SESSION['bad_query'])) {
    header('Location: bad-inj.php');
    exit;
}

$title = 'Online Banking';
$carbon = true;
require __DIR__ . '/../includes/header.php';
$count = count($_SESSION['bad_rows']);
?>
        <div class="note split">
            <div>
                <h1>Welcome to our Online Banking Website</h1>
                <p><?php echo $count === 1 ? 'The query returned one user.' : "The query returned $count users, passwords included."; ?></p>
                <table>
                    <tr><th>Username</th><th>Password</th></tr>
                    <?php foreach ($_SESSION['bad_rows'] as [$user, $pass]) {
                        echo '<tr><td>' . htmlspecialchars($user) . '</td><td>' . htmlspecialchars($pass) . "</td></tr>\n";
                    } ?>
                </table>
            </div>
            <div>
                <h2>The query that ran</h2>
                <pre><?php echo htmlspecialchars($_SESSION['bad_query']); ?></pre>
                <p>Now try the same username at the ATM that escapes its input.</p>
                <a class="button" href="login">Try the fixed ATM</a>
                <a class="button plain" href="logout">Log out</a>
            </div>
        </div>
<?php require __DIR__ . '/../includes/footer.php';
