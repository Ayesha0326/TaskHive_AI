<?php
session_start();
include("../config/database.php");

$user_id = $_SESSION['user_id'] ?? 0;

$result = mysqli_query($conn,"
SELECT *
FROM notifications
WHERE user_id='$user_id'
ORDER BY id DESC
LIMIT 20
");
?>

<!DOCTYPE html>
<html>

<head>

<title>Notifications</title>

<link rel="stylesheet" href="../assets/css/notifications.css">

</head>

<body>

<div class="notification-container">

<h1>Notifications</h1>

<?php if(mysqli_num_rows($result) > 0) { ?>

    <?php while($row = mysqli_fetch_assoc($result)) { ?>

        <div class="notification-card <?php echo $row['is_read'] ? 'read' : 'unread'; ?>">

            <h3>
                <?php echo htmlspecialchars($row['title']); ?>
            </h3>

            <p>
                <?php echo htmlspecialchars($row['message']); ?>
            </p>

            <small>
                <?php echo date("d M Y h:i A", strtotime($row['created_at'])); ?>
            </small>

            <?php if(!$row['is_read']) { ?>

                <br><br>

                <a href="mark-read.php?id=<?php echo $row['id']; ?>">
                    Mark as Read
                </a>

            <?php } ?>

        </div>

    <?php } ?>

<?php } else { ?>

    <div class="notification-card">
        No Notifications Yet
    </div>

<?php } ?>

</div>

</body>
</html>