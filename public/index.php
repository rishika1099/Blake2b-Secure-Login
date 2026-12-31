<?php
require __DIR__ . '/../includes/rosette.php';

session_start();
if (!isset($_SESSION['username'], $_SESSION['fingerprint'])) {
    header('Location: registration');
    exit;
}

$title = 'Online Banking';
require __DIR__ . '/../includes/header.php';
?>
        <div class="note split">
            <div>
                <h1>Welcome to our Online Banking Website</h1>
                <p>You have logged in successfully, <?php echo htmlspecialchars($_SESSION['username']); ?>. The bank matched this fingerprint, and never needed to keep your password:</p>
                <p class="serial"><?php echo $_SESSION['fingerprint']; ?></p>
                <a class="button" href="logout">Log out</a>
            </div>
            <?php echo rosette($_SESSION['fingerprint'], 'Rosette drawn from your password fingerprint'); ?>
        </div>
<?php require __DIR__ . '/../includes/footer.php';
