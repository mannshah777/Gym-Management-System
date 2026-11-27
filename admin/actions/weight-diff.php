<?php

$servername="localhost";
$uname="root";
$pass="";
$db="gym";

$conn=mysqli_connect($servername,$uname,$pass,$db);

if(!$conn){
    die("Connection Failed");
}
$sql1="select * from members where user_id='$id'";
$result=mysqli_query($conn,$sql1);
while($row=mysqli_fetch_array($result))
{
if($row['curr_weight']>$row['ini_weight']){
$sql = "SELECT SUM( curr_weight - ini_weight) FROM members WHERE user_id='$id'";
        $amountsum = mysqli_query($conn, $sql) or die(mysqli_error($sql));
        $row_amountsum = mysqli_fetch_assoc($amountsum);
        $totalRows_amountsum = mysqli_num_rows($amountsum);
        echo "Your Weight is ".$row_amountsum['SUM( curr_weight - ini_weight)']." KG greater than initial required weight.";
}
else
{
    $sql2 = "SELECT SUM( ini_weight - curr_weight) FROM members WHERE user_id='$id'";
    $amountsum1 = mysqli_query($conn, $sql2) or die(mysqli_error($sql2));
    $row_amountsum1 = mysqli_fetch_assoc($amountsum1);
    $totalRows_amountsum1 = mysqli_num_rows($amountsum1);
    echo "Your Weight is ".$row_amountsum1['SUM( curr_weight - ini_weight)']." KG less than initial required weight.";
}  
}              
?>