<?php
$name = $_GET['name'];
$value = $_GET['value'];
$days = $_GET['days'];

@setcookie($name, $value, time()+60*60*24*$days, "/"); 
?>