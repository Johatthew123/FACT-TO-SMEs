<?php


$id_producto_get = $_GET['id'];


$sql_productos= "SELECT *, cat.nombre_categoria as categoria, u.email as email, u.id_usuario as id_usuario
FROM almacen as a INNER JOIN categorias as cat ON a.id_categoria = cat.id_categoria
INNER JOIN usuarios as u ON u.id_usuario = a.id_usuario WHERE id_producto= '$id_producto_get'";
$query_productos = $pdo->prepare($sql_productos);
$query_productos->execute();
$datos_productos = $query_productos->fetchAll(PDO::FETCH_ASSOC);

foreach ($datos_productos as $datos_producto) {
    $codigo= $datos_producto['codigo'];
    $nombre_categoria= $datos_producto['nombre_categoria'];
    $nombre_producto= $datos_producto['nombre_producto'];
    $email= $datos_producto['email'];
    $id_usuario= $datos_producto['id_usuario'];
    $descripcion= $datos_producto['descripcion'];
    $stock= $datos_producto['stock'];
    $stock_minimo= $datos_producto['stock_minimo'];
    $stock_maximo= $datos_producto['stock_maximo'];
    $precio_compra= $datos_producto['precio_compra'];
    $precio_venta= $datos_producto['precio_venta'];
    $fecha_ingreso= $datos_producto['fecha_ingreso'];
    $imagen= $datos_producto['imagen'];
}