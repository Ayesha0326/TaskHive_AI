<?php
session_start();
include("../config/database.php");

$seller_id = $_SESSION['user_id'] ?? 1;

$result = mysqli_query(
$conn,
"SELECT * FROM gigs WHERE seller_id='$seller_id' ORDER BY id DESC"
);
if(!$result){
    die("SQL Error: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>My Gigs</title>

<link rel="stylesheet"
href="../assets/css/dashboard.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

</head>

<body>

<div class="dashboard">

<div class="sidebar">

<div class="logo">
<h2>TaskHive AI</h2>
</div>

<ul>

<li>
<a href="dashboard.php">
<i class="fas fa-chart-line"></i>
Dashboard
</a>
</li>

<li>
<a href="creategig.php">
<i class="fas fa-plus-circle"></i>
Create Gig
</a>
</li>

<li>
<a href="my-gigs.php">
<i class="fas fa-briefcase"></i>
My Gigs
</a>
</li>

<li>
<a href="../logout.php">
<i class="fas fa-sign-out-alt"></i>
Logout
</a>
</li>

</ul>

</div>

<div class="main-content">

<div class="topbar">

<h1>My Gigs</h1>

<a href="creategig.php" class="create-btn">
+ Create Gig
</a>

</div>

<div class="section">

<table>

<tr>
<th>Image</th>
<th>Title</th>
<th>Category</th>
<th>Price</th>
<th>Delivery</th>
<th>Action</th>
</tr>

<?php
while($gig = mysqli_fetch_assoc($result))
{
?>

<tr>

<td>

<img
src="../assets/uploads/gigs/<?php echo $gig['image']; ?>"
width="80"
height="60"
style="border-radius:8px;object-fit:cover;">

</td>

<td>
<?php echo $gig['title']; ?>
</td>

<td>
<?php echo $gig['category']; ?>
</td>

<td>
$<?php echo $gig['price']; ?>
</td>

<td>
<?php echo $gig['delivery_days']; ?> Days
</td>

<td>

<a
href="edit-gig.php?id=<?php echo $gig['id']; ?>"
class="edit-btn">
Edit
</a>

<a
href="delete-gig.php?id=<?php echo $gig['id']; ?>"
class="delete-btn"
onclick="return confirm('Delete this gig?')">
Delete
</a>

</td>

</tr>

<?php
}
?>

</table>

</div>

</div>

</div>

</body>
</html>