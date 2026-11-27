<?php
error_reporting(E_ALL ^ E_NOTICE);
session_start();
//the isset function to check username is already loged in and stored on the session
if(!isset($_SESSION['user_id'])){
header('location:../index.php');
	
}
?>
<?php
  

$servername="localhost";
$uname="root";
$pass="";
$db="gym";

$con=mysqli_connect($servername,$uname,$pass,$db);

if(!$con){
    die("Connection Failed");
}

error_reporting(E_ALL ^ E_NOTICE);
$sql = "SELECT reminder FROM members WHERE user_id='".$_SESSION['user_id']."'";
                $query = $con->query($sql);

                while($row=mysqli_fetch_array($query)){
                    if($row['reminder']==1)
                    {
                        
                        echo 1;
                        break;
                    }
                    else
                    {
                    
                        echo 0;
                        break;
                    }
                }

?>