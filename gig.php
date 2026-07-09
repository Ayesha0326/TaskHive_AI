<?php
error_reporting(E_ALL);
ini_set('display_errors',1);

session_start();

include("config/database.php");

$id = $_GET['id'] ?? 0;

$query = mysqli_query($conn,"
SELECT
gigs.*,
users.name AS seller_name

FROM gigs

LEFT JOIN users
ON gigs.seller_id=users.id

WHERE gigs.id='$id'
");

if(!$query)
{
    die(mysqli_error($conn));
}

$gig=mysqli_fetch_assoc($query);

if(!$gig)
{
    die("Gig Not Found");
}

/* Reviews */

$reviews=mysqli_query($conn,"
SELECT
reviews.*,
users.name

FROM reviews

LEFT JOIN users
ON reviews.buyer_id=users.id

WHERE reviews.gig_id='$id'

ORDER BY reviews.id DESC
");
?>

<!DOCTYPE html>

<html>

<head>

<meta charset="UTF-8">

<title>

<?php echo htmlspecialchars($gig['title']); ?>

</title>

<link rel="stylesheet"
href="assets/css/style.css">

<link rel="stylesheet"
href="assets/css/gig.css">

</head>

<body>

<?php include("includes/navbar.php"); ?>

<div class="gig-container">

<div class="gig-left">

<img
class="gig-image"
src="assets/uploads/gigs/<?php echo htmlspecialchars($gig['image']); ?>"
alt="Gig">

<h1>

<?php echo htmlspecialchars($gig['title']); ?>

</h1>

<span class="category">

<?php echo htmlspecialchars($gig['category']); ?>

</span>

<p class="description">

<?php echo nl2br(htmlspecialchars($gig['description'])); ?>

</p>

<h2 class="review-title">

⭐ Customer Reviews

</h2>

<?php

if(mysqli_num_rows($reviews)>0)
{

while($row=mysqli_fetch_assoc($reviews))
{

?>

<div class="review-card">

<h3>

<?php echo htmlspecialchars($row['name']); ?>

</h3>

<p>

<?php

for($i=1;$i<=5;$i++)
{

echo ($i<=$row['rating']) ? "⭐" : "☆";

}

?>

</p>

<p>

<?php echo htmlspecialchars($row['review']); ?>

</p>

<?php

if(!empty($row['reply']))
{

?>

<div class="seller-reply">

<strong>

Seller Reply

</strong>

<p>

<?php echo htmlspecialchars($row['reply']); ?>

</p>

</div>

<?php

}

?>

</div>

<?php

}

}
else
{

echo "<p>No Reviews Yet.</p>";

}

?>

</div>

<div class="gig-right">

<div class="order-card">

<div class="price-box">

<h2>

$<?php echo $gig['price']; ?>

</h2>

<p>Starting Price</p>

</div>

<div class="seller-box">

<p class="label">

Seller

</p>

<h3>

<?php echo htmlspecialchars($gig['seller_name']); ?>

</h3>

</div>

<hr>

<div class="delivery-box">

<p class="label">

Delivery Time

</p>

<h3>

<?php echo $gig['delivery_days']; ?> Days

</h3>

</div>

<hr>

<div class="button-group">

<a
href="orders/create-order.php?gig_id=<?php echo $gig['id']; ?>"
class="order-btn">

Order Now

</a>

<a
href="api/add-wishlist.php?gig_id=<?php echo $gig['id']; ?>"
class="wishlist-btn">

❤ Add to Wishlist

</a>

<a
href="chat/messages.php?seller=<?php echo $gig['seller_id']; ?>"
class="contact-btn">

Contact Seller

</a>

</div>

</div>

</div>

</div>

</div>

<?php include("includes/footer.php"); ?>

</body>

</html>