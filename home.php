<?php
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
                <h2>After</h2>
                <p>Treats your input as data, never as a command, and stores only a BLAKE2b fingerprint of each password.</p>
                <a class="button" href="login">Try to break in</a>
            </section>
        </div>

        <div class="split explain">
            <section>
                <h2>What is SQL injection?</h2>
                <p>Websites use a language called SQL to ask their database questions, such as "is there a user with this name and password?"</p>
                <p>If a site pastes what you type straight into that question, you can type SQL instead of a name and change what it asks. ATM 01 can be tricked into asking for every user at once.</p>
                <p><b>What stops it:</b> ATM 02 escapes your input, so the database reads it as plain text and never as a command.</p>
            </section>
            <section>
                <h2>What is BLAKE2b?</h2>
                <p>A hash function. It turns any text into a fixed-length code, like a fingerprint. The same password always gives the same code, but there is no way to run it backwards.</p>
                <p>ATM 02 stores a code made with BLAKE2b instead of your password. When you log in, it hashes what you typed and compares the two codes.</p>
                <p><b>What it protects:</b> it does not stop SQL injection. It means that if the database ever leaks, the passwords are not sitting there to read.</p>
            </section>
        </div>
<?php require './footer.php';
