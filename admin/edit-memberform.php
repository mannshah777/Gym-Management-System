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
<style>
  input::-webkit-outer-spin-button,
input::-webkit-inner-spin-button {
  -webkit-appearance: none;
  margin: 0;
}
</style>
<body>

<!--Header-part-->
<div id="header">
  <h1><a href="dashboard.html">GYM CLUB</a></h1>
</div>
<!--close-Header-part--> 


<!--top-Header-menu-->
<?php include 'includes/topheader.php'?>

<!--sidebar-menu-->
<?php $page='members'; include 'includes/sidebar.php'?>
<!--sidebar-menu-->

<?php
include 'dbcon.php';
$id=$_GET['id'];
$qry= "select * from members where user_id='$id'";
$result=mysqli_query($conn,$qry);
while($row=mysqli_fetch_array($result)){
?> 
<div id="content">
<div id="content-header">
  <div id="breadcrumb"> <a href="index.php" title="Go to Home" class="tip-bottom"><i class="fas fa-home"></i> Home</a> <a href="allmembers.php" class="tip-bottom">Manage Gym Members</a> <a href="#" class="current">Update Gym Members</a> </div>
  <h1 align="center">Update Member Details</h1>
</div>
<div class="container-fluid">
  <div class="row-fluid">
    <div class="span6">
      <div class="widget-box">
        <div class="widget-title"> <span class="icon"> <i class="fas fa-align-justify"></i> </span>
          <h5>Personal-info</h5>
        </div>
        <div class="widget-content nopadding">
          <form action="edit-member-req.php" method="POST" class="form-horizontal">
            <div class="control-group">
              <label class="control-label required">Name :</label>
              <div class="controls">
                <input type="text" class="span11" name="fullname" placeholder="Enter Name" value="<?php echo $row['fullname']; ?>" minlength="2" maxlength="50" required/>
              </div>
            </div>
            <div class="control-group">
              <label class="control-label required" >Email :</label>
              <div class="controls">
                <input type="email" class="span11" name="email" placeholder="Enter Email" value='<?php echo $row['email']; ?>' maxlength="50" required/>
              </div>
            </div>
           
            <div class="control-group">
              <label class="control-label required">Gender :</label>
              <div class="controls">
              <input type="radio" name="gender" required="required" id="select"  value="Male"
                  <?php if($row['gender']=='Male')
              {
                echo "checked";
              }
              ?>    
                  > Male &nbsp;
                  <input type="radio" name="gender" required="required" id="select"  value="Female"
                  <?php if($row['gender']=='Female')
              {
                echo "checked";
              }
              ?>    
                  
                  > Female
                </select>
              </div>
            </div>
            <?php $newdate=date('Y-m-d', strtotime(' -17 years'));?>
            <div class="control-group">
              <label class="control-label required">Date of Birth :</label>
              <div class="controls">
                <input type="date" name="dob" class="span11 txtdate" value='<?php echo $row['dob']; ?>' max="<?php echo $newdate;?>" required/>
            </div>
            
          
        </div>
            <div class="control-group">
              <label class="control-label required">Date of Registration :</label>
              <div class="controls">
                <input type="date" name="dor" class="span11 txtdate" value='<?php echo $row['dor']; ?>' required/>
            </div>
            
          
        </div>
        <div class="control-group">
              <label class="control-label required">Select Trainer :</label>
              <div class="controls">
              <select name="trainer" required="required" id="select" class="span11">
                  <option value="<?php echo $row['trainer'];?>"
                  <?php if($row['trainer'])
              {
                echo "selected";
              }
              ?>><?php echo $row['trainer'];?>
              <?php $name1=$row['trainer'];?>
              <?php
                   
                   $conn=mysqli_connect("localhost","root","");
                   mysqli_select_db($conn,'gym');
                   $query="Select * from staffs where fullname <> '$name1' and  designation like '%Trainer%'";
                   $result=mysqli_query($conn,$query);
                   while($row=mysqli_fetch_array($result))
                   {?>
                 <label>
                   <option value="<?php echo $row['fullname'];?>" 
                    
                   ><?php echo $row['fullname'];?>
                   <?php
                    }?>
            </select>
            </div>
            
          
        </div>
        
        
        
        <div class="widget-content nopadding">
          <div class="form-horizontal">
          
        </div>
        

          </div>



        </div>
      </div>
	  
	
    </div>

    <?php 
    include 'dbcon.php';
    $id=$_GET['id'];
    $qry= "select * from members where user_id='$id'";
    $result=mysqli_query($conn,$qry);
    while($row=mysqli_fetch_array($result)){
    ?>
    
    <div class="span6">
      <div class="widget-box">
        <div class="widget-title"> <span class="icon"> <i class="fas fa-align-justify"></i> </span>
          <h5>Contact Details</h5>
        </div>
        <div class="widget-content nopadding">
          <div class="form-horizontal">
            <div class="control-group">
              <label for="normal" class="control-label required">Contact Number:</label>
              <div class="controls">
                <input type="text"  name="contact"  pattern="^[6-9][0-9]{9}$" maxlength="10" placeholder="Enter Contact No." value='<?php echo $row['contact']; ?>'  oninvalid="this.setCustomValidity('Please enter contact number, it must starts with 6,7,8 or 9.')" class="span11 txtdate" required>
                </div>
            </div>
            <div class="control-group">
              <label class="control-label required">Address :</label>
              <div class="controls">
                <textarea class="span11" name="address" placeholder="Enter Address" maxlength="150" required><?php echo $row['address']; ?></textarea>
              </div>
            </div>
          </div>

              <div class="widget-title"> <span class="icon"> <i class="fas fa-align-justify"></i> </span>
          <h5>Membership Details</h5>
        </div>
        

        <div class="widget-content nopadding">
          <div class="form-horizontal">
            
            
            <div class="control-group">
              <label class="control-label required">Service:</label>
              <div class="controls">
              <?php
include 'dbcon.php';
$id=$_GET['id'];
$qry= "select * from members where user_id='$id'";
$result=mysqli_query($conn,$qry);
while($row=mysqli_fetch_array($result)){
?> 
                  <label>
                  <input type="radio" value="<?php echo $row['services'];?>" name="services" required
                  <?php if($row['services'])
                  
                    echo "checked";
                ?>
                 />
                   <?php echo $row['services'];?><small>- ₹<?php echo $row['amount'];?> for <?php echo $row['plan'];?> Month/s</small></label>
                   <?php $name=$row['services'];?>
                  <?php
                   }?>   
                   <?php
                   
                  $conn=mysqli_connect("localhost","root","");
                  mysqli_select_db($conn,'gym');
                  $query="Select * from rates where name <> '$name'";
                  $result=mysqli_query($conn,$query);
                  while($row=mysqli_fetch_array($result))
                  {?>
                <label>
                  <input type="radio" value="<?php echo $row['name'];?>" name="services" />
                   <?php echo $row['name'];?><small>- ₹<?php echo $row['charge'];?> for <?php echo $row['duration'];?> Month/s</small></label>
                  <?php
                   }?>
              </div>
            </div>
            <div class="widget-content nopadding">
          <div class="form-horizontal">
          <?php 
    include 'dbcon.php';
    $id=$_GET['id'];
    $qry= "select * from members where user_id='$id'";
    $result=mysqli_query($conn,$qry);
    while($row=mysqli_fetch_array($result)){
    ?>
            <div class="form-actions text-center">
            <input type="hidden" name="id" value="<?php echo $row['user_id'];?>">
              <button type="submit" class="btn btn-success">Update Member Details</button>
            </div>
            </form>

          </div>
          <?php } ?>
          <?php } ?>
<?php }
?>


        </div>

        </div>
      </div>

	</div>
  </div>
  
  
</div></div>


<!--end-main-container-part-->
<!--Footer-part-->




<!--end-Footer-part-->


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