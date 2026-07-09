<?php
session_start();
include("../config/database.php");

if(!isset($_SESSION['user_id']))
{
    header("Location: ../login.php");
    exit();
}

$buyer_id = $_SESSION['user_id'];

$query = mysqli_query(
$conn,

"SELECT
wishlist.id,
gigs.id AS gig_id,
gigs.title,
gigs.price,
gigs.image,
gigs.category,
users.name AS seller_name

FROM wishlist

LEFT JOIN gigs
ON wishlist.gig_id = gigs.id

LEFT JOIN users
ON gigs.seller_id = users.id

WHERE wishlist.buyer_id='$buyer_id'

ORDER BY wishlist.id DESC"
);

?>

<!DOCTYPE html>

<html>

<head>

<meta charset="UTF-8">

<title>Wishlist</title>

<link rel="stylesheet"
href="../assets/css/dashboard.css">

<link rel="stylesheet"
href="../assets/css/wishlist.css">

</head>

<body>

<div class="dashboard">

<div class="sidebar">

<div class="logo">

<h2>TaskHive AI</h2>

</div>

<ul>

<li><a href="dashboard.php">Dashboard</a></li>

<li><a href="orders.php">My Orders</a></li>

<li><a href="wishlist.php" class="active">Wishlist</a></li>

<li><a href="messages.php">Messages</a></li>

<li><a href="settings.php">Settings</a></li>

<li><a href="../logout.php">Logout</a></li>

</ul>

</div>

<div class="main-content">

<h1>My Wishlist ❤️</h1>

<div class="wishlist-grid">

<?php

if(mysqli_num_rows($query)>0)
{

while($row=mysqli_fetch_assoc($query))
{

?>

<div class="wishlist-card">

<?php

if(!empty($row['image']))
{

?>

<img
src="../assets/uploads/gigs/<?php echo $row['image']; ?>">

<?php

}
else
{

?>

<img
src="../assets/images/no-image.png">

<?php

}

?>

<h3>

<?php echo htmlspecialchars($row['title']); ?>

</h3>

<p>

Category :
<b>

<?php echo htmlspecialchars($row['category']); ?>

</b>

</p>

<p>

Seller :
<b>

<?php echo htmlspecialchars($row['seller_name']); ?>

</b>

</p>

<h2>

$<?php echo $row['price']; ?>

</h2>

<div class="buttons">

<a
class="view-btn"
href="../gig.php?id=<?php echo $row['gig_id']; ?>">

View Gig

</a>

<a
class="remove-btn"
href="../api/remove-wishlist.php?id=<?php echo $row['id']; ?>">

Remove

</a>

</div>

</div>

<?php

}

}
else
{

?>

<div class="empty-box">

<h2>

No Wishlist Items

</h2>

<p>

Start saving your favourite gigs.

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