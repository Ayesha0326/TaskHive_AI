<?php
session_start();
include("../config/database.php");

$id = $_GET['id'] ?? 0;

$result = mysqli_query(
$conn,
"SELECT * FROM gigs WHERE id='$id'"
);

$gig = mysqli_fetch_assoc($result);

if(!$gig){
    die("Gig Not Found");
}

$message = "";

if(isset($_POST['update_gig']))
{
    $title = mysqli_real_escape_string($conn,$_POST['title']);
    $category = mysqli_real_escape_string($conn,$_POST['category']);
    $price = $_POST['price'];
    $delivery_days = $_POST['delivery_days'];
    $description = mysqli_real_escape_string($conn,$_POST['description']);

    $image = $gig['image'];

    if(isset($_FILES['image']) && $_FILES['image']['name'] != "")
    {
        $image = time()."_".$_FILES['image']['name'];

        move_uploaded_file(
            $_FILES['image']['tmp_name'],
            "../assets/uploads/gigs/".$image
        );
    }

    $update = mysqli_query(
    $conn,
    "UPDATE gigs SET
    title='$title',
    category='$category',
    price='$price',
    delivery_days='$delivery_days',
    description='$description',
    image='$image'
    WHERE id='$id'"
    );

    if($update)
    {
        header("Location: my-gigs.php");
        exit();
    }
    else
    {
        $message = "Update Failed";
    }
}
?>

<!DOCTYPE html>
<html>

<head>

<title>Edit Gig</title>

<link rel="stylesheet"
href="../assets/css/seller.css">

</head>

<body>

<div class="seller-container">

<h1>Edit Gig</h1>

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
value="<?php echo $gig['title']; ?>"
required>

<select
name="category"
required>

<option <?php if($gig['category']=="Programming") echo "selected"; ?>>
Programming
</option>

<option <?php if($gig['category']=="Graphics Design") echo "selected"; ?>>
Graphics Design
</option>

<option <?php if($gig['category']=="AI Services") echo "selected"; ?>>
AI Services
</option>

<option <?php if($gig['category']=="Marketing") echo "selected"; ?>>
Marketing
</option>

<option <?php if($gig['category']=="Video Editing") echo "selected"; ?>>
Video Editing
</option>

</select>

<input
type="number"
name="price"
value="<?php echo $gig['price']; ?>"
required>

<input
type="number"
name="delivery_days"
value="<?php echo $gig['delivery_days']; ?>"
required>

<textarea
name="description"
rows="6"
required><?php echo $gig['description']; ?></textarea>

<p style="color:white;margin-bottom:10px;">
Current Image
</p>

<img
src="../assets/uploads/gigs/<?php echo $gig['image']; ?>"
width="150"
style="border-radius:10px;margin-bottom:20px;">

<input
type="file"
name="image">

<button
type="submit"
name="update_gig">

Update Gig

</button>

</form>

</div>

</body>
</html>