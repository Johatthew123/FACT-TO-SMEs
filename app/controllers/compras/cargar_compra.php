<?php


$id_compra_get= $_GET['id'];


$sql_compras= "SELECT *,
pro.codigo as codigo, pro.nombre_producto as nombre_producto, pro.descripcion as descripcion,
pro.stock as stock, pro.stock_minimo as stock_minimo, pro.stock_maximo as stock_maximo,
pro.precio_compra as precio_compra_producto, pro.precio_venta as precio_venta_producto,
pro.fecha_ingreso as fecha_ingreso, pro.imagen as imagen,
cat.nombre_categoria as nombre_categoria, us.nombre as nombre_usuario,
pr.nombre_proveedor as nombre_proveedor, pr.celular as celular_proveedor,
pr.telefono as telefono_proveedor, pr.empresa as empresa,
pr.email as email_proveedor, pr.direccion as direccion_proveedor,
us.nombre as nombre_usuario
FROM compras as co INNER JOIN almacen as pro ON co.id_producto= pro.id_producto
INNER JOIN categorias as cat ON cat.id_categoria= pro.id_categoria
INNER JOIN usuarios as us ON co.id_usuario=us.id_usuario
INNER JOIN proveedores as pr ON co.id_proveedor=pr.id_proveedor
WHERE co.id_compra = '$id_compra_get'";
$query_compras = $pdo->prepare($sql_compras);
$query_compras->execute();
$datos_compras = $query_compras->fetchAll(PDO::FETCH_ASSOC);

foreach ($datos_compras as $datos_compra) {
    $id_proveedor_tabla = $datos_compra['id_proveedor'];
    $id_producto = $datos_compra['id_producto'];
    $id_compra = $datos_compra['id_compra'];
    $nro_compra = $datos_compra['nro_compra'];
    $codigo = $datos_compra['codigo'];
    $nombre_categoria = $datos_compra['nombre_categoria'];
    $nombre_producto = $datos_compra['nombre_producto'];
    $nombre_usuario = $datos_compra['nombre_usuario'];
    $descripcion = $datos_compra['descripcion'];
    $stock = $datos_compra['stock'];
    $stock_minimo = $datos_compra['stock_minimo'];
    $stock_maximo = $datos_compra['stock_maximo'];
    $precio_compra_producto = $datos_compra['precio_compra_producto'];
    $precio_venta_producto = $datos_compra['precio_venta_producto'];
    $fecha_ingreso = $datos_compra['fecha_ingreso'];
    $imagen = $datos_compra['imagen'];
    $nombre_proveedor_tabla = $datos_compra['nombre_proveedor'];
    $celular_proveedor = $datos_compra['celular_proveedor'];
    $telefono_proveedor = $datos_compra['telefono_proveedor'];
    $empresa = $datos_compra['empresa'];
    $email_proveedor = $datos_compra['email_proveedor'];
    $direccion_proveedor = $datos_compra['direccion_proveedor'];
    $fecha_compra = $datos_compra['fecha_compra'];
    $comprobante = $datos_compra['comprobante'];
    $precio_compra = $datos_compra['precio_compra'];
    $cantidad = $datos_compra['cantidad'];
}