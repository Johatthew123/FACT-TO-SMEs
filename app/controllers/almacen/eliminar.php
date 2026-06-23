<?php

include ('../../config.php');

$id_producto= $_POST['id_producto'];

    $sentencia= $pdo->prepare("DELETE FROM almacen WHERE id_producto=:id_producto");

$sentencia->bindParam('id_producto',$id_producto);

if ($sentencia->execute()) {
    session_start();
    $_SESSION['mensaje'] = "Se eliminó el producto correctamente";
    $_SESSION['icon'] = "success";
    header('Location: '.$URL.'/almacen/');
}else {
    session_start();
    $_SESSION['mensaje'] = "Error. El producto no se eliminó correctamente.";
    header('Location: '.$URL.'/almacen/eliminar.php?id='.$id_producto);
}
