<?php
session_start();
include("../config/database.php");

if(!isset($_SESSION['user_id']))
{
    header("Location: ../login.php");
    exit;
}

$id = $_GET['id'] ?? 0;
$user_id = $_SESSION['user_id'];

mysqli_query($conn,"
UPDATE notifications
SET is_read=1
WHERE id='$id' AND user_id='$user_id'
");

header("Location: fetch.php");
exit;
?>