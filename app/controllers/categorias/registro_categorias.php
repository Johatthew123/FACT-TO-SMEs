<?php

include('../../config.php');

$nombre_categoria= $_GET['nombre_categoria'];

$sentencia= $pdo->prepare("INSERT INTO categorias 
(nombre_categoria, fecha_hora_creacion)
VALUES (:nombre_categoria, :fecha_hora_creacion)");

$sentencia->bindParam('nombre_categoria',$nombre_categoria);
$sentencia->bindParam('fecha_hora_creacion',$fechahora);

if ($sentencia->execute()) {
    $_SESSION['mensaje'] = "La categoría se registró correctamente.";
   // header('Location: '.$URL.'/categorias/');
   ?>
   <script>
    location.href= "<?php echo $URL;?>/categorias";
   </script>
   <?php
}else {
    session_start();
    $_SESSION['mensaje'] = "Error. La categoría no se registró correctamente.";
  //  header('Location: '.$URL.'/categorias/');
  ?>
   <script>
    location.href= "<?php echo $URL;?>/categorias";
   </script>
   <?php
}