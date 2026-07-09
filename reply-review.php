<?php
session_start();
include("../config/database.php");

if(isset($_POST['review_id']) && isset($_POST['reply']))
{
    $review_id = (int)$_POST['review_id'];

    $reply = mysqli_real_escape_string(
        $conn,
        trim($_POST['reply'])
    );

    $query = mysqli_query(
        $conn,
        "UPDATE reviews
        SET reply='$reply'
        WHERE id='$review_id'"
    );

    if($query)
    {
        header("Location: reviews.php?success=Reply Sent Successfully");
        exit();
    }
    else
    {
        echo "Database Error : ".mysqli_error($conn);
    }
}
else
{
    header("Location: reviews.php");
    exit();
}
?>