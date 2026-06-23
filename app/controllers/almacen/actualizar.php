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
$id_producto= $_POST['id_producto'];
$imagen_texto= $_POST['imagen_texto'];


if ($_FILES['imagen']['name'] != null) {
    $nombreDelArchivo = date('Y-m-d_H-i-s');
    $imagen_texto = $nombreDelArchivo."__".$_FILES['imagen']['name'];
    $location = "../../../almacen/imgproductos/".$imagen_texto;
    move_uploaded_file($_FILES['imagen']['tmp_name'],$location);
}else {
    //echo "No hay imagen nueva";
}


$sentencia= $pdo->prepare("UPDATE almacen 
SET nombre_producto=:nombre_producto,
descripcion=:descripcion,
stock=:stock,
stock_minimo=:stock_minimo,
stock_maximo=:stock_maximo,
precio_compra=:precio_compra,
precio_venta=:precio_venta,
fecha_ingreso=:fecha_ingreso,
imagen=:imagen,
id_usuario=:id_usuario,
id_categoria=:id_categoria,
fecha_hora_actualizacion=:fecha_hora_actualizacion 
WHERE id_producto=:id_producto");

$sentencia->bindParam('nombre_producto',$nombre_producto);
$sentencia->bindParam('descripcion',$descripcion);
$sentencia->bindParam('stock',$stock);
$sentencia->bindParam('stock_minimo',$stock_minimo);
$sentencia->bindParam('stock_maximo',$stock_maximo);
$sentencia->bindParam('precio_compra',$precio_compra);
$sentencia->bindParam('precio_venta',$precio_venta);
$sentencia->bindParam('fecha_ingreso',$fecha_ingreso);
$sentencia->bindParam('imagen',$imagen_texto);
$sentencia->bindParam('id_usuario',$id_usuario);
$sentencia->bindParam('id_categoria',$id_categoria);
$sentencia->bindParam('fecha_hora_actualizacion',$fechahora);
$sentencia->bindParam('id_producto',$id_producto);
$sentencia->execute();

if ($sentencia->execute()) {
   session_start();
    $_SESSION['mensaje'] = "Se actualizó el producto correctamente.";
    header('Location: '.$URL.'/almacen/'); 
}else {
    session_start();
    $_SESSION['mensaje'] = "Error. El producto no se actualizó correctamente.";
    header('Location: '.$URL.'/almacen/actualizar.php?id='.$id_producto);
}


    
