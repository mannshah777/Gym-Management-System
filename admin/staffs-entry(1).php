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

<div id="content">
<div id="content-header">
  <div id="breadcrumb"> <a href="index.php" title="Go to Home" class="tip-bottom"><i class="fas fa-home"></i> Home</a> <a href="staffs.php" class="tip-bottom">Staffs</a> <a href="staffs-entry(1).php" class="current">Add Gym Staff</a> </div>
  <h1 class="text-center">Add GYM Staff </i></h1>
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

          <form action="added-staffs.php" method="POST" class="form-horizontal">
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
              <label class="control-label required">Email :</label>
              <div class="controls">
                <input type="email" class="span11" name="email" placeholder="Enter Email" maxlength="50" required/>
              </div>
            </div>
            <div class="control-group">
              <label class="control-label required">Set Password :</label>
              <div class="controls">
                <input type="password"  class="span11" name="password" id="id_password" placeholder="Enter Password" onChange="onChange()" minlength="8" maxlength="8"  oninvalid="this.setCustomValidity('Please enter password, it must be of 8 characters.')" oninput="setCustomValidity('')" required /><i class="far fa-eye" id="togglePassword" style="margin-left: -20px; 
cursor: pointer;"></i>
              </div>
            </div>
            <div class="control-group">
              <label class="control-label required">Confirm Password :</label>
              <div class="controls">
                <input type="password"  class="span11" name="pass1"  id="id_pass1" placeholder="Re-enter Password" onChange="onChange()" minlength="8" maxlength="8" required /><i class="far fa-eye" id="togglePassword1" style="margin-left: -20px; 
cursor: pointer;"></i>
              </div>
            </div>
            <?php $newdate=date('Y-m-d', strtotime(' -21 years'));?>
            <div class="control-group">
              <label class="control-label required">Date Of Birth :</label>
              <div class="controls">
                <input type="date"  name="dob" class="span11"  max="<?php echo $newdate;?>" required>
               
                </div>
            </div>
            <div class="control-group">
              <label class="control-label required">Gender :</label>
              <div class="controls">
              <input type="radio" name="gender" value="Male" required> Male &nbsp;
              <input type="radio" name="gender" value="Female" required> Female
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
                <input type="text" id="mask-phone" name="contact" placeholder="Enter Contact No." class="span11"  pattern="^[6-9][0-9]{9}$" maxlength="10" oninvalid="this.setCustomValidity('Please enter contact number, it must starts with 6,7,8 or 9.')" oninput="setCustomValidity('')" required>
               
                </div>
            </div>
            <div class="control-group">
              <label class="control-label required">Address :</label>
              <div class="controls">
                <textarea class="span11" name="address" placeholder="Enter Address" maxlength="150" required></textarea>
              </div>
            </div>
            <div class="control-group">
                  <label class="control-label required">Designation</label>
                  <div class="controls">
                  <select name="designation" id="designation" class="span11"required>
                  <option value="">--Select Designation--</option>
                    <option value="Cashier">Cashier</option>
                    <option value="Trainer">Trainer</option>
                    <option value="GYM Assistant">GYM Assistant</option>
                    <option value="Front Desk Staff">Front Desk Staff</option>
                    </select>
                  </div>
                </div>
			
			
          </div>

           

            <div class="form-actions text-center">
            
              <button type="submit" class="btn btn-success">Submit</button>
            </div>

            </form>

          </div>



        </div>

        </div>
      </div>

	
  </div>
  
  <div class="row-fluid">
   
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