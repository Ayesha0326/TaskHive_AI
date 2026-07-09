<?php

session_start();
include("../config/database.php");

if(!isset($_SESSION['user_id']))
{
    header("Location: ../login.php");
    exit();
}

$buyer_id = $_SESSION['user_id'];

$gig_id = $_GET['gig_id'] ?? 0;

if($gig_id == 0)
{
    die("Invalid Gig");
}

/* Check if already exists */

$check = mysqli_query(
$conn,
"SELECT id
FROM wishlist
WHERE buyer_id='$buyer_id'
AND gig_id='$gig_id'"
);

if(mysqli_num_rows($check)==0)
{

    mysqli_query(
    $conn,
    "INSERT INTO wishlist
    (
    buyer_id,
    gig_id
    )

    VALUES
    (
    '$buyer_id',
    '$gig_id'
    )"
    );

}

header("Location: ../buyer/wishlist.php");
exit();

?>