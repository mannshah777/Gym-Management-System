<?php
//Start session
session_start();
//Check whether the session variable is present or not
if (!isset($_SESSION['user_id'])) {
    header("location: index.php");
    exit();
}
?>