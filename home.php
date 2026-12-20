<?php
session_start();
require_once($_SERVER['DOCUMENT_ROOT'].'/configuration/config.php');
CheckAuth();
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Logged in</title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body class="home-page">
    <main class="auth-card">
        <h1>Logged in with 2FA</h1>
        <p>Welcome, <?php echo htmlspecialchars($_SESSION["full_name"], ENT_QUOTES, 'UTF-8'); ?>.</p>
        <a class="logout-link" href="/">Log out</a>
    </main>
</body>
</html>
