

<?php
session_start();
include("../config/database.php");

$message = "";

if(isset($_POST['create_gig']))
{
    $title = mysqli_real_escape_string($conn,$_POST['title']);
    $category = mysqli_real_escape_string($conn,$_POST['category']);
    $price = $_POST['price'];
    $delivery_days = $_POST['delivery_days'];
    $description = mysqli_real_escape_string($conn,$_POST['description']);

    $image = "";

    if(isset($_FILES['image']) && $_FILES['image']['name'] != "")
    {
        $image = time() . "_" . $_FILES['image']['name'];

        move_uploaded_file(
            $_FILES['image']['tmp_name'],
            "../assets/uploads/gigs/".$image
        );
    }

    $seller_id = $_SESSION['user_id'] ?? 1;

    $query = "INSERT INTO gigs
    (seller_id,title,category,price,delivery_days,description,image)
    VALUES
    ('$seller_id','$title','$category','$price','$delivery_days','$description','$image')";

    if(mysqli_query($conn,$query))
    {
        $message = "Gig Created Successfully";
    }
    else
    {
        $message = "Error Creating Gig";
    }
    echo "PHP Working";
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Create Gig</title>

<link rel="stylesheet"
href="../assets/css/seller.css">

</head>

<body>

<div class="seller-container">

<h1>Create New Gig</h1>

<?php if($message!=""){ ?>

<div class="success-msg">
    <?php echo $message; ?>
</div>

<?php } ?>

<form method="POST"
enctype="multipart/form-data">

<input
type="text"
name="title"
placeholder="Gig Title"
required>

<select
name="category"
required>

<option value="">
Select Category
</option>

<option>
Programming
</option>

<option>
Graphics Design
</option>

<option>
AI Services
</option>

<option>
Marketing
</option>

<option>
Video Editing
</option>

</select>

<input
type="number"
name="price"
placeholder="Price ($)"
required>

<input
type="number"
name="delivery_days"
placeholder="Delivery Days"
required>

<textarea
name="description"
rows="6"
placeholder="Gig Description"
required></textarea>

<input
type="file"
name="image"
required>

<button
type="submit"
name="create_gig">

Create Gig

</button>

</form>

</div>

</body>
</html>