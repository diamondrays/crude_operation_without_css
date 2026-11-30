<?php
include('connect.php');

	$name=$_POST['name'];
	$meal=$_POST['meal'];
    $price=$_POST['price'];
	 $address=$_POST['address'];

	if (isset($_POST["edit"])) {
    $name = mysqli_real_escape_string($db_con, $_POST["name"]);
	$meal = mysqli_real_escape_string($db_con, $_POST["meal"]);
    $price = mysqli_real_escape_string($db_con, $_POST["price"]);
    $address = mysqli_real_escape_string($db_con, $_POST["address"]);
    $id = mysqli_real_escape_string($db_con, $_POST["id"]);
    $sqlUpdate = "UPDATE customers SET name = '$name', meal = '$meal', price = '$price' , address = '$address' WHERE id='$id'";
    if(mysqli_query($db_con,$sqlUpdate)){
        session_start();
        $_SESSION["update"] = "customers Record Updated Successfully!";
        header("Location:viewcustomers.php");
    }else{
        die("Something went wrong");
    }
}

?>