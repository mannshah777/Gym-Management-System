<?php

session_start();
//the isset function to check username is already loged in and stored on the session
if(!isset($_SESSION['user_id'])){
header('location:../index.php');	
}

if(isset($_GET['id'])){
$id=$_GET['id'];

include 'dbcon.php';


$qry="delete from members where user_id=$id";
$result=mysqli_query($con,$qry);
$qry1="delete from reminder where user_id=$id";
$result1=mysqli_query($con,$qry1);
$qry2="delete from attendance where user_id=$id";
$result2=mysqli_query($con,$qry2);
$qry3="delete from task where user_id=$id";
$result3=mysqli_query($con,$qry3);
if($result){
    echo "DELETED";
    header('Location:../allmembers.php');   
} else{
    echo"ERROR!!";
}
}
?>