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
<link href="../font-awesome/css/font-awesome.css" rel="stylesheet" />
<link rel="stylesheet" href="../css/jquery.gritter.css" />
<link href='http://fonts.googleapis.com/css?family=Open+Sans:400,700,800' rel='stylesheet' type='text/css'>
</head>
<body>

<!--Header-part-->
<div id="header">
  <h1><a href="dashboard.html">GYM CLUB</a></h1>
</div>
<!--close-Header-part--> 


<!--top-Header-menu-->
<?php include '../includes/header.php'?>

<!--sidebar-menu-->
<?php $page="member"; include '../includes/sidebar.php'?>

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
  <div id="breadcrumb"> <a href="index.html" title="Go to Home" class="tip-bottom"><i class="icon-home color"></i> Home</a> <a href="#" class="tip-bottom">Manage Members</a> <a href="#" class="current">Update Member Details</a> </div>
  <h1 align="center">Update Gym Member Details</h1>
</div>
<div class="container-fluid">
  <div class="row-fluid">
    <div class="span6">
      <div class="widget-box">
        <div class="widget-title"> <span class="icon"> <i class="icon-align-justify color"></i> </span>
          <h5>Personal-info</h5>
        </div>
        <div class="widget-content nopadding">

          <form action="edit-member-req.php" method="POST" class="form-horizontal">
            <div class="control-group">
              <label class="control-label required">Name :</label>
              <div class="controls">
                <input type="text" class="span11" name="fullname" value='<?php echo $row['fullname']; ?>' required/>
              </div>
            </div>
            <div class="control-group required">
              <label class="control-label required">Email :</label>
              <div class="controls">
                <input type="text" class="span11" name="email" value='<?php echo $row['email']; ?>' required/>
              </div>
            </div>
            <div class="control-group">
              <label class="control-label required">Password :</label>
              <div class="controls">
                <input type="password"  class="span11" name="password" disabled="" placeholder="**********"  />
                <span class="help-block">Note: Only the members are allowed to change their password.</span>
              </div>
            </div>
            <div class="control-group">
              <label class="control-label required">Gender :</label>
              <div class="controls">
              <select name="gender" required="required" id="select">
                  <option value="Male"
                  <?php if($row['gender']=='Male')
              {
                echo "selected";
              }
              ?>    
                  >Male</option>
                  <option value="Female"
                  <?php if($row['gender']=='Female')
              {
                echo "selected";
              }
              ?>    
                  
                  >Female</option>
                </select>
              </div>
            </div>
            <div class="control-group required">
              <label class="control-label required">Date Of Registration :</label>
              <div class="controls">
                <input type="date" name="dor" class="span11" value='<?php echo $row['dor']; ?>' required/>
                 </div>
            </div>
            
          
        </div>
     
        
        <div class="widget-content nopadding">
          <div class="form-horizontal">
          
          <div class="control-group">
              <label class="control-label required">Plan Expiry Date :</label>
              <div class="controls">
                <input type="date" name="edate" class="span11"  value='<?php echo $row['edate']; ?>' required/>
            </div>
            
          
        </div>
            
        </div>
        <div class="widget-content nopadding">
          <div class="form-horizontal">
            
            <div class="control-group">
              
              
            </div>
          </div>

          </div>



        </div>
      </div>
	  
	
    </div>

    
    
    <div class="span6">
      <div class="widget-box">
        <div class="widget-title"> <span class="icon"> <i class="icon-align-justify color"></i> </span>
          <h5>Contact Details</h5>
        </div>
        <div class="widget-content nopadding">
          <div class="form-horizontal">
            <div class="control-group">
              <label for="normal" class="control-label required">Contact Number :</label>
              <div class="controls">
                <input type="number" id="mask-phone" name="contact" value='<?php echo $row['contact']; ?>' class="span8 mask text" placeholder="987654321" min="1111111111" max="9999999999" required>
                </div>
            </div>
            <div class="control-group">
              <label class="control-label required">Address :</label>
              <div class="controls">
                <textarea class="span11" name="address" maxlength="50" required><?php echo $row['address']; ?></textarea>
              </div>
            </div>
          </div>

              <div class="widget-title"> <span class="icon"> <i class="icon-align-justify color"></i> </span>
          <h5>Membership Details</h5>
        </div>
        <div class="widget-content nopadding">
          <div class="form-horizontal">
            
            
            <div class="control-group">
              <label class="control-label required">Services</label>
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
                  <?php if($row['services']=='Fitness')
                  
                    echo "checked";
                ?>
                  <?php if($row['services']=='Cardio')
                  
                    echo "checked";
                  ?>
                  <?php if($row['services']=='Sauna')
                  
                    echo "checked";
                  ?>
                 />
                   <?php echo $row['services'];?><small>- ₹<?php echo $row['amount'];?> for <?php echo $row['plan'];?> Month/s</small></label>
                  <?php
                   }?>   
                   <?php
                  $conn=mysqli_connect("localhost","root","");
                  mysqli_select_db($conn,'gym');
                  $query="Select * from rates";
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

            <div class="control-group">
              <label for="normal" class="control-label required">Plan Duration: </label>
              <div class="controls">
              <?php
include 'dbcon.php';
$id=$_GET['id'];
$qry= "select * from members where user_id='$id'";
$result=mysqli_query($conn,$qry);
while($row=mysqli_fetch_array($result)){
?> 
                 <select name="plan" required="required" id="select">
                  <option value="1" 
                  <?php if($row['plan']=='1')
                  echo "selected";
                  ?>
                  >1 Month/s</option>
                  <option value="3"
                  <?php if($row['plan']=='3')
                  echo "selected";
                  ?>
                  >3 Month/s</option>
                  <option value="6"
                  <?php if($row['plan']=='6')
                  echo "selected";
                  ?>
                  >6 Month/s</option>
                  <option value="12"
                  <?php if($row['plan']=='12')
                  echo "selected";
                  ?>
                  >12 Month/s</option>

                </select>
               
              </div>
            
            </div>
            <div class="control-group">
              <label class="control-label required">Total Amount :</label>
              <div class="controls">
                <div class="input-append">
                  <span class="add-on">₹</span> 
                  <input type="number" value='<?php echo $row['amount']; ?>' name="amount" min="1" max="1000000" class="span11" />
                  <?php
}?>
              </div>
                  </div>
            
          
            
            <div class="form-actions text-center">
             <!-- user's ID is hidden here -->
             <input type="hidden" name="id" value="<?php echo $row['user_id'];?>">
              <button type="submit" class="btn btn-success">Update Member Details</button>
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
  
 
          </form>
        </div>
      </div>
    </div>
  </div>
</div></div>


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