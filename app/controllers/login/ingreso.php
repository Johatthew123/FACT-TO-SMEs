<?php
include('../../config.php');

$email = $_POST['email'] ?? '';
$password_user = $_POST['password_user'] ?? '';



$contador= 0;
$sql = "SELECT * FROM usuarios WHERE email = :email";
$query = $pdo->prepare($sql);
$query->bindParam(':email', $email);
$query->execute();

$usuarios = $query->fetchAll(PDO::FETCH_ASSOC);

foreach ($usuarios as $usuario) {
    $contador = $contador + 1;
    $nombre= $usuario['nombre'];
    $password_user_tabla= $usuario['password_user'];
}

if (($contador>0) && (password_verify($password_user, $password_user_tabla))) {
    echo "Datos correctos";
    session_start();
    $_SESSION['Sesión email']= $email;
    header('Location: '.$URL.'index.php');
}
else {
    echo "Datos incorrectos. Vuelva a intentarlo";
    session_start();
    $_SESSION['mensaje']= "¡ERROR! Datos digitalizados incorrectos";
    header('Location: '.$URL.'/login');
}
