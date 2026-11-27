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
<?php $page="equipment"; include '../includes/sidebar.php'?>

<!--sidebar-menu-->
    <?php
        include 'dbcon.php';
        $id=$_GET['id'];
        $qry= "select * from equipment where id='$id'";
        $result=mysqli_query($conn,$qry);
        while($row=mysqli_fetch_array($result)){
    ?> 

<div id="content">
<div id="content-header">
  <div id="breadcrumb"> <a href="index.php" title="Go to Home" class="tip-bottom"><i class="icon-home color"></i> Home</a> <a href="#" class="tip-bottom">Gym Equipments</a> <a href="#" class="current">Update Equipments</a> </div>
  <h1 align="center">Update Gym Equipment</h1>
</div>
<div class="container-fluid">
  <hr>
  <div class="row-fluid">
    <div class="span6">
      <div class="widget-box">
        <div class="widget-title"> <span class="icon"> <i class="icon-align-justify color"></i> </span>
          <h5>Equipment-info</h5>
        </div>
        <div class="widget-content nopadding">
          <form action="edit-equipment-req.php" method="POST" class="form-horizontal">
            <div class="control-group">
              <label class="control-label required">Equipment Name :</label>
              <div class="controls">
                <input type="text" class="span11" name="name" value='<?php echo $row['name']; ?>' minlength="2" required />
              </div>
            </div>
            <div class="control-group">
              <label class="control-label required">Short Description :</label>
              <div class="controls">
                <input type="text" class="span11" name="description" value='<?php echo $row['description']; ?>' required />
              </div>
            </div>
           
            
            <div class="control-group required">
              <label class="control-label required">Date of Purchase :</label>
              <div class="controls">
                <input type="date" name="date" value='<?php echo $row['date']; ?>' class="span11" required/>
                 </div>
            </div>

             <div class="control-group required">
              <label class="control-label required">Quantity :</label>
              <div class="controls">
                <input type="number" class="span4" name="quantity" value='<?php echo $row['quantity']; ?>' min="1" max="10" required />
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
        <div class="widget-title"> <span class="icon"> <i class="icon-align-justify color"></i> </span>
          <h5>Vendor Details</h5>
        </div>
        <div class="widget-content nopadding">
          <div class="form-horizontal">
            <div class="control-group">
              <label for="normal" class="control-label required">Contact Number :</label>
              <div class="controls">
                <input type="number" id="mask-phone" name="contact" min="1111111111" max="9999999999" value='<?php echo $row['contact']; ?>' class="span8 mask text" required>
               
                </div>
            </div>
            <div class="control-group">
              <label class="control-label required">Vendor Name :</label>
              <div class="controls">
                <input type="text" class="span11" name="vendor" value='<?php echo $row['vendor']; ?>' minlength="2" required />
              </div>
            </div>

            <div class="control-group">
              <label class="control-label required">Address :</label>
              <div class="controls">
                <textarea class="span11" name="address" required maxlength="100"/><?php echo $row['address']; ?></textarea>
              </div>
            </div>
          </div>

              <div class="widget-title"> <span class="icon"> <i class="icon-align-justify color"></i> </span>
          <h5>Pricing</h5>
        </div>
        <div class="widget-content nopadding">
          <div class="form-horizontal">
            
            
    

            <div class="control-group">
              <label class="control-label required">Total Cost: </label>
              <div class="controls">
                <div class="input-append">
                  <span class="add-on">₹</span> 
                  <input type="number" placeholder="5000" name="amount" value='<?php echo $row['amount']; ?>' class="span11" min="1" max="1000000" required>
                  </div>
              </div>
            </div>
            
          
            
            <div class="form-actions text-center">
                <!-- user's ID is hidden here -->
             <input type="hidden" name="id" value="<?php echo $row['id'];?>">
              <button type="submit" class="btn btn-success">Submit Details</button>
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
