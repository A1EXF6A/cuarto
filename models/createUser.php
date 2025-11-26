<?php
include_once "conexion.php";
header('Content-Type: application/json; charset=utf-8');

$cedula = $_POST['est_cedula'];
$nombre = $_POST['est_nombre'];
$apellido = $_POST['est_apellido'];
$direccion = $_POST['est_direccion'];
$telefono = $_POST['est_telefono'];
$genero = $_POST['est_genero'];
$sql = "INSERT INTO estudiante (est_cedula, est_nombre, est_apellido, est_direccion, est_telefono, est_genero) VALUES ('$cedula', '$nombre', '$apellido', '$direccion', '$telefono', '$genero')";   
if($conexion->query($sql) === TRUE){
    $response = array("success" => true);
} else {
    $response = array("success" => false, "errorMsg" => $conexion->error);
}
echo json_encode($response);
?>