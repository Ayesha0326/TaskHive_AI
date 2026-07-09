<?php
session_start();
include("../config/database.php");

$seller_id = $_SESSION['user_id'] ?? 1;

/* ---------- Average Rating ---------- */

$ratingQuery = mysqli_query($conn,"
SELECT
AVG(rating) AS avg_rating,
COUNT(id) AS total_reviews
FROM reviews
WHERE seller_id='$seller_id'
");

$ratingData = mysqli_fetch_assoc($ratingQuery);

$averageRating = number_format($ratingData['avg_rating'] ?? 0,1);
$totalReviews = $ratingData['total_reviews'] ?? 0;

/* ---------- Reviews ---------- */

$reviews = mysqli_query($conn,"
SELECT
reviews.*,
users.name
FROM reviews

LEFT JOIN users
ON reviews.buyer_id = users.id

WHERE reviews.seller_id='$seller_id'

ORDER BY reviews.id DESC
");
?>

<!DOCTYPE html>

<html>

<head>

<meta charset="UTF-8">

<title>Customer Reviews</title>

<link rel="stylesheet"
href="../assets/css/dashboard.css">

<link rel="stylesheet"
href="../assets/css/reviews.css">

</head>

<body>

<div class="dashboard">

<div class="sidebar">

<div class="logo">
<h2>TaskHive AI</h2>
</div>

<ul>

<li><a href="dashboard.php">Dashboard</a></li>

<li><a href="creategig.php">Create Gig</a></li>

<li><a href="my-gigs.php">My Gigs</a></li>

<li><a href="orders.php">Orders</a></li>

<li><a href="earnings.php">Earnings</a></li>

<li><a href="analytics.php">Analytics</a></li>

<li><a href="reviews.php" class="active">Reviews</a></li>

<li><a href="../logout.php">Logout</a></li>

</ul>

</div>

<div class="main-content">

<h1>Customer Reviews</h1>

<div class="review-summary">

<div class="rating-card">

<h2>

⭐ <?php echo $averageRating; ?>

</h2>

<p>Average Rating</p>

</div>

<div class="rating-card">

<h2>

<?php echo $totalReviews; ?>

</h2>

<p>Total Reviews</p>

</div>

</div>

<div class="review-box">

<?php

if(mysqli_num_rows($reviews)>0)
{

while($row=mysqli_fetch_assoc($reviews))
{

?>

<div class="review-item">

<div class="review-header">

<div>

<h3>

<?php echo htmlspecialchars($row['name']); ?>

</h3>

<small>

<?php

for($i=1;$i<=5;$i++)
{

if($i<=$row['rating'])
echo "⭐";
else
echo "☆";

}

?>

</small>

</div>

<span>

<?php echo date("d M Y",strtotime($row['created_at'])); ?>

</span>

</div>

<p>

<?php echo nl2br(htmlspecialchars($row['review'])); ?>

</p>

<?php

if(empty($row['reply']))
{

?>

<form
action="reply-review.php"
method="POST">

<input
type="hidden"
name="review_id"
value="<?php echo $row['id']; ?>">

<textarea
name="reply"
placeholder="Write your reply..."
required></textarea>

<button
class="reply-btn"
type="submit">

Reply

</button>

</form>

<?php

}
else
{

?>

<div class="seller-reply">

<h4>

Seller Reply

</h4>

<p>

<?php echo nl2br(htmlspecialchars($row['reply'])); ?>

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

?>

<div class="no-review">

<h2>No Reviews Yet</h2>

<p>

Customers haven't submitted any reviews yet.

</p>

</div>

<?php

}

?>

</div>

</div>

</div>

</body>

</html>