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
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="estilos/styles.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
</head>
<body>
      <header>

    <!-- Icono casa -->
    <a href="index.php"><i class="fas fa-home"></i></a>

    <!-- Icono archivo -->
    <a href="registro_ar.php"><i class="fas fa-file-alt"></i></a>

  </header>

</head>
<body>
<div class="container container-main">
  <div class="row">
    <!-- Formulario de carga -->
    <div class="col-md-4">
      <div class="upload-box">
        <form action="validar_csv.php" method="POST" enctype="multipart/form-data">
          <div class="mb-3">
            <input type="file" class="form-control" name="archivo" accept=".csv" required>
          </div>
          <button type="submit" class="btn btn-dark w-100" name="subir">Subir</button>
          <p class="note">para poder usar esta funcion deben existir usuarios registrados con el documento igual al que va a estar en el csv </p>
          <p class="note">la estructura para el csv es la de: serial| documento| marca| modelo| el separados sin las ,</p>
        </form>
      </div>
    </div>

    <!-- Tabla de registros recientes -->
    <div class="col-md-8">
      <h4>Registros últimos 5 minutos</h4>
      <table class="table table-bordered text-center">
        <thead>
          <tr>
            <th>doc_user</th>
            <th>serial</th>
            <th>fecha</th>
          </tr>
        </thead>
        <tbody>
        <?php
        // Consulta para mostrar los registros hechos en los últimos 5 minutos
        $sql = $con->prepare("SELECT doc, serial, fecha_registro 
                              FROM registro 
                              WHERE fecha_registro >= NOW() - INTERVAL 5 MINUTE
                              ORDER BY fecha_registro DESC");
        $sql->execute();
        $registros = $sql->fetchAll(PDO::FETCH_ASSOC);

        if ($registros) {
          foreach ($registros as $row) {
            echo "<tr>
                    <td>{$row['doc']}</td>
                    <td>{$row['serial']}</td>
                    <td>{$row['fecha_registro']}</td>
                  </tr>";
          }
        } else {
          echo "<tr><td colspan='3'>No hay registros recientes</td></tr>";
        }
        ?>
        </tbody>
      </table>
    </div>
  </div>
</div>


</body>
</html>