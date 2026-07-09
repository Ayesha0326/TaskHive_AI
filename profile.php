<?php
include("config/database.php");

$id = $_GET['id'] ?? 1;

$query = mysqli_query(
$conn,
"SELECT * FROM users WHERE id='$id'"
);

$user = mysqli_fetch_assoc($query);

if(!$user){
die("User Not Found");
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Profile</title>

<link rel="stylesheet"
href="assets/css/style.css">

<link rel="stylesheet"
href="assets/css/gig.css">

<style>

.profile-container{
max-width:1000px;
margin:50px auto;
background:#1b4332;
padding:40px;
border-radius:20px;
color:white;
}

.profile-img{
width:150px;
height:150px;
border-radius:50%;
background:#22c55e;
display:flex;
align-items:center;
justify-content:center;
font-size:50px;
margin-bottom:20px;
}

</style>

</head>

<body>

<?php include("includes/navbar.php"); ?>

<div class="profile-container">

<div class="profile-img">
👤
</div>

<h1>
<?php echo $user['name']; ?>
</h1>

<br>

<p>
Email:
<?php echo $user['email']; ?>
</p>

<br>

<h3>About Seller</h3>

<p>
Professional freelancer on TaskHive AI platform.
</p>

<br>

<h3>Skills</h3>

<p>
Web Development, UI/UX, AI Solutions
</p>

</div>

<?php include("includes/footer.php"); ?>

</body>
</html>