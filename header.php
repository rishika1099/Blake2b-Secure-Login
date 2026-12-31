<?php
// Set $title, and optionally $carbon = true for the vulnerable bank's look.
$carbon = $carbon ?? false;
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex">
    <title><?php echo $title; ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Barlow:wght@400;500;600&family=Bodoni+Moda:opsz,wght@6..96,700&family=Courier+Prime:wght@400;700&display=swap">
    <link rel="stylesheet" href="css/style.css">
</head>

<body<?php echo $carbon ? ' class="carbon"' : ''; ?>>
    <p class="notice">Class demo, not a real bank. Use a made-up email and password.</p>
    <nav>
        <a class="brand" href="./"><?php echo $carbon ? 'Carbon Copy Bank' : 'Blake Reserve'; ?></a>
        <span>
            <a href="login">Secure bank</a>
            <a href="bad-inj.php">Vulnerable bank</a>
        </span>
    </nav>
    <main>
