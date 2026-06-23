<?php

require_once ('../app/config.php');
include ('../layout/sesion.php');
include ('../layout/parte1.php');
include('../app/controllers/almacen/listado_productos.php');

if (isset($_SESSION['mensaje'])) {
  $respuesta= $_SESSION['mensaje'];?>
<script>Swal.fire({
  title: "Error. Las contraseñas no son iguales",
  text: "Verifique estos respectivos campos",
  icon: "error",
  showConfirmButton: false,
  timer: 2000
});</script>
  <?php
  unset($_SESSION['mensaje']);
}

?>







  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-12">
            <h1 class="m-0">Listado de Productos</h1>
          </div><!-- /.col -->
          <!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    

    <!-- Main content -->
    <div class="content">
      <div class="container-fluid">
      

<div class="row">
  <div class="col-md-12">
<div class="card card-primary">
              <div class="card-header">
                <h3 class="card-title">Productos Registrados</h3>

                <div class="card-tools">
                  <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i>
                  </button>
                </div>
                <!-- /.card-tools -->
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                <div class="table table-responsive">
              <table id="example1" class="table table-bordered table-striped table-sm">
                  <thead>
                  <tr>
                    <th><center>No. de Registro</center></th>
                    <th><center>Código</center></th>
                    <th><center>Categoría</center></th>
                    <th><center>Imagen del Producto</center></th>
                    <th><center>Nombre del Producto</center></th>
                    <th><center>Descripción</center></th>
                    <th><center>Stock</center></th>
                    <th><center>Precio de Compra</center></th>
                    <th><center>Precio de Venta</center></th>
                    <th><center>Fecha de Compra</center></th>
                    <th><center>Usuario</center></th>
                    <th><center>Acciones</center></th>
                  </tr>
                  </thead>
                  <tbody>
                    <?php
                    $contador= 0;
                    foreach($datos_productos as $datos_producto){
                      $id_producto= $datos_producto['id_producto'];
                      ?>
                      
                      <tr>
                        <td><?php echo $contador = $contador+1;?></td>
                        <td><?php echo $datos_producto['codigo'];?></td>
                        <td><?php echo $datos_producto['categoria'];?></td>
                        <td>
                            <img src="<?php echo $URL."/almacen/imgproductos/". $datos_producto['imagen'];?>" alt="" width="100px">
                        </td>
                        <td><?php echo $datos_producto['nombre_producto'];?></td>
                        <td><?php echo $datos_producto['descripcion'];?></td>
                        <?php
                        $stock_actual = $datos_producto['stock'];
                        $stock_maximo = $datos_producto['stock_maximo'];
                        $stock_minimo = $datos_producto['stock_minimo'];
                        if ($stock_actual > $stock_maximo) { ?>
                          <td style="background-color: #50C878"><?php echo $datos_producto['stock'];?></td>
                          <?php
                        } else if ($stock_actual < $stock_minimo) { ?>
                          <td style="background-color: #e02235"><?php echo $datos_producto['stock'];?></td>
                        <?php
                        }
                        else { ?>
                          <td><?php echo $datos_producto['stock'];?></td>
                          <?php
                        }

                        ?>
                        
                        <td><?php echo $datos_producto['precio_compra'];?></td>
                        <td><?php echo $datos_producto['precio_venta'];?></td>
                        <td><?php echo $datos_producto['fecha_ingreso'];?></td>
                        <td><?php echo $datos_producto['email'];?></td>
                        <td>
                          <center><div class="btn-group">
                            <a href="mostrar.php?id=<?php echo $id_producto;?>" type="button" class="btn btn-info btn-sm"><i class="fa fa-eye"></i>Mostrar</a>
                            <a href="actualizar.php?id=<?php echo $id_producto;?>" type="button" class="btn btn-success btn-sm"><i class="fa fa-edit"></i>Actualizar</a>
                            <a href="eliminar.php?id=<?php echo $id_producto;?>" type="button" class="btn btn-danger btn-sm"><i class="fa fa-trash"></i>Eliminar</a>
                          </div></center>
                        </td>
                      </tr>

                      <?php

                    }
                    ?>
                  </tbody>
                  </table>
</div>
              </div>
              <!-- /.card-body -->
            </div>
  </div>
</div>

        </div>
        <!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->


  





<?php
include ('../layout/parte2.php');
?>

<script>
  $(function () {
    $("#example1").DataTable({
/* cambio de idiomas de datatable */
      "pageLength": 10,
          language: {
              "emptyTable": "No hay información",
              "decimal": "",
              "info": "Mostrando _START_ a _END_ de _TOTAL_ Roles",
              "infoEmpty": "Mostrando 0 a 0 de 0 Roles",
              "infoFiltered": "(Filtrado de _MAX_ total Roles)",
              "infoPostFix": "",
              "thousands": ",",
              "lengthMenu": "Mostrar _MENU_ Roles",
              "loadingRecords": "Cargando...",
              "processing": "Procesando...",
              "search": "Buscador:",
              "zeroRecords": "Sin resultados encontrados",
              "paginate": {
                  "first": "Primero",
                  "last": "Ultimo",
                  "next": "Siguiente",
                  "previous": "Anterior"
              }
             },
      /* fin de idiomas */
      "responsive": true, "lengthChange": true, "autoWidth": false,
      buttons: [{
                        extend: 'collection',
                        text: 'Reportes',
                        orientation: 'landscape',
                        buttons: [{
                            text: 'Copiar',
                            extend: 'copy'
                        }, {
                            extend: 'pdf',
                        }, {
                            extend: 'csv',
                        }, {
                            extend: 'excel',
                        }, {
                            text: 'Imprimir',
                            extend: 'print'
                        }
                        ]
                    },
                        {
                            extend: 'colvis',
                            text: 'Visol de columnas'
                        }
                    ],
    }).buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');
  });
</script>