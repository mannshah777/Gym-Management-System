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
<title>GYM CLUB</title>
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

</head>
<body>

<!--Header-part-->
<div id="header">
  <h1><a href="dashboard.html">GYM CLUB</a></h1>
</div>
<!--close-Header-part--> 


<!--top-Header-menu-->
<?php include 'includes/topheader.php'?>

<!--sidebar-menu-->
<?php $page="report"; include 'includes/sidebar.php'?>
<!--sidebar-menu-->

<div id="content">
  <div id="content-header">
  
    <div id="breadcrumb"> <a href="#" title="Go to Home" class="tip-bottom"><i class="fas fa-home"></i> Home</a><a href="#" class="tip-bottom">Attendance</a> </div>
    <div class="text-right">
    <button class="btn btn-danger" onclick="window.print()"><i class="fas fa-print"></i> Print</button>
  </div> 
    <div class="container-fluid print-container">
<h1 class="text-center">Member Attendance Report <h1><h4 class="text-center"> <?php

include "dbcon.php";
$user_id = $_POST['id'];
$qry1="select * from members where user_id = '$user_id'";
$cnt = 1;
  $result1=mysqli_query($conn,$qry1);
  while($row1=mysqli_fetch_array($result1)){ echo "Member id: ".$row1['user_id']."<br> Member Name: ".$row1['fullname']."<br>Attendance Count: ".$row1['attendance_count']." Day/s";}?></h4> 
  

    <div class="row-fluid">
      <div class="span12">
     
      <div class='widget-box'>
      <div class='widget-title'> <span class='icon'> <i class='fas fa-th'></i> </span>
            <h5>Attendance Report </h5>
            <form id="custom-search-form" role="search" method="POST" action="search-result-attendance.php" class="form-search form-horizontal pull-right">
                <div class="input-append span12">
                <label for="from">From :</label>
<input type="date" name="from">
<label for="to">To :</label>
<input type="date"  name="to">
<input type="hidden" value="<?php echo $user_id;?>" name="id">
<button type="submit" class="btn"><i class="fas fa-search"></i></button>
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
        if (mysqli_num_rows($result)==0){

          echo"<div>
          <h4>Opps, No Record Found between given dates</h4>
          <a class='btn btn-danger btn-big'  href='members-report.php'>Go Back</a> </div>'";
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

            </table>
            
          </div>
        </div>
		
            </div>
      </div>
    </div>
  </div>
</div>        

<!--end-main-container-part-->
<!--Footer-part-->

<div class="row-fluid">
  <div id="footer" class="span12"> <?php echo date("Y");?> &copy; GYM CLUB - All Rights Reserved.</a> </div>
</div>

<style>
#footer {
  color: white;
}
@media print {
  body * {
    visibility: hidden;
  }

  .print-container, .print-container * {
    visibility: visible;
  }

  .print-container {
    position: absolute;
    left: 0px;
    top: 0px;
    right: 0px;
  }
}
</style>

<!--end-Footer-part-->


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
