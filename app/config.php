<?php

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

define('SERVIDOR','localhost');
define('USUARIO','root');
define('PASSWORD','');
define('BD','sistema_de_facturacion');

$servidor = "mysql:dbname=".BD.";host=".SERVIDOR;

try{
  $pdo = new PDO($servidor, USUARIO, PASSWORD, array(
    PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8"
  ));
  //echo "La conexión a la base de datos fue exitosa";
}catch (PDOException $e) {
  print_r($e->getMessage());
}

$URL= "http://localhost/www.facttosmes.com/";

date_default_timezone_set("America/Bogota");
$fechahora= date('Y-m-d H:i:s');

if (isset($_SESSION['mensaje'])) {
  $respuesta= $_SESSION['mensaje'];?>
<script>Swal.fire({
  title: "El usuario se registró correctamente",
  icon: "success",
  showConfirmButton: false,
  timer: 2000
});</script>
  <?php
  unset($_SESSION['mensaje']);
}
