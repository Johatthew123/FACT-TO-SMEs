<?php
include ('../../config.php');

$nro_venta= $_GET['nro_venta'];
$id_producto= $_GET['id_producto'];
$cantidad= $_GET['cantidad'];


$sentencia= $pdo->prepare("INSERT INTO carrito 
(nro_venta, id_producto, cantidad, fecha_hora_creacion)
VALUES (:nro_venta, :id_producto, :cantidad, :fecha_hora_creacion)");

$sentencia->bindParam('nro_venta',$nro_venta);
$sentencia->bindParam('id_producto',$id_producto);
$sentencia->bindParam('cantidad',$cantidad);
$sentencia->bindParam('fecha_hora_creacion',$fechahora);

if ($sentencia->execute()) {
   ?>
   <script>
    location.href= "<?php echo $URL;?>/ventas/crear.php";
   </script>
   <?php
}else {
    session_start();
    $_SESSION['mensaje'] = "Error. La venta no se registró correctamente.";
  //  header('Location: '.$URL.'/categorias/');
  ?>
   <script>
    location.href= "<?php echo $URL;?>/ventas/crear.php";
   </script>
   <?php
}