<?php
include("connection.php"); 
$q = "delete from commuter_bikes where id='{$_GET['id']}'";
$con->query($q);
unlink("img/".$_GET['img']);
header('location:commuter_bikes.php');
?>