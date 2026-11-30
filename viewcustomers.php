<!DOCTYPE html>
<html>
<head>
<title>Customers View  </title>
 <link rel="icon" href="icon.jpg" type="image/icon type">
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
 
<center><h1>CUSTOMERS DETAILS</h1></center>
  
 <div class="panel-body">
 <div class="table-responsive table-bordered">
   <table class="table">
      <thead>
	  
     <tr>
 <th>#</th>
 <th>Name </th>
 <th>Meal</th>
 <th>Price</th>
 <th>Address </th>
 <th>Action</th>
 </tr>
 </thead>
 
<tbody>

<?php
include 'connect.php';
$sql=mysqli_query($db_con,"select * from customers");
$cnt=1;
while($row=mysqli_fetch_array($sql))
{
?>


                                        <tr>
                                            <td><?php echo $cnt;?></td>
                                            <td><?php echo htmlentities($row['name']);?></td>
                                            <td><?php echo htmlentities($row['meal']);?></td>
                                            <td><?php echo htmlentities($row['price']);?></td>
											<td><?php echo htmlentities($row['address']);?></td>
											 <td>
                    
                    <a href="editcustomers.php?id=<?php echo $row['id']; ?>" class="btn btn-warning">Edit</a>
                    <a href="deletecustomers.php?id=<?php echo $row['id']; ?>" class="btn btn-danger">Delete</a>
                </td>
                                            <td>
                                            
                                        </tr>
<?php 
$cnt++;
} ?>

                                        
                                    </tbody>
                                </table>
								</center>
								
                            </div>
                        </div>
                    </div>
                     <!--  End  Bordered Table  -->
                </div>
            </div>





        </div>
    </div>
   
  </center> 
  <a
    href="https://wa.me/2347037458080?text=Hello%20DiamondRaysGKonsults%2C%20I%20am%20interested%20in%20your%20projects."
    class="whatsapp-float"
    target="_blank"
    rel="noopener noreferrer"
    aria-label="Contact DiamondRays GKonsults on WhatsApp"
    title="Chat with us on WhatsApp"
>
    <svg viewBox="0 0 32 32" aria-hidden="true">
        <path d="M16 .5C7.45.5.5 7.45.5 16c0 2.73.72 5.41 2.08 7.76L.4 31.6l8.03-2.1A15.4 15.4 0 0 0 16 31.5c8.55 0 15.5-6.95 15.5-15.5S24.55.5 16 .5zm0 28.2c-2.38 0-4.71-.64-6.73-1.85l-.48-.28-4.77 1.25 1.27-4.65-.31-.5A12.68 12.68 0 0 1 3.1 16C3.1 8.9 8.9 3.1 16 3.1S28.9 8.9 28.9 16 23.1 28.7 16 28.7zm6.96-9.5c-.38-.19-2.25-1.11-2.6-1.24-.35-.13-.6-.19-.85.19-.25.38-.98 1.24-1.2 1.5-.22.25-.44.28-.82.09-.38-.19-1.6-.59-3.05-1.88-1.13-1.01-1.89-2.25-2.11-2.63-.22-.38-.02-.58.17-.77.17-.17.38-.44.57-.66.19-.22.25-.38.38-.63.13-.25.06-.47-.03-.66-.1-.19-.85-2.05-1.16-2.81-.3-.74-.61-.64-.85-.65h-.72c-.25 0-.66.1-1.01.47-.35.38-1.33 1.3-1.33 3.16s1.36 3.66 1.55 3.91c.19.25 2.67 4.08 6.47 5.72.9.39 1.6.62 2.15.8.9.29 1.72.25 2.37.15.72-.11 2.25-.92 2.57-1.8.32-.89.32-1.65.22-1.8-.09-.16-.34-.25-.72-.44z"/>
    </svg>
</a>  
</body>
</html>

