<?php
session_start();
include("../config/database.php");

if(!isset($_SESSION['user_id'])){
    header("Location: ../login.php");
    exit;
}

$seller_id = $_SESSION['user_id'];

$query = mysqli_query($conn, "
SELECT o.*, g.title AS gig_title, u.name AS buyer_name
FROM orders o
JOIN gigs g ON o.gig_id = g.id
JOIN users u ON o.buyer_id = u.id
WHERE g.seller_id = '$seller_id'
ORDER BY o.id DESC
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Seller Orders</title>
<link rel="stylesheet" href="../assets/css/orders.css">
</head>

<body>

<div class="page">

<h1 class="title">Seller Orders</h1>

<table>

<tr>
<th>ID</th>
<th>Gig</th>
<th>Buyer</th>
<th>Status</th>
<th>Action</th>
</tr>

<?php while($row = mysqli_fetch_assoc($query)) { ?>

<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['gig_title']; ?></td>
<td><?php echo $row['buyer_name']; ?></td>
<td class="status"><?php echo $row['status']; ?></td>

<td>
<a class="btn accept" href="update-order.php?id=<?php echo $row['id']; ?>&status=Accepted">Accept</a>
<a class="btn progress" href="update-order.php?id=<?php echo $row['id']; ?>&status=In Progress">Progress</a>
<a class="btn complete" href="update-order.php?id=<?php echo $row['id']; ?>&status=Completed">Complete</a>
</td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>