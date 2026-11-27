<?php session_start();
include('dbcon.php'); ?>
<!DOCTYPE html>
<html lang="en">
    
<head>
        <title>GYM CLUB </title><meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
		<link rel="stylesheet" href="css/bootstrap.min.css" />
		<link rel="stylesheet" href="css/bootstrap-responsive.min.css" />
        <link rel="stylesheet" href="css/matrix-style.css"  />
        <link rel="stylesheet" href="css/matrix-login.css" />
        <link href="font-awesome/css/font-awesome.css" rel="stylesheet" />
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.13.0/css/all.min.css">
        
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
                font {
  display: inline-block;
  width: 160px;
  text-align: right;}
.center11 {
width:1275px;

}
body {
    margin:0px; padding:0px;
    text-align:center;
    align:center;
}
</style>
    </head>
    
    <body>
    

    <form  action="pages/register-cust.php" method="POST" align="center">
             <h4><img src="img/logo.jpeg" alt="Logo" width=200/></h4>
             
				<font color="white" size="3" id="font1">Member Registration</font>
			   <br><br>

                    <div class="center11">
                        
                        <font color="white" size="3" class="required">Name:</font> <input type="text" name="name" placeholder="Enter Name" minlength="2" class="span4" required/>

                    

                    <br><br>
                    <font color="white" size="3" class="required">Surname:</font> <input type="text" name="surname" placeholder="Enter Surname" minlength="2" class="span4" required/>

                    

<br><br>
                        
                            <font color="white" size="3" class="required">Email:</font> <input type="email" name="email" placeholder="Enter Email" class="span4"required/> 
                            

                    <br><br>

                    
                        <font color="white" size="3" class="required">Set Password:</font> <input type="password" name="password" id="id_password" placeholder="Enter Password" minlength="8" maxlength="8" oninvalid="this.setCustomValidity('Please enter password, it must be of 8 characters.')" oninput="setCustomValidity('')" class="span4" required/><i class="far fa-eye" id="togglePassword" style="margin-left: -20px; 
cursor: pointer;"></i>
                        
                    

                <br><br>
                
                    
                        <font color="white" size="3" class="required">Confirm Password:</font> <input type="password" name="pass1" id="id_pass1" placeholder="Re-enter Password" minlength="8" maxlength="8" onChange="onChange()" class="span4" required/><i class="far fa-eye" id="togglePassword1" style="margin-left: -20px; 
cursor: pointer;"></i>
                        
                    

                <br><br>
                       
                            <font color="white" size="3" class="required">Contact No:</font> <input type="text"  pattern="^[6-9][0-9]{9}$" maxlength="10" name="contact" placeholder="Enter Contact No."  oninvalid="this.setCustomValidity('Please enter contact number, it must starts with 6,7,8 or 9.')" oninput="setCustomValidity('')"  class="span4" required>
                        
                        

                    <br><br>
                    <?php $newdate=date('Y-m-d', strtotime(' -17 years'));?>
                            <font color="white" size="3" class="required">Date of Birth :</font> <input type="date" max="<?php echo $newdate;?>" name="dob" class="span4" oninvalid="this.setCustomValidity('Please Select Birthdate')" required>
                        
                        

                    <br><br>
                    
                        <font color="white" size="3" class="required">Address:</font> <textarea name="address" placeholder="Enter Address" class="span4" required/></textarea>
                        
                    

                        <br><br>

                        
                            <font color="white" size="3" class="required">Gender:</font>
                                <select name="gender" required="required" id="select" class="span4" oninvalid="this.setCustomValidity('Please Select Gender')">
                                    <option value="">--Select Gender--</option>
                                    <option value="Male">Male</option>
                                    <option value="Female">Female</option>
                                </select>
                            
                        

                        <br><br>
                        
                    
                            <font color="white" size="3" class="required">Membership:</font>
                 <select name="services" required="required" id="select" class="span4" oninvalid="this.setCustomValidity('Please Select Membership Plan')">
                 <option value="">--Select MemberShip Plan--</option>
                            <?php
                  $conn=mysqli_connect("localhost","root","");
                  mysqli_select_db($conn,'gym');
                  $query="Select * from rates";
                  $result=mysqli_query($conn,$query);
                  while($row=mysqli_fetch_array($result))
                  {?>
                <label>
                  <option value="<?php echo $row['name'];?>" name="services" />
                   <?php echo $row['name'];?><small> - ₹<?php echo $row['charge'];?> for <?php echo $row['duration'];?> Month/s </small></label>
                  <?php
                   }?>
                            </select>
                        
                
                </div>
                        <br>
                        
                         <p style="color:white"><input type="checkbox" required/>  Accept the <a style="color:white" href="http://localhost/Gym-Management-System/Gym-System/terms.php"><u>Terms and Conditions</u></a></p>
                        
                    

                        


                <div class="form-actions">
                <button class="btn btn-info" style="margin-right:20px"><a style="color:white" href="http://localhost/Gym-Management-System/Gym-System/home.php">Go Back</a></button>
                    <button class="btn btn-info" type="SUBMIT">Submit Details</button>
                </div>

                
            </form>
             
            
            
        
        <script src="js/jquery.min.js"></script>  
        <script src="js/matrix.login.js"></script> 
        <script src="js/bootstrap.min.js"></script> 
<script src="js/matrix.js"></script>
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
    </body>

</html>
