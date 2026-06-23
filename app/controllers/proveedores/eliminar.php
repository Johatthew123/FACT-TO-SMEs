<?php

include ('../../config.php');

$id_proveedor= $_GET['id_proveedor'];

$sentencia= $pdo->prepare("DELETE FROM proveedores WHERE id_proveedor=:id_proveedor");

$sentencia->bindParam('id_proveedor',$id_proveedor);

if ($sentencia->execute()) {
    $_SESSION['mensaje'] = "El proveedor se eliminó correctamente.";
   // header('Location: '.$URL.'/categorias/');
   ?>
   <script>
    location.href= "<?php echo $URL;?>/proveedores";
   </script>
   <?php
}else {
    session_start();
    $_SESSION['mensaje'] = "Error. El proveedor no se eliminó correctamente.";
  //  header('Location: '.$URL.'/categorias/');
  ?>
   <script>
    location.href= "<?php echo $URL;?>/proveedores";
   </script>
   <?php
}