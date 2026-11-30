<?php
include('connect.php');

	$name=$_POST['name'];
	$qlf=$_POST['qlf'];
    $email=$_POST['email'];
	 $address=$_POST['address'];

	if (isset($_POST["edit"])) {
    $name = mysqli_real_escape_string($db_con, $_POST["name"]);
	$qlf = mysqli_real_escape_string($db_con, $_POST["qlf"]);
    $email = mysqli_real_escape_string($db_con, $_POST["email"]);
    $address = mysqli_real_escape_string($db_con, $_POST["address"]);
    $id = mysqli_real_escape_string($db_con, $_POST["id"]);
    $sqlUpdate = "UPDATE accounts SET name = '$name', qlf = '$qlf', email = '$email' , address = '$address' WHERE id='$id'";
    if(mysqli_query($db_con,$sqlUpdate)){
        session_start();
        $_SESSION["update"] = "accounts Record Updated Successfully!";
        header("Location:viewaccounts.php");
    }else{
        die("Something went wrong");
    }
}

?>