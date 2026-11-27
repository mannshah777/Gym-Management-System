<?php

$servername="localhost";
$uname="root";
$pass="";
$db="gym";

$conn=mysqli_connect($servername,$uname,$pass,$db);

if(!$conn){
    die("Connection Failed");
}
$date=date('Y-m-d');
$sql = "SELECT * FROM attendance where curr_date='$date' AND present='1'";
                $query = $conn->query($sql);

                echo "$query->num_rows";
?>