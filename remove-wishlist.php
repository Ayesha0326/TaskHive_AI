<?php

session_start();
include("../config/database.php");

if(!isset($_SESSION['user_id']))
{
    header("Location: ../login.php");
    exit();
}

$buyer_id = $_SESSION['user_id'];

$id = $_GET['id'] ?? 0;

mysqli_query(
$conn,
"DELETE FROM wishlist
WHERE id='$id'
AND buyer_id='$buyer_id'"
);

header("Location: ../buyer/wishlist.php");
exit();

?>