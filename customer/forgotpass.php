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
        <style>
            font {
  display: inline-block;
  width: 80px;
  margin-top:10px;
  text-align: center;}
            </style>
    </head>
    
    <body>
    
        <div id="loginbox">            
            <form id="loginform" method="POST" class="form-vertical" action="#">
            <div class="control-group normal_text"> <h3><img src="img/logo.jpeg" alt="Logo" /></h3></div>
            <h4 style="color:white; margin-right:-15px" align="center">Forgot Password Page </h4>
                <div class="control-group">
                    <div class="controls">
                        <div class="main_input_box">
                        <font color="white" size="3" class="required">Email:</font><input type="email" name="email" placeholder="Enter Email"required/>
                        </div>
                    </div>
                </div>
                
                
                <div class="form-actions">
                    <span class="pull-left"><a href="http://localhost/Gym-Management-System/Gym-System/home.php" class="flip-link btn btn-info" id="to-recover">Go Back</a></span>
                    <span class="pull-right"><button type="submit" name="login" class="btn btn-success" >Send Mail</button></span>
                </div>          
            </form>
            <?php
              
              use PHPMailer\PHPMailer\PHPMailer;
              use PHPMailer\PHPMailer\SMTP;
              use PHPMailer\PHPMailer\Exception;
           
              require 'vendor\autoload.php';
              
              function send_email($email1,$user_id)
              {
               $mail=new PHPMailer;                      //Enable verbose debug output
               $mail->isSMTP();                                            //Send using SMTP
               $mail->Host       = 'smtp.gmail.com';                     //Set the SMTP server to send through
               $mail->SMTPAuth   = true;                                   //Enable SMTP authentication
               $mail->Username   = 'gymclub.748@gmail.com';                     //SMTP username
               $mail->Password   = 'yizlarqwahcozuol';                               //SMTP password
               $mail->SMTPSecure = 'ssl' ;           //Enable implicit TLS encryption
               $mail->Port       = 465;                                    //TCP port to connect to; use 587 if you have set `SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS`
           
               //Recipients
               $mail->setFrom('gymclub.748@gmail.com', 'GYM CLUB');
               $mail->addAddress($email1);     //Add a recipient
               
           
               //Attachments
                 //Optional name
           
               //Content
               $mail->isHTML(true);                                  //Set email format to HTML
               $mail->Subject = 'Password Reset';
               $mail->Body    = 'Click on Below Link to change password...
               <br><br>
               <a href="http://localhost/Gym-Management-System/Gym-System/customer/forgetpass_member.php?id='.$user_id.'">Click Here';
               
           
               $mail->send();
           
           } 
                if (isset($_POST['login']))
                    {
                        $email = $_POST['email'];
                        
                        
                        $query 		= mysqli_query($con, "SELECT * FROM members WHERE email='$email'");
                        $row		= mysqli_fetch_array($query);
                        $num_row 	= mysqli_num_rows($query);
                        
                        if ($num_row > 0) 
                            {			
                                $email1=$row['email'];
                                $user_id=$row['user_id'];
                                	
                                send_email($email1,$user_id);
                                    echo "<div class='alert alert-success alert-dismissible' role='alert'>
                                    Email Sent Successfully
                                    <button type='button' class='close' data-dismiss='alert' aria-label='Close'>
                                        <span aria-hidden='true'>&times;</span>
                                    </button>
                                    </div>"; 
                                
                            }
                        else
                            {
                                echo "<div class='alert alert-danger alert-dismissible' role='alert'>
                                Invalid Email Entered..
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
    </body>
</html>
