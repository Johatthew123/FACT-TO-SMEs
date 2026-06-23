<?php
if (isset($_SESSION['Sesión email'])) {
    //echo "Si existe sesión de " .$_SESSION['Sesión email'];
    $email_sesion= $_SESSION['Sesión email'];
    $sql= "SELECT us.id_usuario as id_usuario, us.nombre as nombre
, us.email as email, rol.rol as rol FROM usuarios as us INNER JOIN roles as rol 
ON us.id_rol = rol.id_rol WHERE email='$email_sesion'";
    $query = $pdo->prepare($sql);
    $query->execute();

    $usuarios = $query->fetchAll(PDO::FETCH_ASSOC);

    foreach ($usuarios as $usuario) {
        $id_usuario_sesion= $usuario['id_usuario'];
        $nombre_sesion= $usuario['nombre'];
        $email_sesion= $_SESSION['Sesión email'];
        $rol_sesion= $usuario['rol'];
    }
}
else {
    echo "No existe sesión";
    header('Location: '.$URL.'/login');
}