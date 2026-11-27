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

<script>
              function onChange()
              {
                const password=document.querySelector('input[name=password]');
                const confirm=document.querySelector('input[name=pass1]');
                if(confirm.value===password.value)
                {
                    confirm.setCustomValidity('');
                }
                else
                {
                    confirm.setCustomValidity('Passwords do not match');
                }
              }
            </script>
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
<?php $page='members'; include 'includes/sidebar.php'?>
<!--sidebar-menu-->
<div id="content">
<div id="content-header">
  <div id="breadcrumb"> <a href="index.php" title="Go to Home" class="tip-bottom"><i class="fas fa-home"></i> Home</a> <a href="#" class="tip-bottom">Manage Gym Members</a> <a href="#" class="current">Add Gym Members</a> </div>
  <h1 align="center">Add GYM Member</h1>
</div>
<div class="container-fluid">
  <div class="row-fluid">
    <div class="span6">
      <div class="widget-box">
        <div class="widget-title"> <span class="icon"> <i class="fas fa-align-justify"></i> </span>
          <h5>Personal-info</h5>
        </div>
        <div class="widget-content nopadding">
          <form action="add-member-req.php" method="POST" class="form-horizontal">
            <div class="control-group">
              <label class="control-label required">Name :</label>
              <div class="controls">
                <input type="text" class="span11" name="name" placeholder="Enter Name" minlength="2" maxlength="25" required/>
              </div>
            </div>
            <div class="control-group">
              <label class="control-label required">Surname :</label>
              <div class="controls">
                <input type="text" class="span11" name="surname" placeholder="Enter Surname" minlength="2" maxlength="25" required/>
              </div>
            </div>
            <div class="control-group">
              <label class="control-label required" >Email :</label>
              <div class="controls">
                <input type="email" class="span11" name="email" placeholder="Enter Email" maxlength="50" required/>
              </div>
            </div>
            <div class="control-group">
              <label class="control-label required">Set Password :</label>
              <div class="controls">
                <input type="password"  class="span11" name="password" id="id_password" placeholder="Enter Password"  onChange="onChange()" minlength="8" maxlength="8" oninvalid="this.setCustomValidity('Please enter password, it must be of 8 characters.')" oninput="setCustomValidity('')"  required/><i class="far fa-eye" id="togglePassword" style="margin-left: -20px; 
cursor: pointer;"></i>
              </div>
            </div>
            <div class="control-group">
              <label class="control-label required">Confirm Password :</label>
              <div class="controls">
                <input type="password"  class="span11" name="pass1" id="id_pass1" placeholder="Re-enter Password"   onChange="onChange()" minlength="8" maxlength="8" required/><i class="far fa-eye" id="togglePassword1" style="margin-left: -20px; 
cursor: pointer;"></i>
              </div>
            </div>
            <div class="control-group">
              <label class="control-label required">Gender :</label>
              <div class="controls">
              <input type="radio" name="gender" value="Male" required> Male &nbsp;
              <input type="radio" name="gender" value="Female" required> Female
              </div>
            </div>
            
            <?php $newdate=date('Y-m-d', strtotime(' -17 years'));?>
            <div class="control-group">
              <label class="control-label required">Date of Birth :</label>
              <div class="controls">
                <input type="date" name="dob" class="span11 txtdate"  max="<?php echo $newdate;?>" required/>
            </div>
            
          
        </div>
            <div class="control-group">
              <label class="control-label required">Date of Registration :</label>
              <div class="controls">
                <input type="date" name="dor" class="span11 txtdate"  value="<?= date('Y-m-d');?>" max="<?= date('Y-m-d');?>" required/>
            </div>
            
          
        </div>
        <div class="control-group">
              <label class="control-label required">Select Trainer :</label>
              <div class="controls">
              <select name="trainer" required="required" id="select" class="span11 txtdate">
              <option value="">--Select Trainer--</option>  
                            <?php
                  $conn=mysqli_connect("localhost","root","");
                  mysqli_select_db($conn,'gym');
                  
                  $query="Select * from staffs where designation like '%Trainer%'";
                  $result=mysqli_query($conn,$query);
                  while($row=mysqli_fetch_array($result))
                  {?>
                <label>
                  <option value="<?php echo $row['fullname'];?>" name="trainer"> <?php echo $row['fullname'];?>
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
                <input type="text"  name="contact"  pattern="^[6-9][0-9]{9}$" maxlength="10" placeholder="Enter Contact No." class="span11 txtdate" oninvalid="this.setCustomValidity('Please enter contact number, it must starts with 6,7,8 or 9.')" oninput="setCustomValidity('')" required>
                </div>
            </div>
            <div class="control-group">
              <label class="control-label required">Address :</label>
              <div class="controls">
                <textarea class="span11" name="address" placeholder="Enter Address" maxlength="150" required></textarea>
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
                  $conn=mysqli_connect("localhost","root","");
                  mysqli_select_db($conn,'gym');
                  $query="Select * from rates";
                  $result=mysqli_query($conn,$query);
                  while($row=mysqli_fetch_array($result))
                  {?>
                  <label> 
                  <input type="radio" value="<?php echo $row['name'];?>" name="services" required/>
                   <?php echo $row['name'];?><small> - ₹<?php echo $row['charge'];?> for <?php echo $row['duration'];?> Month/s</small></label>
                  <?php
                  }?>
                   
              </div>
            </div>
            <div class="widget-content nopadding">
          <div class="form-horizontal">
            
            <div class="form-actions text-center">
              <button type="submit" class="btn btn-success">Submit Member Details</button>
            </div>
            </form>

          </div>



        </div>

        </div>
      </div>

	</div>
  </div>
  
  
</div></div>


<!--end-main-container-part-->
<!--Footer-part-->




<!--end-Footer-part-->
<script src="../js/custom.js"></script> 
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
<script>
            const togglePassword = document.querySelector('#togglePassword');
  const password = document.querySelector('#id_password');

  togglePassword.addEventListener('click', function (e) {
    // toggle the type attribute
    const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
    password.setAttribute('type', type);
    // toggle the eye slash icon
    this.classList.toggle('fa-eye-slash');
});
            </script>
             <script>
            const togglePassword1 = document.querySelector('#togglePassword1');
  const password1 = document.querySelector('#id_pass1');

  togglePassword1.addEventListener('click', function (e) {
    // toggle the type attribute
    const type = password1.getAttribute('type') === 'password' ? 'text' : 'password';
    password1.setAttribute('type', type);
    // toggle the eye slash icon
    this.classList.toggle('fa-eye-slash');
});
            </script>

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
