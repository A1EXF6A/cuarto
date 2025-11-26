<?php
include "conexion.php";
$cedula = $_GET['est_cedula'];
$sql = "select * from estudiante where est_cedula='$cedula'";
$response=$conexion->query($sql);
$result=array();
if($response->num_rows>0){
    while($row=$response->fetch_array()){
        array_push($result,$row);
    }
}else{
    echo "No hay datos";
}
echo(json_encode($result));
?>