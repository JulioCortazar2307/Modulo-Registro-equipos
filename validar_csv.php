<?php
session_start();
require_once('conexion/conexion.php');
$bd = new database;
$conexion = $bd->conectar();

if (isset($_POST['subir'])) {


    $archivo = $_FILES['archivo']['tmp_name'];

    $lineas = file($archivo);
    $total_lineas = count($lineas);

    for ($i = 1; $i < $total_lineas; $i++) {

        $datos = explode(",", $lineas[$i]);

        $serial    = trim($datos[0]);
        $documento = trim($datos[1]);
        $marca     = trim($datos[2]);
        $modelo    = trim($datos[3]);

        if ($serial != "" && $documento != "" && $marca != "" && $modelo != "") {

            $sql = $conexion->prepare("INSERT INTO dis_computo (serial, doc, marca, modelo) VALUES (?,?,?,?)");
            $sql->execute([$serial, $documento, $marca, $modelo]);

            $registro = $conexion->prepare("INSERT INTO registro (doc, serial, fecha_registro) VALUES (?,?,NOW())");
            $registro->execute([$documento, $serial]);
        }
    }

    echo "<script>alert('Archivo procesado correctamente');</script>";
    echo "<script>window.location='registro_ar.php'</script>";
}
?>
