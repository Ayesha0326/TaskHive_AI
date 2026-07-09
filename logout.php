<?php
session_start();
include("config/database.php");

if(isset($_SESSION['user_id']))
{
    $id = $_SESSION['user_id'];

    mysqli_query($conn,"
        UPDATE users
        SET is_online='0'
        WHERE id='$id'
    ");
}

$_SESSION = array();

if (ini_get("session.use_cookies"))
{
    $params = session_get_cookie_params();

    setcookie(
        session_name(),
        '',
        time()-42000,
        $params["path"],
        $params["domain"],
        $params["secure"],
        $params["httponly"]
    );
}

session_destroy();

header("Location: login.php");
exit;
?>