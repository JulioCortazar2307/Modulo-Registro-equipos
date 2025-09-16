<?php 
session_start();
require_once('conexion/conexion.php');
 $db = new database;
 $con = $db->conectar();


 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>registro mediante archivos</title>
</head>
<body>
    <?php include("plantillas/header.html"); ?>

</body>
</html>