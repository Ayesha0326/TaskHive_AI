<?php

session_start();
include("../config/database.php");

$id = $_GET['id'];

mysqli_query(
$conn,
"DELETE FROM gigs WHERE id='$id'"
);

header("Location: my-gigs.php");
exit();

?>