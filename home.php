<?php
require './rosette.php';

$title = 'BLAKE2b Secure Login';
require './header.php';
?>
        <header class="intro">
            <h1>Same bank, two ATMs. One leaks every password.</h1>
            <p>Blake Reserve before and after a security fix. Break into the first ATM with SQL injection, then try the same trick on the second.</p>
        </header>

        <div class="pair">
            <section class="note carbon">
                <h2>Before</h2>
                <p>Pastes whatever you type straight into its database query, and keeps passwords as plain text.</p>
                <a class="button" href="bad-inj.php">Break in</a>
            </section>
            <section class="note">
                <?php echo rosette(md5('Blake Reserve')); ?>
                <h2>After</h2>
                <p>Treats your input as data, never as a command, and stores only a BLAKE2b fingerprint of each password.</p>
                <a class="button" href="registration">Open an account</a>
            </section>
        </div>
<?php require './footer.php';
