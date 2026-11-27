<!DOCTYPE html>
<html lang="en">
<head>
<title>GYM CLUB</title>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<link rel="stylesheet" href="../css/bootstrap.min.css" />
<link rel="stylesheet" href="../css/bootstrap-responsive.min.css" />
<link rel="stylesheet" href="../css/fullcalendar.css" />
<link rel="stylesheet" href="../css/matrix-style.css" />
<link rel="stylesheet" href="../css/matrix-media.css" />
<link href="../font-awesome/css/font-awesome.css" rel="stylesheet" />
<link rel="stylesheet" href="../css/jquery.gritter.css" />
<link href='http://fonts.googleapis.com/css?family=Open+Sans:400,700,800' rel='stylesheet' type='text/css'>
</head>
<body>


<form role="form" action="index.php" method="POST">
<?php if(isset($_POST['email'])){ 
  $e = $_POST["email"];
  include 'dbcon.php';
  $q=mysqli_query($conn,"select * from members where email='$e'");
  if(mysqli_num_rows($q)>0)
  {
    
    echo"<div class='container-fluid'>";
    echo"<div class='row-fluid'>";
    echo"<div class='span12'>";
    echo"<div class='widget-box'>";
    echo"<div class='widget-title'> <span class='icon'> <i class='icon-info-sign'></i> </span>";
        echo"<h5>Error Message</h5>";
        echo"</div>";
        echo"<div class='widget-content'>";
            echo"<div class='error_ex'>";
            echo"<h1 style='color:maroon;'>Error</h1>";
            echo"<h3>Email Already Exists.....</h3>";
            echo"<p>Please Try Again</p>";?>
            <input type="button" value="Go back" class='btn btn-warning btn-big' onclick="window.history.back()"> 
            <?php
            echo"</div>";
        echo"</div>";
        echo"</div>";
    echo"</div>";
    echo"</div>";
    echo"</div>";

            

  } else if(isset($_POST['name'])){
$name = $_POST["name"]; 
$surname=$_POST["surname"];   
$email = $_POST["email"];
$password = $_POST["password"];
$gender = $_POST["gender"];
$dob=$_POST["dob"];
$services = $_POST["services"];
$address = $_POST["address"];
$contact = $_POST["contact"];
$bday = new DateTime($dob);
$today = new Datetime(date('Y-m-d'));
  $diff = $today->diff($bday);
  $age=$diff->y;
$trainer="Not Assigned Yet";
$fullname=$name." ".$surname;
$qry11 = "select * from rates";
$result11 = mysqli_query($conn,$qry11); //query executes
while($row11=mysqli_fetch_array($result11))
{
if($services==$row11['name'])
{
    $plan=$row11['duration'];
    $amount=$row11['charge'];
    $edate=date('Y-m-d', strtotime("$plan month"));
}
}
include 'dbcon.php';
//code after connection is successfull
$qry = "insert into members(fullname,email,password,trainer,dob,dor,edate,gender,services,amount,plan,address,contact,age,status) values ('$fullname','$email','$password','$trainer', '$dob',CURRENT_TIMESTAMP,'$edate','$gender','$services','$amount','$plan','$address','$contact','$age','Active')";
$result = mysqli_query($conn,$qry); //query executes

if(!$result){
  echo"<div class='container-fluid'>";
      echo"<div class='row-fluid'>";
      echo"<div class='span12'>";
      echo"<div class='widget-box'>";
      echo"<div class='widget-title'> <span class='icon'> <i class='icon-info-sign'></i> </span>";
          echo"<h5>Error Message</h5>";
          echo"</div>";
          echo"<div class='widget-content'>";
              echo"<div class='error_ex'>";
              echo"<h1 style='color:maroon;'>Error</h1>";
              echo"<h3>Something went wrong</h3>";
              echo"<p>Please Try Again</p>";
              echo"<a class='btn btn-warning btn-big'  href='../index.php'>Go Back</a> </div>";
          echo"</div>";
          echo"</div>";
      echo"</div>";
      echo"</div>";
  echo"</div>";
}else {
    $qry1="select * from members where email='$email'";
    $result1=mysqli_query($conn,$qry1);
    while($row=mysqli_fetch_array($result1)){
  echo"<div class='container-fluid'>";
      echo"<div class='row-fluid'>";
      echo"<div class='span12'>";
      echo"<div class='widget-box'>";
      echo"<div class='widget-title'> <span class='icon'> <i class='icon-info-sign'></i> </span>";
          echo"<h5>Message</h5>";
          echo"</div>";
          echo"<div class='widget-content'>";
              echo"<div class='error_ex'>";
              echo"<h1>Success</h1>";
              echo"<h3>Member details has been added!</h3>";
              echo"<h3>Member id: ".$row['user_id']."</h3>";
              echo"<a class='btn btn-inverse btn-big'  href='http://localhost/Gym-Management-System/Gym-System/home.php'>Go Back</a> </div>";
          echo"</div>";
          echo"</div>";
      echo"</div>";
      echo"</div>";
  echo"</div>";

}}

} }else{
    echo"<h3>YOU ARE NOT AUTHORIZED TO REDIRECT THIS PAGE. GO BACK to <a href='index.php'> DASHBOARD </a></h3>";
}


?>
                                    
                                
                                        
                
                                    </form>
</body>



<script src="../js/excanvas.min.js"></script> 
<script src="../js/jquery.min.js"></script> 
<script src="../js/jquery.ui.custom.js"></script> 
<script src="../js/bootstrap.min.js"></script> 
<script src="../js/jquery.flot.min.js"></script> 
<script src="../js/jquery.flot.resize.min.js"></script> 
<script src="../js/jquery.peity.min.js"></script> 
<script src="../js/fullcalendar.min.js"></script> 
<script src="../js/matrix.js"></script> 
<script src="../js/matrix.dashboard.js"></script> 
<script src="../js/jquery.gritter.min.js"></script> 
<script src="../js/matrix.interface.js"></script> 
<script src="../js/matrix.chat.js"></script> 
<script src="../js/jquery.validate.js"></script> 
<script src="../js/matrix.form_validation.js"></script> 
<script src="../js/jquery.wizard.js"></script> 
<script src="../js/jquery.uniform.js"></script> 
<script src="../js/select2.min.js"></script> 
<script src="../js/matrix.popover.js"></script> 
<script src="../js/jquery.dataTables.min.js"></script> 
<script src="../js/matrix.tables.js"></script>