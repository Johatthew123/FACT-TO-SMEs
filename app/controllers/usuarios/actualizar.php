<?php

include ('../../config.php');

$nombres= $_POST['nombre'];
$email= $_POST['email'];
$password_user= $_POST['password_user'];
$password_repeat= $_POST['password_repeat'];
$id_usuario= $_POST['id_usuario'];
$rol= $_POST['rol'];

if ($password_user==$password_repeat) {
    $password_user= password_hash($password_user, PASSWORD_DEFAULT);
    $sentencia= $pdo->prepare("UPDATE usuarios 
SET nombre=:nombre, email=:email, id_rol=:id_rol, password_user=:password_user,
fecha_hora_actualizacion=:fecha_hora_actualizacion WHERE id_usuario=:id_usuario");

$sentencia->bindParam('nombre',$nombres);
$sentencia->bindParam('email',$email);
$sentencia->bindParam('id_rol',$rol);
$sentencia->bindParam('password_user',$password_user);
$sentencia->bindParam('fecha_hora_actualizacion',$fechahora);
$sentencia->bindParam('id_usuario',$id_usuario);
$sentencia->execute();
session_start();
    $_SESSION['mensaje'] = "Los datos del usuario se actualizaron correctamente.";
    header('Location: '.$URL.'/usuarios/');
}else {
    session_start();
    $_SESSION['mensaje'] = "Error. Las contraseñas no son iguales. Verifique estos respectivos campos";
    header('Location: '.$URL.'/usuarios/actualizar.php?id='.$id_usuario);
}
