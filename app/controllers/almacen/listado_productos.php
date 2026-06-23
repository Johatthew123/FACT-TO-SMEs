<?php




$sql_productos= "SELECT *, cat.nombre_categoria as categoria, u.email as email
FROM almacen as a INNER JOIN categorias as cat ON a.id_categoria = cat.id_categoria
INNER JOIN usuarios as u ON u.id_usuario = a.id_usuario";
$query_productos = $pdo->prepare($sql_productos);
$query_productos->execute();
$datos_productos = $query_productos->fetchAll(PDO::FETCH_ASSOC);