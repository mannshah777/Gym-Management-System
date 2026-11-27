<?php

session_start();
if(!isset($_SESSION['user_id'])){
header('location:../index.php');	
}

if(isset($_GET['id'])){
$id=$_GET['id'];
$date=date('Y-m-d');
$message="Payment Reminder Sent";
include 'dbcon.php';


$qry1="UPDATE members SET reminder = '1' where user_id=$id";
$result1=mysqli_query($conn,$qry1);
$qry2="insert into reminder(user_id,date,message) values ('$id ','$date','$message')";
$result2=mysqli_query($conn,$qry2);
if($result1 && $result2){
    echo '<script>alert("Notification sent to selected customer!")</script>';
    echo '<script>window.location.href = "payment.php";</script>';
    
}else{
    echo"ERROR!!";
}
}
?>