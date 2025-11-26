<?php
//get pasa paramtros de fonrma no segura por el navegador -> se puede ver en la url
//post de forma segura -> no se ve los parametros en la url
class linksPages{
    public static function getlinks($link){
        if($link==" Inicio"|| $link=="Nosotros"|| $link=="Servicios"|| $link=="Contactanos"){
            $module="views/".$link.".php";
    }else{
        $module="views/Inicio.php";
    }
    return $module;
    }

}

?>