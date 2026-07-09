<?php
session_start();
include("config/database.php");

$error = "";

if(isset($_POST['login']))
{
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    $query = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");

    if(!$query)
    {
        die("Database Error: " . mysqli_error($conn));
    }

    if(mysqli_num_rows($query) == 1)
    {
        $user = mysqli_fetch_assoc($query);

        // Supports both hashed and plain passwords
        if(password_verify($password, $user['password']) || $password == $user['password'])
        {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['name'] = $user['name'];

            if($user['role'] == "seller")
            {
                header("Location: seller/dashboard.php");
                exit();
            }
            elseif($user['role'] == "buyer")
            {
                header("Location: buyer/dashboard.php");
                exit();
            }
            elseif($user['role'] == "admin")
            {
                header("Location: admin/dashboard.php");
                exit();
            }
            else
            {
                header("Location: index.php");
                exit();
            }
        }
        else
        {
            $error = "Incorrect password.";
        }
    }
    else
    {
        $error = "Account not found.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Login - TaskHive AI</title>

<link rel="stylesheet" href="assets/css/auth.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

</head>

<body>

<div class="auth-container">

<div class="auth-left">

<h1>

Welcome Back To

<span>

TaskHive AI

</span>

</h1>

<p>

Access your dashboard, manage gigs, and grow your freelancing career.

</p>

</div>

<div class="auth-right">

<form
class="auth-form"
method="POST">

<h2>

Login

</h2>

<p>

Sign in to continue

</p>

<?php

if($error != "")
{

?>

<div
style="
background:#ffe5e5;
color:#b00020;
padding:12px;
border-radius:8px;
margin-bottom:15px;
font-weight:600;">

<?php echo $error; ?>

</div>

<?php

}

?>

<div class="input-group">

<label>

Email

</label>

<input
type="email"
name="email"
placeholder="Enter Email"
required>

</div>

<div class="input-group">

<label>

Password

</label>

<div class="password-box">

<input
type="password"
id="password"
name="password"
placeholder="Enter Password"
required>

<i
class="fas fa-eye"
onclick="togglePassword()">

</i>

</div>

</div>

<button
type="submit"
name="login"
class="auth-btn">

Login

</button>

<div class="auth-link">

Don't have an account?

<a href="register.php">

Register

</a>

</div>

</form>

</div>

</div>

<script>

function togglePassword()
{
    let password = document.getElementById("password");

    if(password.type=="password")
    {
        password.type="text";
    }
    else
    {
        password.type="password";
    }
}

</script>

</body>

</html>