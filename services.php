<?php
session_start();
include("config/database.php");

$result = mysqli_query($conn,
"SELECT gigs.*, users.name AS seller_name
FROM gigs
LEFT JOIN users
ON gigs.seller_id = users.id
ORDER BY gigs.id DESC");
?>

<?php include("includes/header.php"); ?>
<?php include("includes/navbar.php"); ?>

<section class="page-banner">

<div class="container">

<h1>Browse Services</h1>

<p>Find the perfect service for your business.</p>

</div>

</section>

<section class="marketplace">

<div class="container marketplace-container">

<!-- FILTERS -->

<div class="filters">

<h3>Filters</h3>

<form action="search.php" method="GET">

<div class="filter-box">

<label>Search</label>

<input
type="text"
name="search"
placeholder="Search service">

</div>

<div class="filter-box">

<label>Category</label>

<select name="category">

<option value="">All Categories</option>

<option value="Programming">Programming</option>

<option value="Graphics Design">Graphics Design</option>

<option value="AI Services">AI Services</option>

<option value="Marketing">Marketing</option>

<option value="Video Editing">Video Editing</option>

</select>

</div>

<button
type="submit"
class="filter-btn">

Search

</button>

</form>

</div>

<!-- SERVICES -->

<div class="services-area">

<div class="service-market-grid">

<?php

if(mysqli_num_rows($result)>0)
{

while($gig=mysqli_fetch_assoc($result))
{

?>

<div class="market-card">

<div class="market-image">

<?php
if(!empty($gig['image']))
{
?>

<img
src="assets/uploads/gigs/<?php echo htmlspecialchars($gig['image']); ?>"
alt="Gig Image">

<?php
}
else
{
?>

<img
src="assets/images/no-image.png"
alt="No Image">

<?php
}
?>

</div>

<div class="market-content">

<h3>

<?php echo htmlspecialchars($gig['title']); ?>

</h3>

<p>

<?php echo htmlspecialchars(substr($gig['description'],0,100)); ?>

...

</p>

<div class="seller-info">

<span>

<?php echo htmlspecialchars($gig['seller_name']); ?>

</span>

<span>

<?php echo htmlspecialchars($gig['category']); ?>

</span>

</div>

<div class="card-footer">

<h4>

$<?php echo $gig['price']; ?>

</h4>

<div class="gig-actions">

<a
class="view-btn"
href="gig.php?id=<?php echo $gig['id']; ?>">

View Gig

</a>

<a
class="order-btn"
href="orders/create-order.php?gig_id=<?php echo $gig['id']; ?>">

Order

</a>

<a
class="wishlist-btn"
href="api/add-wishlist.php?gig_id=<?php echo $gig['id']; ?>">

❤

</a>

</div>

</div>

</div>

</div>

<?php

}

}
else
{

?>

<h2 style="width:100%;text-align:center;color:white;">

No Services Found

</h2>

<?php

}

?>

</div>

</div>

</div>

</section>

<?php include("includes/footer.php"); ?>