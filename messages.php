<?php
session_start();
include("../config/database.php");

if(!isset($_SESSION['user_id']))
{
    header("Location: ../login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

/*
    Sab users lao current user ke ilawa.
    Agar message hua hoga to last message bhi show hoga.
*/
$query = mysqli_query($conn,"
SELECT
u.id,
u.name,
u.is_online,

(
SELECT message
FROM messages
WHERE
(sender_id='$user_id' AND receiver_id=u.id)
OR
(sender_id=u.id AND receiver_id='$user_id')
ORDER BY id DESC
LIMIT 1
) AS message

FROM users u

WHERE u.id != '$user_id'

ORDER BY u.name ASC
");

?>
<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Messages</title>

<link rel="stylesheet"
href="../assets/css/chat.css?v=20">

</head>

<body>

<div class="chat-wrapper">

    <!-- LEFT -->

    <div class="chat-sidebar">

        <div class="sidebar-header">

            <h2>Conversations</h2>

        </div>

        <div class="search-box">

            <input
            type="text"
            id="searchUser"
            placeholder="Search user...">

        </div>

        <div class="user-list">

<?php

if(mysqli_num_rows($query)>0)
{

while($chat=mysqli_fetch_assoc($query))
{
?>

<a href="chat-box.php?user=<?php echo $chat['id']; ?>" class="user-item">

<div class="avatar">
<?php echo strtoupper(substr($chat['name'],0,1)); ?>
</div>

<div class="user-info">

<h3><?php echo htmlspecialchars($chat['name']); ?></h3>

<p>
<?php
echo !empty($chat['message'])
? htmlspecialchars(substr($chat['message'],0,35))
: "Start Conversation";
?>
</p>

</div>

<span class="<?php echo ($chat['is_online'])?'online':'offline'; ?>"></span>

</a>

<?php
}
?>

</h3>

<p>

<?php

if(!empty($row['last_message']))
{
echo htmlspecialchars(substr($row['last_message'],0,35));
}
else
{
echo "Start Conversation";
}

?>

</p>

</div>

<span class="<?php echo ($row['is_online']==1)?'online':'offline'; ?>"></span>

</a>

<?php

}

}
else
{

?>

<p class="no-chat">

No Users Found

</p>

<?php

}

?>

        </div>

    </div>

    <!-- RIGHT -->

    <div class="chat-preview">

        <div class="preview-box">

            <h1>

💬 TaskHive Chat

</h1>

<p>

Select any user from left.

</p>

        </div>

    </div>

</div>

<script>

let search=document.getElementById("searchUser");

search.onkeyup=function(){

let filter=this.value.toLowerCase();

let users=document.querySelectorAll(".user-item");

users.forEach(function(user){

let text=user.innerText.toLowerCase();

user.style.display=text.includes(filter)
?
"flex"
:
"none";

});

}

</script>

</body>

</html>