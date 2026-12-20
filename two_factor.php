<?php
session_start();

require_once($_SERVER['DOCUMENT_ROOT'].'/configuration/config.php');
require_once($_SERVER['DOCUMENT_ROOT'].'/includes/php/libraries/GoogleAuthenticator.php');

if(!isset($_SESSION["pending_user_id"]) || $_SESSION["pending_user_id"] == "")
{
    if(isset($_SESSION["authed"]) && $_SESSION["authed"] == true)
    {
        header('Location: /home.php');
    }
    else
    {
        header('Location: /');
    }
    exit;
}

$pdo = new PDO($db_cstr, $db_username, $db_password);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);

$statement = $pdo->prepare("select user_id, user_name, two_factor_secret from users where user_id = ?;");
$statement->execute(array($_SESSION["pending_user_id"]));
$user = $statement->fetch(PDO::FETCH_ASSOC);

if(!$user)
{
    header('Location: /');
    exit;
}

$google_authenticator = new PHPGangsta_GoogleAuthenticator();
$stored_secret = trim((string)$user["two_factor_secret"]);
$is_setup = ($stored_secret == "");
$error = "";

if($is_setup)
{
    if(!isset($_SESSION["two_factor_setup_secret"]) || $_SESSION["two_factor_setup_secret"] == "")
    {
        $_SESSION["two_factor_setup_secret"] = $google_authenticator->createSecret();
    }
    $secret = $_SESSION["two_factor_setup_secret"];
}
else
{
    unset($_SESSION["two_factor_setup_secret"]);
    $secret = $stored_secret;
}

if($_SERVER["REQUEST_METHOD"] == "POST")
{
    $code = isset($_POST["code"]) ? trim($_POST["code"]) : "";

    if(preg_match('/^[0-9]{6}$/', $code) && $google_authenticator->verifyCode($secret, $code, 2))
    {
        if($is_setup)
        {
            $statement = $pdo->prepare("update users set two_factor_secret = ? where user_id = ?;");
            $statement->execute(array($secret, $user["user_id"]));
        }

        session_regenerate_id(true);
        $_SESSION["user_id"] = $user["user_id"];
        $_SESSION["full_name"] = $user["user_name"];
        $_SESSION["authed"] = true;

        unset($_SESSION["pending_user_id"]);
        unset($_SESSION["two_factor_setup_secret"]);

        header('Location: /home.php');
        exit;
    }

    $error = "The code was not correct. Please try again.";
}

$issuer = isset($_SESSION["page_title"]) ? $_SESSION["page_title"] : "JCB";
$account = $user["user_name"];
$otpauth_uri = "otpauth://totp/" . rawurlencode($issuer) . ":" . rawurlencode($account) . "?secret=" . rawurlencode($secret) . "&issuer=" . rawurlencode($issuer) . "&digits=6&period=30";
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo $is_setup ? "Set up two-factor authentication" : "Two-factor authentication"; ?></title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body class="two-factor-page">
    <main class="auth-card">
        <div class="brand">
            <h1><?php echo $is_setup ? "Set up two-factor authentication" : "Enter your authentication code"; ?></h1>
            <?php if($is_setup) { ?>
                <p>Scan this QR code with your authenticator.</p>
            <?php } else { ?>
                <p>Enter the current 6-digit code from your authenticator app to finish signing in.</p>
            <?php } ?>
        </div>

        <?php if($is_setup) { ?>
            <div class="setup-copy">
                <div id="qrcode" class="qr-code" aria-label="Authenticator setup QR code"></div>
                <span class="secret-label">Manual setup key</span>
                <div class="secret"><?php echo htmlspecialchars($secret, ENT_QUOTES, 'UTF-8'); ?></div>
            </div>
        <?php } ?>

        <form method="post" action="/two_factor.php">
            <div class="field">
                <label for="code">6-digit authentication code</label>
                <input id="code" name="code" type="text" inputmode="numeric" pattern="[0-9]{6}" maxlength="6" autocomplete="one-time-code" required autofocus>
            </div>
            <button type="submit"><?php echo $is_setup ? "Confirm and finish setup" : "Verify code"; ?></button>
        </form>

        <?php if($error != "") { ?>
            <div class="error" role="alert"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></div>
        <?php } ?>

        <a class="back-link" href="/">Back to sign in</a>
    </main>

    <?php if($is_setup) { ?>
        <script src="/js/vendor/qrcode.min.js"></script>
        <script>
            new QRCode(document.getElementById("qrcode"), {
                text: <?php echo json_encode($otpauth_uri); ?>,
                width: 180,
                height: 180,
                correctLevel: QRCode.CorrectLevel.M
            });
        </script>
    <?php } ?>
</body>
</html>
