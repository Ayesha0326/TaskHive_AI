<?php
session_start();
include("config/database.php");

$error = "";
$success = "";

if(isset($_POST['register']))
{
    $name = $_POST['name'];
    $email = $_POST['email'];
    $role = $_POST['role'];
    $password = $_POST['password'];

    // check if user already exists
    $check = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");

    if(mysqli_num_rows($check) > 0)
    {
        $error = "Email already exists!";
    }
    else
    {
        $insert = mysqli_query($conn, "
            INSERT INTO users (name, email, password, role)
            VALUES ('$name', '$email', '$password', '$role')
        ");

        if($insert)
        {
            $success = "Account created successfully! Please login.";
        }
        else
        {
            $error = "Something went wrong!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Register - TaskHive AI</title>
<link rel="stylesheet" href="assets/css/auth.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>

<body>

<div class="auth-container">

<div class="auth-left">
<h1>Start Your Journey With <span>TaskHive AI</span></h1>
<p>Join as a buyer or seller and unlock endless opportunities.</p>
</div>

<div class="auth-right">

<form class="auth-form" method="POST">

<h2>Create Account</h2>
<p>Join our growing community.</p>

<?php if($error != "") { ?>
<p style="color:red;"><?php echo $error; ?></p>
<?php } ?>

<?php if($success != "") { ?>
<p style="color:green;"><?php echo $success; ?></p>
<?php } ?>

<div class="input-group">
<label>Full Name</label>
<input type="text" name="name" required>
</div>

<div class="input-group">
<label>Email</label>
<input type="email" name="email" required>
</div>

<div class="input-group">
<label>Role</label>
<select name="role" required>
<option value="buyer">Buyer</option>
<option value="seller">Seller</option>
</select>
</div>

<div class="input-group">
<label>Password</label>
<div class="password-box">
<input type="password" id="registerPassword" name="password" required>
<i class="fas fa-eye" onclick="toggleRegisterPassword()"></i>
</div>
</div>

<!-- 🔥 IMPORTANT FIX -->
<button type="submit" name="register" class="auth-btn">
Create Account
</button>

</form>

</div>

</div>

<script>
function toggleRegisterPassword()
{
let password = document.getElementById("registerPassword");
password.type = (password.type === "password") ? "text" : "password";
}
</script>

</body>
</html>