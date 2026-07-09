<?php
session_start();
include("../config/database.php");

if(isset($_SESSION['user_id']))
{
    $id=$_SESSION['user_id'];

    mysqli_query($conn,"
    UPDATE users
    SET
    is_online='0'
    WHERE id='$id'
    ");
}
?>