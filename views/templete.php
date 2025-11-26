<html>
<head>
<title> Cuarto </title>

<link rel="stylesheet" href="CSS/estilo.css">
<script src = "services/operations.js"></script>
<link rel="stylesheet" type="text/css" href="jquery/themes/default/easyui.css">
<link rel="stylesheet" type="text/css" href="jquery/themes/icon.css">
<link rel="stylesheet" type="text/css" href="jquery/themes/color.css">
<link rel="stylesheet" type="text/css" href="jquery/demo/demo.css">


    <link rel="stylesheet" type="text/css" href="jquery/themes/default/easyui.css">
    <link rel="stylesheet" type="text/css" href="jquery/themes/icon.css">
    <link rel="stylesheet" type="text/css" href="jquery/themes/color.css">
    <link rel="stylesheet" type="text/css" href="jquery/demo/demo.css">
    <script type="text/javascript" src="jquery/jquery.min.js"></script>
    <script type="text/javascript" src="jquery/jquery.easyui.min.js"></script>
    <?php
    include_once "controllers/controllers.php"; 
    ?>
</head>
<body>
    <header>
        <img src="Imagenes/logo.png">
    </header>
    <nav> 
        <ul>
            <li><a href="?action=Inicio">Inicio</a></li>
            <li><a href="?action=Nosotros">Nosotros</a></li>
            <li><a href="?action=Servicios">Servicios</a></li>
            <li><a href="?action=Contactanos">Contactanos</a></li>
        </ul>

    </nav>
    <article>
       <?php
       $controller = new controllers();
       $controller->pagesControllers();
       ?>
    </article>
    

    <aside>
        
    </aside>

    <footer>
        Copyright @Cuarto Software
    </footer>

     

</body>