<?php
@session_start();
$name = $_GET['name'];
$value = $_GET['value'];
$_SESSION[$name] = $value;
