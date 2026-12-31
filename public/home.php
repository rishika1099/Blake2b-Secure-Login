<?php
require __DIR__ . '/../includes/Blake2b.php';

use blake\Blake2b;

$blake2b = new Blake2b();
$title = 'BLAKE2b Secure Login';
require __DIR__ . '/../includes/header.php';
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
                <h3>Example</h3>
                <p>Type <b>alice</b> and the database looks for alice, then checks the password:</p>
                <pre>WHERE username="<mark>alice</mark>" AND password="<mark>guess</mark>"</pre>
                <p>Type <b>a" or 1 -- </b> and the question changes:</p>
                <pre>WHERE username="<mark>a" or 1 -- </mark><s>" AND password="guess"</s></pre>
                <ol>
                    <li>The <b>"</b> ends the name early.</li>
                    <li><b>or 1</b> means "or true", so every user matches.</li>
                    <li><b>--</b> tells the database to ignore the rest of the line, including the password check.</li>
                </ol>
                <p><b>What stops it:</b> ATM 02 escapes your input, so the database reads it as plain text and never as a command.</p>
            </section>
            <section>
                <h2>What is BLAKE2b?</h2>
                <p>A hash function. It turns any text into a fixed-length code, like a fingerprint. The same password always gives the same code, but there is no way to run it backwards.</p>
                <h3>Example</h3>
                <?php foreach (['happy', 'happy1'] as $example) { ?>
                    <p>Hash <b><?php echo $example; ?></b> and you get:</p>
                    <pre><?php echo bin2hex($blake2b->hash($example)); ?></pre>
                <?php } ?>
                <p>One extra character changes the whole code. Inside, BLAKE2b does this:</p>
                <ol>
                    <li>Cuts the text into 128-byte blocks, filling any gap with zeros.</li>
                    <li>Scrambles each block with 12 rounds of adding, flipping and rotating bits.</li>
                    <li>Outputs the final scrambled state as the code. Here it is always 64 characters, however long the text was.</li>
                </ol>
                <p>ATM 02 stores a code made with BLAKE2b instead of your password. When you log in, it hashes what you typed and compares the two codes.</p>
                <p><b>What it protects:</b> it does not stop SQL injection. It means that if the database ever leaks, the passwords are not sitting there to read.</p>
            </section>
        </div>

        <section class="summary">
            <h2>Why ATM 02 needs both</h2>
            <p>Escaping keeps attackers out. Hashing limits the damage if they get in anyway.</p>
            <table>
                <tr><th>If a bank uses</th><th>Attack</th><th>If the database leaks</th></tr>
                <tr><td>Neither (ATM 01)</td><td>Works</td><td>Passwords are readable</td></tr>
                <tr><td>Only hashing</td><td>Still works</td><td>Only hashes are visible</td></tr>
                <tr><td>Only escaping</td><td>Blocked</td><td>Passwords are readable</td></tr>
                <tr><td>Both (ATM 02)</td><td>Blocked</td><td>Only hashes are visible</td></tr>
            </table>
        </section>
<?php require __DIR__ . '/../includes/footer.php';
