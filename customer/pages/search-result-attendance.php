<?php
session_start();
//the isset function to check username is already loged in and stored on the session
if(!isset($_SESSION['user_id'])){
header('location:../index.php');	
}
$user_id=$_SESSION['user_id'];
?>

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
<style>
  
  </style>
<body>

<!--Header-part-->
<div id="header">
  <h1><a href="index.php">Perfect Gym System</a></h1>
</div>
<!--close-Header-part--> 


<!--top-Header-menu-->
<?php include '../includes/topheader.php'?>
<!--close-top-Header-menu-->
<!--sidebar-menu-->
<?php $page="attendance"; include '../includes/sidebar.php'?>
<!--sidebar-menu-->

<!--main-container-part-->
<div id="content">
<!--breadcrumbs-->
  <div id="content-header">
    <div id="breadcrumb"> <a href="index.php" title="You're right here" class="tip-bottom"><i class="icon-home"></i> Home</a></div>
  </div>
<!--End-breadcrumbs-->

<!--Action boxes-->
  <div class="container-fluid">
    
<!--End-Action boxes-->    
<h3 class="text-center">Member Attendance Report <h3><h4 class="text-center"> <?php

include "dbcon.php";
$user_id = $_POST['id'];
$qry1="select * from members where user_id = '$user_id'";
$cnt = 1;
  $result1=mysqli_query($conn,$qry1);
  while($row1=mysqli_fetch_array($result1)) { echo "Member id: ".$row1['user_id']."<br> Member Name: ".$row1['fullname']."<br>Attendance Count: ".$row1['attendance_count']." Day/s";}?></h4>
  

    <div class="row-fluid">
	  
    <div class="span12">
    <div class="widget-box">
    <div class='widget-title'> <span class='icon'> <i class='icon-th'></i> </span>
            <h5>Attendance Report</h5>  
            <form  method="POST" action="search-result-attendance.php" class="form-search form-horizontal pull-right">
                <div class="input-append span12">
                <label>From :</label>
<input type="date" name="from">
<label >To :</label>
<input type="date"  name="to">
<input type="hidden" value="<?php echo $user_id;?>" name="id"> 
<button type="submit" class="btn"><i class="icon-search"></i></button>
                </div>
            </form>       
          </div>
          <div class='widget-content nopadding'> 

        
          <?php

include "dbcon.php";
$user_id = $_POST['id'];
$from=$_POST['from'];
$to=$_POST['to'];
$qry="SELECT * FROM attendance where user_id = '$user_id' AND curr_date >= '$from' AND curr_date <= '$to' order by curr_date desc";
$cnt = 1;
  $result=mysqli_query($conn,$qry);
  $result=mysqli_query($conn,$qry);
        if (mysqli_num_rows($result)==0){

          echo"<div>
          <h4>Opps, No Record Found between given dates</h4>
          <a class='btn btn-danger btn-big'  href='view-attendance-report.php'>Go Back</a> </div>'";
      }else{
        
          echo"<table class='table table-bordered table-hover'>
              <thead>
                <tr>
                  <th>#</th>
                  <th>Date</th>
                  <th>Time</th>
                  <th>Present</th>
                </tr>
              </thead>";
              
            while($row=mysqli_fetch_array($result)){
            
            echo"<tbody> 
               
                <td><div class='text-center'>".$cnt."</div></td>
                <td><div class='text-center'>".$row['curr_date']."</div></td>
                <td><div class='text-center'>".$row['curr_time']."</div></td>
                <td><div class='text-center'>".$row['present']."</div></td>
             
                
              </tbody>";
          $cnt++;  }}
            ?>


            
          </div>
        </div>
      </div><!--end of span 12 -->
	  
	  
	  
    </div><!-- End of row-fluid -->
  </div><!-- End of container-fluid -->
</div><!-- End of content-ID -->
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
