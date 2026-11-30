<?php
include('connect.php');

	$name=$_POST['name'];
    $position=$_POST['position'];
    $email=$_POST['email'];

	if (isset($_POST["edit"])) {
    $name = mysqli_real_escape_string($db_con, $_POST["name"]);
    $position = mysqli_real_escape_string($db_con, $_POST["position"]);
    $email = mysqli_real_escape_string($db_con, $_POST["email"]);
    $id = mysqli_real_escape_string($db_con, $_POST["id"]);
    $sqlUpdate = "UPDATE admin SET name = '$name', position = '$position', email = '$email' WHERE id='$id'";
    if(mysqli_query($db_con,$sqlUpdate)){
        session_start();
        $_SESSION["update"] = "admin Record Updated Successfully!";
        header("Location:viewadmin.php");
    }else{
        die("Something went wrong");
    }
}

?>