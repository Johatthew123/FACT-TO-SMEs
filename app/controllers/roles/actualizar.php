<?php

include ('../../config.php');

$id_rol= $_POST['id_rol'];
$rol= $_POST['rol'];

    $sentencia= $pdo->prepare("UPDATE roles 
SET rol=:rol, fecha_hora_actualizacion=:fecha_hora_actualizacion 
WHERE id_rol=:id_rol");

$sentencia->bindParam('rol',$rol);
$sentencia->bindParam('fecha_hora_actualizacion',$fechahora);
$sentencia->bindParam('id_rol',$id_rol);
$sentencia->execute();

if ($sentencia->execute()) {
   session_start();
    $_SESSION['mensaje'] = "Se actualizó el rol correctamente.";
    header('Location: '.$URL.'/roles/'); 
}else {
    session_start();
    $_SESSION['mensaje'] = "Error. El rol no se actualizó correctamente.";
    header('Location: '.$URL.'/roles/actualizar.php?id='.$id_rol);
}


    
