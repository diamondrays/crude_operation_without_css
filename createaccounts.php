<!DOCTYPE html>
<html>
<head>
<title>Accounts Data</title>
 <link rel="icon" href="pick.jpg" type="image/icon type">
</head>
<style>
.whatsapp-float {
            position: fixed;
            width: 60px;
            height: 60px;
            bottom: 25px;
            right: 25px;
            background: #25D366;
            color: #FFFFFF;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.25);
            z-index: 1000;
            transition: transform 0.2s ease;
        }

        .whatsapp-float:hover {
            transform: scale(1.08);
        }

        .whatsapp-float svg {
            width: 34px;
            height: 34px;
            fill: currentColor;
        }
body {background-color: powderblue;}
</style>
<body>
<center>
<?php include 'includes/header.php';?>
<h1 style="color:blue;">ACCOUNTS DATA</h1>
<p style="color:red;">PLESE INPUT YOUR DETAILS BELOW THANKS FOR THE COOPERATION</p>

 <form action="createadminprocess.php" method="post">
  <label for="name">Name:</label><br>
   <input type="text" id="name" name="name"><br>
   <label for="qlf">qlf:</label><br>
   <input type="text" id="qlf" name="qlf" ><br>
   <label for="email">email:</label><br>
   <input type="text" id="email" name="email" ><br>
   <label for="address">Address:</label><br>
   <input type="text" id="address" name="address" ><br>
   
    
  <input type="submit" name="create" value="add" class="btn btn-primary">
  
</form> 

<P> </P>
</center>

</body>
</html>
