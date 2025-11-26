<?php
$numero=3;
echo $numero;
print_r($numero);
var_dump($numero);
echo "<br>";
$data = "hola";
echo $data;
print_r($data);
var_dump($data);
echo "<br>";
$bol = true;
echo $bol;
var_dump($bol);
echo "<br>";
$vector = array("dato1","dato2","dato3");
echo "<br>";
print_r($vector);
echo "<br>";
echo $vector[1];
echo "<br>";
var_dump($vector);
echo "<br>";

//arreglo
$colors =array("color1"=>"rojo","color2"=>"verde","color3"=>"azul");
echo $colors["color2"];
echo "<br>";
echo $colors["color3"];
echo "<br>";

//objetos
//si no corre se hace 
$objeto=new stdClass();
$objeto=(object) ["nombre"=>"Juan","apellido"=>"Perez","edad"=>30];
echo "el nombre de este usuario es: ".$objeto->nombre;
print_r("<br>");
print_r("el apellido de este usuario es: ".$objeto->apellido);
echo "<br>";
echo($objeto->edad);
echo "<br>";
var_dump($objeto);
echo "<br>";

function hol(){
    echo "Hola como estas";
}
echo "<br>";
hol();
function saludar($llegada){
    echo "hola, tu llegaste a las: ".$llegada;
}

saludar("10:00 am");
echo "<br>";

function message($mesage){
    return "Dejaron el siguiente mensaje: ".$mesage;
}
echo "<br>";

echo message("buenos dias");
echo "<br>";

$vehicle1=(object)["placa"=>"ABC123","marca"=>"TOYOTA","modelo"=>"F150"];
$vehicle2=(object)["placa"=>"ABC121","marca"=>"FORD","modelo"=>"F180"];

function showVehicles($vehicle){
    echo "<br>";
    echo "el automovil tiene placa: ".$vehicle->placa;
    echo "<br>";    
    echo "la marca es: ".$vehicle->marca;
    echo "<br>";
    echo "el modelo es: ".$vehicle->modelo;
    echo "<br>";
}
echo "Primer Vehiculo";
showVehicles($vehicle1);
echo "<br>";
echo "Segundo Vehiculo";
showVehicles($vehicle2);

$num1 = 10;
$num2 = 8;
if($num1<$num2){
    echo "la condicion es verdadera";
    echo "<br>";
}else{
    echo "la condicion es falsa";
    echo "<br>";
}

foreach($vector as $val){
    echo $val;
    echo "<br>";
}

$cont = 0;
$data = "dato";
while($cont<3){
    echo "el nuevo valor es: ".$data.$cont;
    $vector[]=$data.$cont;
    echo "<br>";
    $cont++;
}

foreach($vector as $val){
    echo $val;
    echo "<br>";
}
$cont=0;
foreach($vector as $val){
    echo "intentos: ".$cont;
    echo "<br>";
    if($val=="dato3"){
        echo "se encontro el valor buscado: ".$val;
        echo "<br>";
        break;
    }
    $cont++;
}


?>