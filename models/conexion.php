<?php

$server = "localhost:3306";
$user = "root";
$pass = "";
$db = "cv";

$conexion = new mysqli($server, $user, $pass, $db);

if ($conexion->connect_error) {
    die("Connection failed: " . $conexion->connect_error);   
}else{
    
}
?>