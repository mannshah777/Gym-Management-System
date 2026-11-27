<?php

$servername="localhost";
$uname="root";
$pass="";
$db="gym";

$conn=mysqli_connect($servername,$uname,$pass,$db);

if(!$conn){
    die("Connection Failed");
}

$sql = "SELECT * FROM attendance where curr_date like '%date(Y-m-d)%'";
                $query = $conn->query($sql);

                echo "$query->num_rows";
?>