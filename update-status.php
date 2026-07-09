<?php
session_start();
include("../config/database.php");

if(isset($_SESSION['user_id']))
{
    $user_id=$_SESSION['user_id'];

    mysqli_query($conn,"
    UPDATE users
    SET
    is_online='1',
    last_activity=NOW()
    WHERE id='$user_id'
    ");
}
?>