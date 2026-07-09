<?php
session_start();
include("../config/database.php");

$seller_id = $_SESSION['user_id'] ?? 1;

$totalOrders = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT COUNT(*) total
FROM orders
WHERE seller_id='$seller_id'
"))['total'];

$completedOrders = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT COUNT(*) total
FROM orders
WHERE seller_id='$seller_id'
AND status='Completed'
"))['total'];

$totalRevenue = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT SUM(amount) total
FROM orders
WHERE seller_id='$seller_id'
AND status='Completed'
"))['total'];

$totalRevenue = $totalRevenue ?? 0;

$conversion = ($totalOrders>0)
? round(($completedOrders/$totalOrders)*100)
:0;

$profileViews = rand(300,1500);
$gigViews = rand(1000,5000);
?>

<!DOCTYPE html>
<html>

<head>

<title>Analytics</title>

<link rel="stylesheet"
href="../assets/css/dashboard.css">

<link rel="stylesheet"
href="../assets/css/analytics.css">

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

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

<h1>Analytics Dashboard</h1>

<div class="stats-grid">

<div class="card">
<h2><?php echo $profileViews; ?></h2>
<p>Profile Views</p>
</div>

<div class="card">
<h2><?php echo $gigViews; ?></h2>
<p>Gig Views</p>
</div>

<div class="card">
<h2><?php echo $totalOrders; ?></h2>
<p>Total Orders</p>
</div>

<div class="card">
<h2><?php echo $conversion; ?>%</h2>
<p>Conversion Rate</p>
</div>

</div>

<div class="chart-box">

<h2>Revenue Analytics</h2>

<canvas id="revenueChart"></canvas>

</div>

<div class="chart-box">

<h2>Orders Analytics</h2>

<canvas id="ordersChart"></canvas>

</div>

</div>

</div>

<script>

new Chart(document.getElementById("revenueChart"),{

type:"line",

data:{

labels:["Jan","Feb","Mar","Apr","May","Jun"],

datasets:[{

label:"Revenue",

data:[500,900,700,1500,1800,<?php echo $totalRevenue;?>],

borderWidth:3,

fill:false

}]

}

});

new Chart(document.getElementById("ordersChart"),{

type:"bar",

data:{

labels:["Pending","Completed"],

datasets:[{

label:"Orders",

data:[

<?php echo $totalOrders-$completedOrders;?>,

<?php echo $completedOrders;?>

],

borderWidth:1

}]

}

});

</script>

</body>

</html>