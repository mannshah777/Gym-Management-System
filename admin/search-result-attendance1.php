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
<link rel="stylesheet" href="../css/uniform.css" />
<link rel="stylesheet" href="../css/select2.css" />
<link rel="stylesheet" href="../css/matrix-style.css" />
<link rel="stylesheet" href="../css/matrix-media.css" />
<link href="../font-awesome/css/fontawesome.css" rel="stylesheet" />
<link href="../font-awesome/css/all.css" rel="stylesheet" />
<link href='http://fonts.googleapis.com/css?family=Open+Sans:400,700,800' rel='stylesheet' type='text/css'>
<style>
  input::-webkit-outer-spin-button,
input::-webkit-inner-spin-button {
  -webkit-appearance: none;
  margin: 0;
}
</style>
</head>
<body>

<!--Header-part-->
<div id="header">
  <h1><a href="dashboard.html">Perfect Gym Admin</a></h1>
</div>
<!--close-Header-part--> 


<!--top-Header-menu-->
<?php include 'includes/topheader.php'?>

<?php $page="attendance"; include 'includes/sidebar.php'?>
<!--sidebar-menu-->

<div id="content">
  <div id="content-header">
    <div id="breadcrumb"> <a href="index.php" title="Go to Home" class="tip-bottom"><i class="fas fa-home"></i> Home</a> <a href="attendance.php" class="current">Manage Attendance</a> </div>
    <h1 class="text-center">Members Attendance</i></h1>
  </div>
  <div class="container-fluid">
    <div class="row-fluid">
      <div class="span12">

      <div class='widget-box'>
          <div class='widget-title'> <span class='icon'> <i class='fas fa-th'></i> </span>
            <h5>Attendance</h5>
            <form id="custom-search-form" role="search" method="POST" action="search-result-attendance1.php" class="form-search form-horizontal pull-right">
                <div class="input-append span12">
                    <input type="number" class="search-query" placeholder="Search Member id" name="search" required>
                    <button type="submit" class="btn"><i class="fas fa-search"></i></button>
                </div>
            </form>
          </div>
          <div class='widget-content nopadding'> 

          <?php include "dbcon.php";
              date_default_timezone_set('Asia/Kolkata');
              
                 $current_date = date('Y-m-d h:i A');
                $exp_date_time = explode(' ', $current_date);
                 $todays_date =  $exp_date_time['0'];
                 $search=$_POST['search'];
                 $qry="select * from members where user_id='$search'";
                    $result=mysqli_query($conn,$qry);
                    if (mysqli_num_rows($result)==0){

                      echo"<div>
                      <h3>Opps, No such Record Found.</h3>
                      <a class='btn btn-danger btn-big'  href='attendance.php'>Go Back</a> </div>'";
                  }else{
                   $i=1;
              $cnt = 1;
            while($row=mysqli_fetch_array($result)){ ?>
          <table class='table table-bordered table-hover'>
              <thead>
                <tr>
                  <th>#</th>
                  <th>Member id</th>
                  <th>Fullname</th>
                  <th>Choosen Service</th>
                  <th>Plan Upto</th>
                  <th>Attendance Count</th>
                  <th>Present</th>
                  <th>Absent</th>
                </tr>
              </thead>
           <tbody> 
               
                <td><div class='text-center'><?php echo $cnt; ?></div></td>
                <td><div class='text-center'><?php echo $row['user_id']; ?></div></td>
                <td><div class='text-center'><?php echo $row['fullname']; ?></div></td>
                <td><div class='text-center'><?php echo $row['services']; ?></div></td>
                <td><div class='text-center'><?php echo $row['plan'];?> month/s</div></td>
                <td><div class='text-center'><?php if($row['attendance_count'] == 1) { echo $row['attendance_count']. ' Day/s';} else if($row['attendance_count'] == '0') { echo'None';} else { echo $row['attendance_count']. ' Day/s'; } ?>  </div></td>
              
                <input type="hidden" name="user_id" value="<?php echo $row['id'];?>">

            <?php
                 error_reporting(E_ALL ^ E_NOTICE);
                $qry = "SELECT * FROM attendance WHERE curr_date = '$todays_date' AND user_id = '".$row['user_id']."'";
                $res = $conn->query($qry);
                $num_count  = mysqli_num_rows($res);
                $row_exist = mysqli_fetch_array($res);
                $curr_date = $row_exist['curr_date'];
                $present=$row_exist['present'];
                if($curr_date == $todays_date && $present==1){
  
              ?>
                <td>
                <div class='text-center'><span class="label label-inverse">Today Attendance Done</span></div>
                </td>
                <td>
                <div class='text-center'>----</div>
                </td>
                <?php } else if($curr_date==$todays_date && $present==0){?>
                  <td>
                <div class='text-center'><a href='actions/delete-attendance.php?id=<?php echo $row['user_id'];?>'>----</a></div>
                </td>
                <td>
                <div class='text-center'><span class="label label-inverse">Today Absent Done</span></div>
                </td>
            <?php } else {
                
                ?>

                <td><div class='text-center'><a href='actions/check-attendance.php?id=<?php echo $row['user_id'];?>'><button class='btn btn-info'>Present</button> </a></div></td>
                <td><div class='text-center'><a href='actions/absent-attendance.php?id=<?php echo $row['user_id'];?>'><button class='btn btn-danger'>Absent</button></a></div></td>
                <?php }
              ?>  
              
              </tbody>
           <?php $cnt++; }} ?>
           

            </table>
          </div>
        </div>
   
		
	
      </div>
    </div>
  </div>
</div>

<!--end-main-container-part-->


<script src="../js/jquery.min.js"></script> 
<script src="../js/jquery.ui.custom.js"></script> 
<script src="../js/bootstrap.min.js"></script>  
<script src="../js/matrix.js"></script> 
<script src="../js/jquery.validate.js"></script> 
<script src="../js/jquery.uniform.js"></script> 
<script src="../js/select2.min.js"></script> 
<script src="../js/jquery.dataTables.min.js"></script> 
<script src="../js/matrix.tables.js"></script> 

</script>
</body>
</html>
