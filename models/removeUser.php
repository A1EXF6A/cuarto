<?php
include_once "conexion.php";
$cedula = $_GET['est_cedula'];
$sql = "DELETE FROM estudiante WHERE est_cedula = '$cedula'";
if($conexion->query($sql) === TRUE){
    $response = array("success" => true);
} else {
    $response = array("success" => false, "errorMsg" => $conexion->error);
}
echo json_encode($response);
?>