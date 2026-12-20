<?php
require_once($_SERVER['DOCUMENT_ROOT'].'/configuration/config.php');

$error = "";

if($_SERVER["REQUEST_METHOD"] == "POST")
{
    $username = isset($_POST["username"]) ? trim($_POST["username"]) : "";
    $password = isset($_POST["password"]) ? $_POST["password"] : "";

    if($username == "" || $password == "")
    {
        $error = "Please complete every field.";
    }
    else
    {
        $pdo = new PDO($db_cstr, $db_username, $db_password);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $pdo->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);

        $statement = $pdo->prepare("select user_id from users where user_name = ?;");
        $statement->execute(array($username));

        if($statement->fetch())
        {
            $error = "That username is already in use.";
        }
        else
        {
            $sql = "insert into users (user_name, password) values (:user_name, :password);";

            $statement = $pdo->prepare($sql);
            $statement->execute(array(
                ":user_name" => $username,
                ":password" => generateHash($password)
            ));

            header('Location: /?created=1');
            exit;
        }
    }
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Create new user</title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body class="signup-page">
    <main class="auth-card">
        <h1>Create new user</h1>

        <?php if($error != "") { ?>
            <div class="error" role="alert"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></div>
        <?php } ?>

        <form method="post" action="/signup.php">
            <div class="field">
                <label for="username">Username</label>
                <input id="username" name="username" type="text" autocomplete="username" required autofocus value="<?php echo isset($username) ? htmlspecialchars($username, ENT_QUOTES, 'UTF-8') : ''; ?>">
            </div>
            <div class="field">
                <label for="password">Password</label>
                <input id="password" name="password" type="password" autocomplete="new-password" required>
            </div>
            <button type="submit">Create user</button>
        </form>

        <a class="back-link" href="/">Back to sign in</a>
    </main>
</body>
</html>
