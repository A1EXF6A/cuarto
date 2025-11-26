<?php
class vehicle{
    public $placa; 
    public $marca; 
    public $modelo;

    public function __construct($placa,$marca,$modelo){
        $this->placa=$placa;
        $this->marca=$marca;    
        $this->modelo=$modelo;
    }

    public function showVehicle(){
        echo "el automovil tiene placa: ".$this->placa;
        echo "<br>";    
        echo "la marca es: ".$this->marca;
        echo "<br>";
        echo "el modelo es: ".$this->modelo;
        echo "<br>";
    }
}
/*
$ve = new vehicle();
$ve->placa="ABC123";
$ve->marca="TOYOTA";    
$ve->modelo="F150";
$ve->showVehicle();*/
echo "<br>";
$ve1 = new vehicle("XYZ789","HONDA","CIVIC");
$ve1->showVehicle();
?>