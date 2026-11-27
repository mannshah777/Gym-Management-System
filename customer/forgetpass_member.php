<?php session_start();
 include('dbcon.php'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
        <title>GYM CLUB</title><meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
		<link rel="stylesheet" href="css/bootstrap.min.css" />
		<link rel="stylesheet" href="css/bootstrap-responsive.min.css" />
        <link rel="stylesheet" href="css/matrix-style.css" />
        <link rel="stylesheet" href="css/matrix-login.css" type="text/css"<?php echo time();?>/>
        <link href="font-awesome/css/fontawesome.css" rel="stylesheet" />
        <link href="font-awesome/css/all.css" rel="stylesheet" />
		<link href='http://fonts.googleapis.com/css?family=Open+Sans:400,700,800' rel='stylesheet' type='text/css'>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.13.0/css/all.min.css">
        <script>
              function OnChange()
              {
                const password=document.querySelector('input[name=pass]');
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
  width: 300px;
  text-align: left;}
            </style>
    </head>
    
    <body>
    
        <div id="loginbox">            
            <form id="loginform" method="POST" class="form-vertical" action="#">
            <div class="control-group normal_text"> <h3><img src="img/logo.jpeg" alt="Logo" /></h3></div>
                <div class="control-group">
                    
                <div class="control-group">
                    <div class="controls">
                        <div class="main_input_box">
                        <font color="white" size="3" class="required">Set New Password</font><input type="password" name="pass" placeholder="Enter Password"  id="id_password" onChange="OnChange()" minlength="8" maxlength="8" oninvalid="this.setCustomValidity('Please enter password, it must be of 8 characters.')" oninput="setCustomValidity('')" required /><i class="far fa-eye" id="togglePassword" style="margin-left: -30px; 
cursor: pointer; margin-top:15px"></i>
                        </div>
                    </div>
                </div>
                <div class="control-group">
                    <div class="controls">
                        <div class="main_input_box">
                        <font color="white" size="3" class="required">Confirm Password</font><input type="password" name="pass1" placeholder="Re-enter Password"  id="id_pass1" onChange="OnChange()" minlength="8" maxlength="8"required /><i class="far fa-eye" id="togglePassword1" style="margin-left: -30px; 
cursor: pointer; margin-top:15px"></i>
                        </div>
                    </div>
                </div>
                
                <div class="form-actions">
                    <span class="pull-left"><a href="http://localhost/Gym-Management-System/Gym-System/home.php" class="flip-link btn btn-info" id="to-recover">Go Back</a></span>
                    <span class="pull-right"><button type="submit" name="login" class="btn btn-success" >Submit</button></span>
                </div>          
            </form>
            <?php
                if (isset($_POST['login']))
                    {
                        $user_id = $_GET['id'];
                        $password = mysqli_real_escape_string($con, $_POST['pass']);

                    
                        
                        $query 		= mysqli_query($con, "SELECT * FROM members WHERE user_id='$user_id'");
                        $row		= mysqli_fetch_array($query);
                        $num_row 	= mysqli_num_rows($query);
                        
                        if ($num_row > 0) 
                            {			
                                $query1=mysqli_query($con,"update members set password='$password' where user_id='$user_id'");
                                if($query1)
                                {
                                    echo "<div class='alert alert-success alert-dismissible' role='alert'>
                                    Password Changed Successfully....
                                    <button type='button' class='close' data-dismiss='alert' aria-label='Close'>
                                        <span aria-hidden='true'>&times;</span>
                                    </button>
                                    </div>"; 
                                }
                            }
                        else
                            {
                                echo "<div class='alert alert-danger alert-dismissible' role='alert'>
                                error
                                <button type='button' class='close' data-dismiss='alert' aria-label='Close'>
                                    <span aria-hidden='true'>&times;</span>
                                </button>
                                </div>";
                            }
                    }
            ?>
        </div>
        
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
