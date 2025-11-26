<?php
include_once "models/model.php";
class controllers{
    public function pagesControllers(){
        if(isset($_GET["action"])){
            $linksControllers = $_GET["action"];

        }else{
            $linksControllers = "../views/Inicio.php";
        }
        $response = linksPages::getlinks($linksControllers);
        include $response;
    }

    public function showTemplate(){
        require_once "views/templete.php";
    }
}