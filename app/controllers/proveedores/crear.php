<?php

include('../../config.php');

$nombre_proveedor= $_GET['nombre_proveedor'];
$celular= $_GET['celular'];
$telefono= $_GET['telefono'];
$empresa= $_GET['empresa'];
$email= $_GET['email'];
$direccion= $_GET['direccion'];

$sentencia= $pdo->prepare("INSERT INTO proveedores 
(nombre_proveedor,celular,telefono,empresa,email,direccion,fecha_hora_creacion)
VALUES (:nombre_proveedor,:celular,:telefono,:empresa,:email,:direccion,:fecha_hora_creacion)");

$sentencia->bindParam('nombre_proveedor',$nombre_proveedor);
$sentencia->bindParam('celular',$celular);
$sentencia->bindParam('telefono',$telefono);
$sentencia->bindParam('empresa',$empresa);
$sentencia->bindParam('email',$email);
$sentencia->bindParam('direccion',$direccion);
$sentencia->bindParam('fecha_hora_creacion',$fechahora);

if ($sentencia->execute()) {
    $_SESSION['mensaje'] = "El proveedor se registró correctamente.";
   // header('Location: '.$URL.'/categorias/');
   ?>
   <script>
    location.href= "<?php echo $URL;?>/proveedores";
   </script>
   <?php
}else {
    session_start();
    $_SESSION['mensaje'] = "Error. El proveedor no se registró correctamente.";
  //  header('Location: '.$URL.'/categorias/');
  ?>
   <script>
    location.href= "<?php echo $URL;?>/proveedores";
   </script>
   <?php
}