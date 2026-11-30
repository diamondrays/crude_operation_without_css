<!DOCTYPE html>
<html>
<head>
<title>View Admin Data </title>
 <link rel="icon" href="pic.jpg" type="image/icon type">
</head>
<style>
body {background-color: powderblue;}
</style>
<center>
<h1>UPDATE ADMIN RECORD</h1>
<body>
    
        <form action="editadminprocess.php" method="post">
            <?php 
            
            if (isset($_GET['id'])) {
                include("connect.php");
                $id = $_GET['id'];
                $sql = "SELECT * FROM admin WHERE id=$id";
                $result = mysqli_query($db_con,$sql);
                $row = mysqli_fetch_array($result);
                ?>
				<P> </P>
				
                     <div class="form-elemnt my-4">
			<label for="name"> Name</label>
                <input type="text" class="form-control" name="name" placeholder="Book Title:" value="<?php echo $row["name"]; ?>">
            </div><br>
            <div class="form-elemnt my-4">
			<label for="position">Position</label>
                <input type="text" class="form-control" name="position" placeholder="Author Name:" value="<?php echo $row["position"]; ?>">
            </div><br>
			<div class="form-elemnt my-4">
			<label for="email">Email</label>
                <input type="text" class="form-control" name="email" placeholder="Author Name:" value="<?php echo $row["email"]; ?>">
            </div><br>
             <input type="hidden" value="<?php echo $id; ?>" name="id">
            <div class="form-element my-4">
                <input type="submit" name="edit" value="Edit Record" class="btn btn-primary">
            </div>
                <?php
            }else{
                echo "<h3>Admin Record Does Not Exist</h3>";
            }
            ?>
           
        </form>
      </center>  
        
    </div>
</body>
</html>