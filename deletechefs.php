<?php
if (isset($_GET['id'])) {
include("connect.php");
$id = $_GET['id'];
$sql = "DELETE FROM chefs WHERE id='$id'";
if(mysqli_query($db_con,$sql)){
    session_start();
    $_SESSION["delete"] = "chefs Record Deleted Successfully!";
    header("Location:viewchefs.php");
}else{
    die("Something went wrong");
}
}else{
    echo "Record does not exist";
}
?>