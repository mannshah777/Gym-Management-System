<?php session_start();
 include('dbcon.php'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
        <title>GYM CLUB</title><meta charset="UTF-8" />
        <style>
            h1
            {
                color:white;
                margin-bottom:40px;
            }
            h2
            {
                color:white;
                margin-bottom:10px;
            }
           
</style>
    </head>
    
    <body style="background-color:black">
    <h3 align="center"><img src="img/logo.jpeg" alt="Logo" /></h3>
       <h1 align="center"><u>GYM Membership Plans</u></h1>
       <?php
                  $conn=mysqli_connect("localhost","root","");
                  mysqli_select_db($conn,'gym');
                  $query="Select * from rates";
                  $result=mysqli_query($conn,$query);
                  while($row=mysqli_fetch_array($result))
                  {?>
       <h2 align="center"> <?php echo $row['name'];?> - ₹<?php echo $row['charge'];?> for <?php echo $row['duration'];?> Month/s</h2>
       <?php
                  }?>
       
    </body>
</html>
