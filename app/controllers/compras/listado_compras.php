<?php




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
INNER JOIN proveedores as pr ON co.id_proveedor=pr.id_proveedor";
$query_compras = $pdo->prepare($sql_compras);
$query_compras->execute();
$datos_compras = $query_compras->fetchAll(PDO::FETCH_ASSOC);