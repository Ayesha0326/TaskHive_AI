<?php
session_start();
include("../config/database.php");

if(!isset($_SESSION['user_id'])){
    header("Location: ../login.php");
    exit;
}

if(isset($_GET['id']) && isset($_GET['status']))
{
    $id = $_GET['id'];
    $status = $_GET['status'];

    // 🔥 UPDATED ALLOWED STATUSES
    $allowed = ['Accepted', 'Completed', 'In Progress'];

    if(!in_array($status, $allowed))
    {
        die("Invalid status");
    }

    mysqli_query($conn, "
        UPDATE orders 
        SET status='$status' 
        WHERE id='$id'
    ");

    header("Location: orders.php");
    exit;
}
?>