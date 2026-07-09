<?php
session_start();
include("../config/database.php");

if(!isset($_SESSION['user_id']))
{
    echo "login_required";
    exit;
}

if(!isset($_POST['receiver_id']) || !isset($_POST['message']))
{
    echo "missing_data";
    exit;
}

$sender_id   = $_SESSION['user_id'];
$receiver_id = (int)$_POST['receiver_id'];
$message     = trim($_POST['message']);

/* DEBUG (Temporary)
echo "Sender : ".$sender_id;
echo "<br>";
echo "Receiver : ".$receiver_id;
exit;
*/

if($message == "")
{
    echo "empty_message";
    exit;
}

$sql = mysqli_query($conn,"
INSERT INTO messages
(sender_id,receiver_id,message)
VALUES
('$sender_id','$receiver_id','$message')
");

if($sql)
{
    echo "success";
}
else
{
    echo mysqli_error($conn);
}
?>