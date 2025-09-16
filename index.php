<?php 
session_start();
require_once('conexion/conexion.php');
 $db = new database;
 $con = $db->conectar();

$sql = $con->prepare("SELECT * FROM `marca`");
$sql->execute();
$marcas = $sql->fetchAll(PDO::FETCH_ASSOC);


if(isset($_POST['registrar'])){
  $doc_user = $_POST['documento'];
  $serial = $_POST['serial'];
  $marca = $_POST['marca'];
  $modelo = $_POST['modelo'];

  // Verificar si el usuario existe
  $verificar = $con->prepare("SELECT * FROM usuarios WHERE documento = ?");
  $verificar->execute([$doc_user]);
  $user = $verificar->fetch(PDO::FETCH_ASSOC);

  if(!$user){
    echo "<script>alert('El usuario con ese documento no existe. Por favor registre el usuario primero.');</script>";
    echo "<script>window.location='registro_per.php'</script>";
    exit;
  }

  $sql = $con ->prepare("INSERT INTO dis_computo (`serial`,`doc`,`marca`,`modelo`) VALUES (?,?,?,?)");
  $sql ->execute([$serial, $doc_user, $marca, $modelo]);

  $registro = $con->prepare("INSERT INTO registro (`doc`,`serial`,`fecha_registro`) VALUES (?,?,NOW())");
  $registro->execute([$doc_user,$serial]);

  echo "<script>alert('dispositivo registrado correctamente');</script>";
  echo "<script>window.location='index.php'</script>";
}
?>
<!DOCTYPE html>
<html lang="es">
<head>

  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Registro de Equipo</title>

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
  <div class="container">
    <div class="form-container">
      <form  method="POST">
        
        <h1>Registro de Equipos</h1>
        <!-- Documento del usuario -->
        <div class="mb-3">
          <label for="documento" class="form-label">Documento del Usuario</label>
          <input type="text" class="form-control" id="documento" name="documento" required>
        </div>
        
        <!-- Serial del computador -->
        <div class="mb-3">
          <label for="serial" class="form-label">Serial del Computador</label>
          <input type="text" class="form-control" id="serial" name="serial" required>
        </div>
        
        <!-- Marca -->
        <div class="mb-3">
          <label for="marca" class="form-label">Marca</label>
          <select class="form-select" id="marca" name="marca" required>
            <option value="">Seleccione una marca</option>
            <?php foreach($marcas as $m): ?> <!-- en vez de ; uso : para poder hacer el foreach de esta manera para ver bien las etiquetas de html -->
            <option value="<?= $m['id_marca']?>"><?=$m['marca'] ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        
        <!-- Modelo del dispositivo -->
        <div class="mb-3">
          <label for="modelo" class="form-label">Modelo del Dispositivo</label>
          <input type="text" class="form-control" id="modelo" name="modelo" >
        </div>
        
        <!-- Nota informativa -->
        <p class="note">
          Recuerde que debe haber un usuario registrado para poder registrar un equipo.
          Si no lo tiene, desea <a href="registro_per.php">crear cuenta</a>?
        </p>
        
        <!-- Botón -->
        <button type="submit" class="btn btn-dark" name="registrar" id="registrar">Subir</button>
      </form>
    </div>
  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
