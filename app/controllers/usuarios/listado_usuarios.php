<?php




$sql_usuarios= "SELECT us.id_usuario as id_usuario, us.nombre as nombre
, us.email as email, rol.rol as rol FROM usuarios as us INNER JOIN roles as rol 
ON us.id_rol = rol.id_rol";
$query_usuarios = $pdo->prepare($sql_usuarios);
$query_usuarios->execute();
$datos_usuarios = $query_usuarios->fetchAll(PDO::FETCH_ASSOC);