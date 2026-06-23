<?php
include ('../../config.php');

$rol= $_POST['rol'];

    $sentencia= $pdo->prepare("INSERT INTO roles 
(rol, fecha_hora_creacion)
VALUES (:rol, :fecha_hora_creacion)");

$sentencia->bindParam('rol',$rol);
$sentencia->bindParam('fecha_hora_creacion',$fechahora);

if ($sentencia->execute()) {
    session_start();
    $_SESSION['mensaje'] = "El rol se registró correctamente.";
    header('Location: '.$URL.'/roles/');
}else {
    session_start();
    $_SESSION['mensaje'] = "Error. El rol no se registró correctamente.";
    header('Location: '.$URL.'/roles/crear.php');
}
