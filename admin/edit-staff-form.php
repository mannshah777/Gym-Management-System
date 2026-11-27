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
  <h1><a href="dashboard.html">GYM CLUB</a></h1>
</div>
<!--close-Header-part--> 


<!--top-Header-menu-->
<?php include 'includes/topheader.php'?>


<!--sidebar-menu-->
<?php $page='staff'; include 'includes/sidebar.php'?>
<!--sidebar-menu-->

<?php
include 'dbcon.php';
$id=$_GET['id'];
$qry= "select * from staffs where user_id='$id'";
$result=mysqli_query($conn,$qry);
while($row=mysqli_fetch_array($result)){
?> 

<div id="content">
<div id="content-header">
  <div id="breadcrumb"> <a href="index.php" title="Go to Home" class="tip-bottom"><i class="fas fa-home"></i> Home</a> <a href="staffs.php" class="tip-bottom">Staffs</a> <a href="edit-staff-form.php" class="current">Update Staff </a> </div>
  <h1 class="text-center">Update Staff Detail </h1>
</div>
<div class="container-fluid">
  <hr>
  <div class="row-fluid">
    <div class="span6">
      <div class="widget-box">
        <div class="widget-title"> <span class="icon"> <i class="fas fa-align-justify"></i> </span>
          <h5>Staff-Details</h5>
        </div>
        <div class="widget-content nopadding">

          <form action="edit-staff-req.php" method="POST" class="form-horizontal">
            <div class="control-group">
              <label class="control-label required">Name :</label>
              <div class="controls">
                <input type="text" class="span11" name="fullname" value='<?php echo $row['fullname']; ?>' minlength="2" maxlength="50" required/>
              </div>
            </div>
            <div class="control-group">
              <label class="control-label required">Email :</label>
              <div class="controls">
                <input type="text" class="span11" name="email" value='<?php echo $row['email']; ?>' maxlength="50" required/>
              </div>
            </div>
            
            <?php $newdate=date('Y-m-d', strtotime(' -21 years'));?>
            <div class="control-group">
              <label class="control-label required">Date Of Birth :</label>
              <div class="controls">
                <input type="date"  name="dob" class="span11" value="<?php echo $row['dob']; ?>" max="<?php echo $newdate;?>" required>
               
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
           
            
          
        </div>
     
        
        <div class="widget-content nopadding">
          <div class="form-horizontal">
          
        </div>
        <div class="widget-content nopadding">
          
          </div>


        </div>
      </div>
	
    </div>

    <div class="span6">
      <div class="widget-box">
        <div class="widget-title"> <span class="icon"> <i class="fas fa-align-justify"></i> </span>
          <h5>Staff-Details</h5>
        </div>
        <div class="widget-content nopadding">
          <div class="form-horizontal">
            <div class="control-group">
              <label for="normal" class="control-label required">Contact Number :</label>
              <div class="controls">
                <input type="text" id="mask-phone" name="contact" value='<?php echo $row['contact']; ?>' class="span11" pattern="^[6-9][0-9]{9}$" maxlength="10" required>
               
                </div>
            </div>
            <div class="control-group">
              <label class="control-label required">Address :</label>
              <div class="controls">
                <textarea class="span11" name="address"  maxlength="150" required/><?php echo $row['address']; ?></textarea>
              </div>
            </div>
			
            <div class="control-group">
                  <label class="control-label required">Designation :</label>
                  <div class="controls">
                  <select name="designation" id="designation" class="span11"required>
                    <option value="Cashier"
                  <?php if($row['designation']=='Cashier')
              {
                echo "selected";
              }
              ?>    
                    >Cashier</option>
                    <option value="Trainer"
                    <?php if($row['designation']=='Trainer')
              {
                echo "selected";
              }
              ?>                        
                    >Trainer</option>
                    <option value="GYM Assistant"
                    <?php if($row['designation']=='GYM Assistant')
              {
                echo "selected";
              }
              ?>    
                    >GYM Assistant</option>
                    <option value="Front Desk Staff"
                    <?php if($row['designation']=='Front Desk Staff')
              {
                echo "selected";
              }
              ?>    
                    >Front Desk Staff</option>
                    </select>
                  </div>
                </div>
			
			
          </div>

           

            <div class="form-actions text-center">
             <!-- user's ID is hidden here -->
             <input type="hidden" name="id" value="<?php echo $row['user_id'];?>">
              <button type="submit" class="btn btn-success">Update Staff Details</button>
            </div>

            </form>

          </div>
<?php
}
?>


        </div>

        </div>
      </div>

	
  </div>
  
  <div class="row-fluid">
   
  </div>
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