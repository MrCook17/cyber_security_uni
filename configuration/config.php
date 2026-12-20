<?php
if (session_status() === PHP_SESSION_NONE)
{
    session_start();
}

$_SESSION["page_title"] = "2fa";


$db_host = "127.0.0.1";
$db_username = "root";
$db_password = "";
$db_name = "cyber_security_uni";


$db_cstr = "mysql:host=" . $db_host . ";dbname=" . $db_name;

function generateHash($plainText)
{
    $salt = sha1(md5($plainText));
    return sha1(md5($plainText . $salt));
}

function CheckAuth()
{
    if(!isset($_SESSION["authed"]) || $_SESSION["authed"] !== true)
    {
        header('Location: /');
        exit;
    }
}
?>
