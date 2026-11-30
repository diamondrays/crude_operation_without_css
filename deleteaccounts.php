<?php
if (isset($_GET['id'])) {
include("connect.php");
$id = $_GET['id'];
$sql = "DELETE FROM accounts WHERE id='$id'";
if(mysqli_query($db_con,$sql)){
    session_start();
    $_SESSION["delete"] = "accounts Record Deleted Successfully!";
    header("Location:viewaccounts.php");
}else{
    die("Something went wrong");
}
}else{
    echo "Record does not exist";
}
?>