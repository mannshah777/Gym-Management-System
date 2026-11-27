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
        
		<link href='http://fonts.googleapis.com/css?family=Open+Sans:400,700,800' rel='stylesheet' type='text/css'>

    </head>
    
    <body>
    
    <div id="loginbox">            
            <form id="loginform" class="form-vertical" method="POST" action="#">
            <div class="control-group normal_text"> <h3><img src="img/logo.jpeg" alt="Logo" /></h3></div>
				 <div class="control-group normal_text"> <h4>Member Login</h4></div>
                <div class="control-group">
                    <div class="controls">
                        <div class="main_input_box">
                            <span class="add-on bg_lg"><i class="icon-user"> </i></span><input type="email" name="email" placeholder="Email" required/>
                        </div>
                    </div>
                </div>
                <div class="control-group">
                    <div class="controls">
                        <div class="main_input_box">
                            <span class="add-on bg_ly"><i class="icon-lock"></i></span><input type="password" name="pass" placeholder="Password" minlength="8" maxlength="8"required/>
                        </div>
                    </div>
                </div>
                <a href="forgotpass.php"><p style="color:white"align="right"><u>Forgot Password?</u></p></a>
                <div class="form-actions">
                    <span class="pull-left"><a href="register.php" class="flip-link btn btn-info" id="to-recover">Register Now!</a></span>
                    <span class="pull-right"><button type="submit" name="login" class="btn btn-success" >Member Login</button></span>
                </div>
                
                
                <?php
                if (isset($_POST['login']))
                    {
                        $email = mysqli_real_escape_string($con, $_POST['email']);
                        $password = mysqli_real_escape_string($con, $_POST['pass']);

                        
                        
                        $query 		= mysqli_query($con, "SELECT * FROM members WHERE  password='$password' and email='$email' and status='Active'");
                        $row		= mysqli_fetch_array($query);
                        $num_row 	= mysqli_num_rows($query);
                        
                        if ($num_row > 0) 
                            {			
                                $_SESSION['user_id']=$row['user_id'];
                                header('location:pages/index.php');
                                
                            }
                        else
                            {
                                echo "<div class='alert alert-danger alert-dismissible' role='alert'>
                                Invalid Email/Password or Account has been Expired!
                                <button type='button' class='close' data-dismiss='alert' aria-label='Close'>
                                    <span aria-hidden='true'>&times;</span>
                                </button>
                                </div>";
                            }
                    }
            ?>
            </form>
            
        </div>           
            
            
        
        <script src="js/jquery.min.js"></script>  
        <script src="js/matrix.login.js"></script> 
        <script src="js/bootstrap.min.js"></script> 
<script src="js/matrix.js"></script>
<script langauge="javascript" type="text/javascript">
            window.history.forward();
            </script>
    </body>

</html>
