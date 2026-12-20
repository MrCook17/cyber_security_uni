<?php
session_start();

$_SESSION["authed"] = false;
unset($_SESSION["user_id"]);
unset($_SESSION["full_name"]);
unset($_SESSION["pending_user_id"]);
unset($_SESSION["two_factor_setup_secret"]);

require_once($_SERVER['DOCUMENT_ROOT'].'/configuration/config.php');

$pdo = new PDO($db_cstr, $db_username, $db_password);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);

$username = $_POST["a"];
$password = generateHash($_POST["b"]);
$two_factor_setup = false;

$statement = $pdo->prepare("select user_id, user_name, two_factor_secret from users where user_name = ? and password = ?;");
$statement->execute(array($username, $password));
$user = $statement->fetch(PDO::FETCH_ASSOC);

if($user)
{
    $_SESSION["pending_user_id"] = $user["user_id"];
    $two_factor_setup = empty($user["two_factor_secret"]);
}

$results = array("success" => false);

if(isset($_SESSION["pending_user_id"]) && $_SESSION["pending_user_id"] != "")
{
    $results["success"] = true;
    $results["redirect"] = $two_factor_setup ? "/two_factor.php?setup=1" : "/two_factor.php";
}

echo json_encode($results);
?>
