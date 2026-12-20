<?php
session_start();
session_destroy();
session_start();
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sign in</title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body class="login-page">
    <main class="auth-card">
        <?php if(isset($_GET["created"])) { ?>
            <div class="success-message" role="status">Account created. You can now sign in.</div>
        <?php } ?>

        <form id="login-form">
            <div class="field">
                <label for="inputEmail">Username</label>
                <input type="text" id="inputEmail" name="username" autocomplete="username" required autofocus>
            </div>
            <div class="field">
                <label for="inputPassword">Password</label>
                <input type="password" id="inputPassword" name="password" autocomplete="current-password" required>
            </div>
            <button id="login-button" type="submit">Sign in</button>
            <div class="wrong-password" role="alert" aria-live="polite"></div>
        </form>
        <a class="secondary-button" href="/signup.php">Create new user</a>
    </main>

    <script src="/js/vendor/jquery-1.11.2.min.js"></script>
    <script>
        $(document).ready(function()
        {
            $('#login-form').submit(function(event)
            {
                event.preventDefault();
                $('.wrong-password').hide();
                $('#login-button').prop('disabled', true).text('Signing in...');

                $.post('/includes/php/functions/loginuser.php', {
                    a: $('#inputEmail').val(),
                    b: $('#inputPassword').val()
                }, function(returndata)
                {
                    if(returndata.success == true)
                    {
                        window.location.href = returndata.redirect;
                    }
                    else
                    {
                        $('.wrong-password').text('Login error').show();
                        $('#login-button').prop('disabled', false).text('Sign in');
                    }
                }, 'json').fail(function()
                {
                    $('.wrong-password').text('Login error').show();
                    $('#login-button').prop('disabled', false).text('Sign in');
                });
            });
        });
    </script>
</body>
</html>
