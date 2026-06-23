<?php

$id_usuario_get= $_GET['id'];
$sql_usuarios= "SELECT us.id_usuario as id_usuario, us.nombre as nombre
, us.email as email, rol.rol as rol FROM usuarios as us INNER JOIN roles as rol 
ON us.id_rol = rol.id_rol WHERE id_usuario = :id_usuario_get";
$query_usuarios = $pdo->prepare($sql_usuarios);
$query_usuarios->execute([
    ':id_usuario_get' => $id_usuario_get
]);
$datos_usuarios = $query_usuarios->fetchAll(PDO::FETCH_ASSOC);

foreach ($datos_usuarios as $dato_usuario) {
    $nombres= $dato_usuario['nombre'];
    $email= $dato_usuario['email'];
    $rol= $dato_usuario['rol'];
}