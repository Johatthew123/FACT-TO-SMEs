<?php
include ('../../config.php');

$codigo= $_POST['codigo'];
$id_categoria= $_POST['id_categoria'];
$nombre_producto= $_POST['nombre_producto'];
$id_usuario= $_POST['id_usuario'];
$descripcion= $_POST['descripcion'];
$stock= $_POST['stock'];
$stock_minimo= $_POST['stock_minimo'];
$stock_maximo= $_POST['stock_maximo'];
$precio_compra= $_POST['precio_compra'];
$precio_venta= $_POST['precio_venta'];
$fecha_ingreso= $_POST['fecha_ingreso'];

$imagen= $_POST['imagen'];

$nombreDelArchivo = date('Y-m-d_H-i-s');
$filename = $nombreDelArchivo."__".$_FILES['imagen']['name'];
$location = "../../../almacen/imgproductos/".$filename;
move_uploaded_file($_FILES['imagen']['tmp_name'],$location);

    $sentencia= $pdo->prepare("INSERT INTO almacen 
(codigo, nombre_producto, descripcion, stock, stock_minimo, stock_maximo, precio_compra, precio_venta, fecha_ingreso, imagen, id_usuario, id_categoria, fecha_hora_creacion)
VALUES (:codigo, :nombre_producto, :descripcion, :stock, :stock_minimo, :stock_maximo, :precio_compra, :precio_venta, :fecha_ingreso, :imagen, :id_usuario, :id_categoria, :fecha_hora_creacion)");

$sentencia->bindParam('codigo',$codigo);
$sentencia->bindParam('nombre_producto',$nombre_producto);
$sentencia->bindParam('descripcion',$descripcion);
$sentencia->bindParam('stock',$stock);
$sentencia->bindParam('stock_minimo',$stock_minimo);
$sentencia->bindParam('stock_maximo',$stock_maximo);
$sentencia->bindParam('precio_compra',$precio_compra);
$sentencia->bindParam('precio_venta',$precio_venta);
$sentencia->bindParam('fecha_ingreso',$fecha_ingreso);
$sentencia->bindParam('imagen',$filename);
$sentencia->bindParam('id_usuario',$id_usuario);
$sentencia->bindParam('id_categoria',$id_categoria);
$sentencia->bindParam('fecha_hora_creacion',$fechahora);

if ($sentencia->execute()) {
    session_start();
    $_SESSION['mensaje'] = "El producto se registró correctamente.";
    header('Location: '.$URL.'/almacen/');
}else {
    session_start();
    $_SESSION['mensaje'] = "Error. El producto no se registró correctamente.";
    header('Location: '.$URL.'/almacen/crear.php');
}
