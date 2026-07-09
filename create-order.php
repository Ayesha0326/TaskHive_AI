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

/* Get Gig Details */

$gig = mysqli_query(
$conn,
"SELECT * FROM gigs WHERE id='$gig_id'"
);

if(mysqli_num_rows($gig)==0)
{
    die("Gig Not Found");
}

$data = mysqli_fetch_assoc($gig);

$seller_id = $data['seller_id'];
$amount = $data['price'];

/* Buyer cannot order own gig */

if($buyer_id == $seller_id)
{
    die("You cannot order your own gig.");
}

/* Prevent duplicate pending order */

$check = mysqli_query(
$conn,
"SELECT id
FROM orders
WHERE buyer_id='$buyer_id'
AND gig_id='$gig_id'
AND status='Pending'"
);

if(mysqli_num_rows($check)>0)
{
    die("You already have a pending order for this gig.");
}

/* Create Order */

$order = mysqli_query(
$conn,
"INSERT INTO orders
(
buyer_id,
seller_id,
gig_id,
amount,
status
)

VALUES
(
'$buyer_id',
'$seller_id',
'$gig_id',
'$amount',
'Pending'
)"
);

if($order)
{

    /* Notification for Seller */

    $title = "New Order";

    $message = "You have received a new order for '".$data['title']."'.";

    mysqli_query(
    $conn,
    "INSERT INTO notifications
    (
    user_id,
    title,
    message,
    type
    )

    VALUES
    (
    '$seller_id',
    '$title',
    '$message',
    'order'
    )"
    );

    header("Location: ../buyer/orders.php?success=1");
    exit();

}
else
{

    echo "Database Error : ".mysqli_error($conn);

}

?>