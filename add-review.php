<?php
session_start();
include("../config/database.php");

$buyer_id = $_SESSION['user_id'] ?? 1;

$order_id = $_GET['order_id'] ?? 0;

$query = mysqli_query($conn,"
SELECT
orders.*,
gigs.title
FROM orders
LEFT JOIN gigs
ON orders.gig_id=gigs.id
WHERE orders.id='$order_id'
");

$order = mysqli_fetch_assoc($query);

if(!$order)
{
    die("Order Not Found");
}

$message="";

if(isset($_POST['submit_review']))
{

    $rating = (int)$_POST['rating'];

    $review = mysqli_real_escape_string(
        $conn,
        $_POST['review']
    );

    $gig_id = $order['gig_id'];

    $seller_id = $order['seller_id'];

    $check = mysqli_query($conn,"
    SELECT id
    FROM reviews
    WHERE order_id='$order_id'
    ");

    if(mysqli_num_rows($check)>0)
    {
        $message="You have already reviewed this order.";
    }
    else
    {

        mysqli_query($conn,"
        INSERT INTO reviews
        (
        order_id,
        gig_id,
        buyer_id,
        seller_id,
        rating,
        review
        )

        VALUES
        (

        '$order_id',

        '$gig_id',

        '$buyer_id',

        '$seller_id',

        '$rating',

        '$review'

        )
        ");

        header("Location: orders.php");

        exit();

    }

}
?>

<!DOCTYPE html>

<html>

<head>

<title>Leave Review</title>

<link rel="stylesheet"
href="../assets/css/dashboard.css">

<link rel="stylesheet"
href="../assets/css/reviews.css">

</head>

<body>

<div class="dashboard">

<div class="main-content">

<h1>Leave Review</h1>

<h3>

Gig :

<?php echo $order['title']; ?>

</h3>

<br>

<?php

if($message!="")
{

?>

<div class="success-msg">

<?php echo $message; ?>

</div>

<br>

<?php

}

?>

<form method="POST">

<label>

Rating

</label>

<select
name="rating"
required>

<option value="5">

★★★★★ Excellent

</option>

<option value="4">

★★★★ Very Good

</option>

<option value="3">

★★★ Good

</option>

<option value="2">

★★ Fair

</option>

<option value="1">

★ Poor

</option>

</select>

<br><br>

<textarea

name="review"

rows="7"

placeholder="Write your review..."

required>

</textarea>

<br><br>

<button

type="submit"

name="submit_review"

class="reply-btn">

Submit Review

</button>

</form>

</div>

</div>

</body>

</html>