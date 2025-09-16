<?php 
session_start();
require_once('conexion/conexion.php');
 $db = new database;
 $con = $db->conectar();

if (isset($_POST['registrar'])) {

    $doc       = $_POST['documento'];
    $name      = $_POST['nombre'];
    $tel       = $_POST['telefono'];
    $correo    = $_POST['correo'];
    $clave     = $_POST['contrasena'];


    if ($doc == "" || $name == "" || $tel == "" || $correo == "" || $clave == "") {
        echo "<script>alert('Por favor rellene todos los campos');</script>";
        echo "<script>window.location='registro_per.php'</script>";
        exit;
    }


    $sql = $con->prepare("SELECT * FROM usuarios WHERE documento = ? OR correo = ?");
    $sql->execute([$doc, $correo]);
    $fila = $sql->fetchAll();

    if ($fila) {
        echo "<script>alert('Usuario ya existente');</script>";
        echo "<script>window.location='registro_per.php'</script>";
        exit;
    } else {

        $hashing = password_hash($clave, PASSWORD_DEFAULT, ["pass" => 12]);

    
        $sql = $con->prepare("INSERT INTO usuarios (documento, nombre, telefono, correo, contrasena) 
                              VALUES (?, ?, ?, ?, ?)");
        $sql->execute([$doc, $name, $tel, $correo, $hashing]);

        echo "<script>alert('Usuario registrado exitosamente');</script>";
        echo "<script>window.location='registro_per.php'</script>";
        exit;
    }
}

?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Registro de Usuario</title>
  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="estilos/styles.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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
      <form method="POST">

        <h1>Registro de usuario</h1>
        
        <!-- Documento -->
        <div class="mb-3">
          <label for="documento" class="form-label">Documento</label>
          <input type="number" class="form-control" id="documento" name="documento" maxlength="13" required>
        </div>
        
        <!-- Nombre -->
        <div class="mb-3">
          <label for="nombre" class="form-label">Nombre</label>
          <input type="text" class="form-control" id="nombre" name="nombre" maxlength="50" required>
        </div>
        
        <!-- Teléfono -->
        <div class="mb-3">
          <label for="telefono" class="form-label">Teléfono</label>
          <input type="number" class="form-control" id="telefono" name="telefono" maxlength="10" required>
        </div>
        
        <!-- Correo -->
        <div class="mb-3">
          <label for="correo" class="form-label">Correo</label>
          <input type="email" class="form-control" id="correo" name="correo" maxlength="50" required>
        </div>
        
        <!-- Contraseña -->
        <div class="mb-3">
          <label for="contrasena" class="form-label">Contraseña</label>
          <input type="password" class="form-control" id="contrasena" name="contrasena" required>
        </div>
        <p class="note">para registrar equipos precione <a href="index.php">Registrar</a></p>
        <!-- Botón -->
        <button type="submit" name="registrar" id="registrar" class="btn btn-dark">Registrar</button>
      </form>
    </div>
  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
