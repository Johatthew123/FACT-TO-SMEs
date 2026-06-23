<?php
include ('../../config.php');

$nombres= $_POST['nombre'];
$email= $_POST['email'];
$rol= $_POST['rol'];
$password_user= $_POST['password_user'];
$password_repeat= $_POST['password_repeat'];
if ($password_user==$password_repeat) {
    $password_user= password_hash($password_user, PASSWORD_DEFAULT);
    $sentencia= $pdo->prepare("INSERT INTO usuarios 
(nombre, email, id_rol, password_user, fecha_hora_creacion)
VALUES (:nombre, :email, :id_rol, :password_user, :fecha_hora_creacion)");

$sentencia->bindParam('nombre',$nombres);
$sentencia->bindParam('email',$email);
$sentencia->bindParam('id_rol',$rol);
$sentencia->bindParam('password_user',$password_user);
$sentencia->bindParam('fecha_hora_creacion',$fechahora);
$sentencia->execute();
session_start();
    $_SESSION['mensaje'] = "El usuario se registró correctamente.";
    header('Location: '.$URL.'/usuarios/');
}else {
    session_start();
    $_SESSION['mensaje'] = "Error. Las contraseñas no son iguales. Verifique estos respectivos campos";
    header('Location: '.$URL.'/usuarios/create.php');
}

