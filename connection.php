<?php
 $con = new mysqli('localhost', 'root', '' , 'bike_db');
 if ($con ->connect_error){
   die ("Connection failed: " . $con ->connect_error);
 }
?>
