<?php
session_start();
include("../config/database.php");

if(!isset($_SESSION['user_id']))
{
    header("Location: ../login.php");
    exit;
}

$sender_id = $_SESSION['user_id'];

$receiver_id = intval($_POST['receiver_id']);

$message = mysqli_real_escape_string($conn, trim($_POST['message']));

if($receiver_id > 0 && $message != "")
{
    mysqli_query($conn,"
    INSERT INTO messages
    (
        sender_id,
        receiver_id,
        message
    )
    VALUES
    (
        '$sender_id',
        '$receiver_id',
        '$message'
    )
    ");
}

header("Location: messages.php?user=".$receiver_id);
exit;
?>