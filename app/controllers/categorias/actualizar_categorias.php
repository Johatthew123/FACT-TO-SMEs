<?php

include ('../../config.php');

$nombre_categoria= $_GET['nombre_categoria'];
$id_categoria= $_GET['id_categoria'];

    $sentencia= $pdo->prepare("UPDATE categorias 
SET nombre_categoria=:nombre_categoria, fecha_hora_actualizacion=:fecha_hora_actualizacion 
WHERE id_categoria=:id_categoria");

$sentencia->bindParam('nombre_categoria',$nombre_categoria);
$sentencia->bindParam('fecha_hora_actualizacion',$fechahora);
$sentencia->bindParam('id_categoria',$id_categoria);
$sentencia->execute();

if ($sentencia->execute()) {
    $_SESSION['mensaje'] = "Se actualizó la categoría correctamente.";
    //header('Location: '.$URL.'/roles/'); 
    ?>
   <script>
    location.href= "<?php echo $URL;?>/categorias";
   </script>
   <?php
}else {
    session_start();
    $_SESSION['mensaje'] = "Error. La categoría no se actualizó correctamente.";
    //header('Location: '.$URL.'/roles/actualizar.php?id='.$id_rol);
    ?>
   <script>
    location.href= "<?php echo $URL;?>/categorias";
   </script>
   <?php
}