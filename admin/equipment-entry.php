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
<?php $page='equipment'; include 'includes/sidebar.php'?>
<!--sidebar-menu-->

<div id="content">
<div id="content-header">
  <div id="breadcrumb"> <a href="index.php" title="Go to Home" class="tip-bottom"><i class="fas fa-home"></i> Home</a> <a href="equipment.php" class="tip-bottom">Gym Equipments</a> <a href="#" class="current">Add Equipments</a> </div>
  <h1 align="center">Add GYM Equipment</h1>
</div>
<div class="container-fluid">
  <hr>
  <div class="row-fluid">
    <div class="span6">
      <div class="widget-box">
        <div class="widget-title"> <span class="icon"> <i class="fas fa-align-justify"></i> </span>
          <h5>Eqipment-info</h5>
        </div>
        <div class="widget-content nopadding">
          <form action="add-equipment-req.php" method="POST" class="form-horizontal">
            <div class="control-group">
              <label class="control-label required">Equipment Name :</label>
              <div class="controls">
                <input type="text" class="span11" name="name" placeholder="Enter Equipment Name" maxlength="50" required />
              </div>
            </div>
            <div class="control-group">
              <label class="control-label required">Description :</label>
              <div class="controls">
              <textarea class="span11" name="description" placeholder="Short Description" maxlength="150"required /></textarea>
              </div>
            </div>
           
            
            <div class="control-group">
              <label class="control-label required">Date of Purchase :</label>
              <div class="controls">
                <input type="date" name="date" class="span11" value="<?= date('Y-m-d');?>" max="<?= date('Y-m-d');?>" required/>
                </div>
            </div>

            <div class="control-group">
              <label class="control-label required">Quantity :</label>
              <div class="controls">
                <input type="number" class="span11" name="quantity" placeholder="Equipment Qty" min="1" max="50"required />
              </div>
            </div>
            
          
        </div>
     
        
        <div class="widget-content nopadding">
          <div class="form-horizontal">
          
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
          <h5>Vendor Details</h5>
        </div>
        <div class="widget-content nopadding">
          <div class="form-horizontal">
            
            <div class="control-group">
              <label class="control-label required">Vendor Name :</label>
              <div class="controls">
                <input type="text" class="span11" name="vendor" placeholder="Enter Vendor Name" minlength="2" maxlength="50" required />
              </div>
            </div>

            <div class="control-group">
              <label class="control-label required">Address :</label>
              <div class="controls">
                <textarea class="span11" name="address" placeholder="Enter Vendor Address" maxlength="150" required /></textarea>
              </div>
            </div>

            <div class="control-group">
              <label for="normal" class="control-label required">Contact Number :</label>
              <div class="controls">
                <input type="text" id="mask-phone" name="contact"  pattern="^[6-9][0-9]{9}$" maxlength="10" class="span11" placeholder="Enter Contact No." required>
               
                </div>
            </div>

          </div>

              <div class="widget-title"> <span class="icon"> <i class="fas fa-align-justify"></i> </span>
          <h5>Pricing</h5>
        </div>
        <div class="widget-content nopadding">
          <div class="form-horizontal">
            
            
    

            <div class="control-group">
              <label class="control-label required">Total Cost: </label>
              <div class="controls">
                <div class="input-append">
                  <span class="add-on">₹</span> 
                  <input type="number" placeholder="5000" name="amount" class="span16" min="1" max="1000000"required>
                  </div>
              </div>
            </div>
           
          
            
            <div class="form-actions text-center">
              <button type="submit" class="btn btn-success">Submit Details</button>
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
