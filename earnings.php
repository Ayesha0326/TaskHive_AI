<?php
session_start();
include("../config/database.php");

$seller_id = $_SESSION['user_id'] ?? 1;

$total = mysqli_query($conn,"
SELECT SUM(amount) AS total
FROM orders
WHERE seller_id='$seller_id'
AND status='Completed'
");

$data = mysqli_fetch_assoc($total);

$total_earnings = $data['total'] ?? 0;
?>

<!DOCTYPE html>
<html>

<head>

<title>Earnings</title>

<link rel="stylesheet"
href="../assets/css/dashboard.css">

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

<li><a href="reviews.php">Reviews</a></li>

<li><a href="../logout.php">Logout</a></li>

</ul>

</div>

<div class="main-content">

<h1>Earnings</h1>

<div class="stats-grid">

<div class="card">

<h2>

$<?php echo number_format($total_earnings,2); ?>

</h2>

<p>Total Earnings</p>

</div>

<div class="card">

<h2>$850</h2>

<p>This Month</p>

</div>

<div class="card">

<h2>$250</h2>

<p>Pending Clearance</p>

</div>

<div class="card">

<h2>$600</h2>

<p>Available Balance</p>

</div>

</div>

<div class="section">

<h2>Recent Payments</h2>

<table>

<tr>

<th>Order</th>

<th>Amount</th>

<th>Status</th>

</tr>

<?php

$payments = mysqli_query($conn,"
SELECT *
FROM orders
WHERE seller_id='$seller_id'
ORDER BY id DESC
LIMIT 10
");

while($row = mysqli_fetch_assoc($payments))
{

?>

<tr>

<td>#<?php echo $row['id']; ?></td>

<td>$<?php echo $row['amount']; ?></td>

<td><?php echo $row['status']; ?></td>

</tr>

<?php } ?>

</table>

</div>

</div>

</div>

</body>
</html>