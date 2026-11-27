<?php
session_start();
//the isset function to check username is already loged in and stored on the session
if(!isset($_SESSION['user_id'])){
  header('location:../index.php');			
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<title>GYM CLUB </title>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<link rel="stylesheet" href="../css/bootstrap.min.css" />
<link rel="stylesheet" href="../css/bootstrap-responsive.min.css" />
<link rel="stylesheet" href="../css/fullcalendar.css" />
<link rel="stylesheet" href="../css/matrix-style.css" />
<link rel="stylesheet" href="../css/matrix-media.css" />
<link href="../font-awesome/css/fontawesome.css" rel="stylesheet" />
<link href="../font-awesome/css/all.css" rel="stylesheet" />
<link rel="stylesheet" href="../css/jquery.gritter.css" />
<link href='http://fonts.googleapis.com/css?family=Open+Sans:400,700,800' rel='stylesheet' type='text/css'>
</head>
<body>

<!--Header-part-->
<div id="header">
  <h1><a href="dashboard.html">Perfect Gym Admin</a></h1>
</div>
<!--close-Header-part--> 


<!--top-Header-menu-->
<?php include 'includes/topheader.php'?>


<!--sidebar-menu-->
  <?php $page='allmembers.php'; include 'includes/sidebar.php'?>
<!--sidebar-menu-->
<div id="content">
<div id="content-header">
  <div id="breadcrumb"> <a href="index.php" title="Go to Home" class="tip-bottom"><i class="fas fa-home"></i> Home</a> <a href="allmembers.php" class="tip-bottom">Manage Gym Members</a></div>
</div>
<form role="form" action="index.php" method="POST">
           
<?php
if(isset($_POST['email'])){ 
  $e = $_POST["email"];
  include 'dbcon.php';
  $q=mysqli_query($conn,"select * from members where email='$e'");
  if(mysqli_num_rows($q)>0)
  {
    echo "<div class='alert alert-danger alert-dismissible' role='alert'>
                                Email Already Exists....
                                </div>";?>
                                
                                <input type="button" value="Go back" class='btn btn-warning btn-big' onclick="window.history.back()">
 <?php 
} else if(isset($_POST['name'])){
  $name = $_POST["name"];
  $surname=$_POST["surname"];    
  $email = $_POST["email"];
  $password = $_POST["password"];
  $gender = $_POST["gender"];
  $trainer=$_POST["trainer"];
  $dob=$_POST["dob"];
  $dor = $_POST["dor"];
  $contact = $_POST["contact"];
  $address = $_POST["address"];
  $services = $_POST["services"];
  $bday = new DateTime($dob);
$today = new Datetime(date('Y-m-d'));
  $diff = $today->diff($bday);
  $age=$diff->y;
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

 ?>
 <?php  
include 'dbcon.php';
//code after connection is successfull
$qry = "insert into members(fullname,email,password,gender,age,trainer,dob,dor,edate,plan,contact,address,services,amount) values ('$fullname','$email','$password','$gender','$age','$trainer','$dob','$dor','$edate','$plan','$contact','$address','$services','$amount')";
$result = mysqli_query($conn,$qry); //query executes

if(!$result){
  echo"<div class='container-fluid'>";
      echo"<div class='row-fluid'>";
      echo"<div class='span12'>";
      echo"<div class='widget-box'>";
      echo"<div class='widget-title'> <span class='icon'> <i class='fas fa-info'></i> </span>";
          echo"<h5>Error Message</h5>";
          echo"</div>";
          echo"<div class='widget-content'>";
              echo"<div class='error_ex'>";
              echo"<h1 style='color:maroon;'>Error 404</h1>";
              echo"<h3>Error occured while entering your details</h3>";
              echo"<p>Please Try Again</p>";
              echo"<a class='btn btn-warning btn-big'  href='allmembers.php'>Go Back</a> </div>";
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
      echo"<div class='widget-title'> <span class='icon'> <i class='fas fa-info'></i> </span>";
          echo"<h5>Message</h5>";
          echo"</div>";
          echo"<div class='widget-content'>";
              echo"<div class='error_ex'>";
              echo"<h1>Success</h1>";
              echo"<h3>Member details has been added!</h3>";
              echo"<h3>Member id: ".$row['user_id']."</h3>";
              echo"<p>The requested details are added. Please click the button to go back.</p>";
              echo"<a class='btn btn-inverse btn-big'  href='allmembers.php'>Go Back</a> </div>";
          echo"</div>";
          echo"</div>";
      echo"</div>";
      echo"</div>";
  echo"</div>";

} }

 } } else{
    echo"<h3>YOU ARE NOT AUTHORIZED TO REDIRECT THIS PAGE. GO BACK to <a href='index.php'> DASHBOARD </a></h3>";
} 


?>
                                    
                                
                                        
                
                                    </form>
                                </div>
</div></div>
</div>

<!--end-main-container-part-->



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

<script type="text/javascript">
  // This function is called from the pop-up menus to transfer to
  // a different page. Ignore if the value returned is a null string:
  function goPage (newURL) {

      // if url is empty, skip the menu dividers and reset the menu selection to default
      if (newURL != "") {
      
          // if url is "-", it is this page -- reset the menu:
          if (newURL == "-" ) {
              resetMenu();            
          } 
          // else, send page to designated URL            
          else {  
            document.location.href = newURL;
          }
      }
  }

// resets the menu selection upon entry to this page:
function resetMenu() {
   document.gomenu.selector.selectedIndex = 2;
}
</script>

</body>
</html>
