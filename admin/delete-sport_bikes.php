<?php
include("connection.php"); 
$q = "delete from sport_bikes where id='{$_GET['id']}'";
$con->query($q);
unlink("img/".$_GET['img']);
header('location:sport_bikes.php');
?>