<?php
// Set $title, and optionally $carbon = true for the vulnerable ATM's look.
$carbon = $carbon ?? false;
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex">
    <title><?php echo $title; ?></title>
    <link rel="icon" href="favicon.svg" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Press+Start+2P&family=VT323&display=swap">
    <link rel="stylesheet" href="css/style.css">
</head>

<body<?php echo $carbon ? ' class="carbon"' : ''; ?>>
    <p class="notice">Class demo, not a real bank. Use a made-up email and password.</p>
    <nav>
        <a class="brand" href="./">Blake Reserve</a>
        <span>
            <a href="bad-inj.php">ATM 01: before</a>
            <a href="login">ATM 02: after</a>
        </span>
    </nav>
    <main>
