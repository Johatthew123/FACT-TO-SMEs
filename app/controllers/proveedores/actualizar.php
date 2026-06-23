<?php

include('../../config.php');

$id_proveedor= $_GET['id_proveedor'];
$nombre_proveedor= $_GET['nombre_proveedor'];
$celular= $_GET['celular'];
$telefono= $_GET['telefono'];
$empresa= $_GET['empresa'];
$email= $_GET['email'];
$direccion= $_GET['direccion'];

$sentencia= $pdo->prepare("UPDATE proveedores 
SET nombre_proveedor=:nombre_proveedor,
celular=:celular,
telefono=:telefono,
empresa=:empresa,
email=:email,
direccion=:direccion,
fecha_hora_actualizacion=:fecha_hora_actualizacion 
WHERE id_proveedor=:id_proveedor");

$sentencia->bindParam('nombre_proveedor',$nombre_proveedor);
$sentencia->bindParam('celular',$celular);
$sentencia->bindParam('telefono',$telefono);
$sentencia->bindParam('empresa',$empresa);
$sentencia->bindParam('email',$email);
$sentencia->bindParam('direccion',$direccion);
$sentencia->bindParam('fecha_hora_actualizacion',$fechahora);
$sentencia->bindParam('id_proveedor',$id_proveedor);

if ($sentencia->execute()) {
    $_SESSION['mensaje'] = "El proveedor se actualizó correctamente.";
   // header('Location: '.$URL.'/categorias/');
   ?>
   <script>
    location.href= "<?php echo $URL;?>/proveedores";
   </script>
   <?php
}else {
    session_start();
    $_SESSION['mensaje'] = "Error. El proveedor no se actualizó correctamente.";
  //  header('Location: '.$URL.'/categorias/');
  ?>
   <script>
    location.href= "<?php echo $URL;?>/proveedores";
   </script>
   <?php
}