<?php

require_once ('../app/config.php');
include ('../layout/sesion.php');
include ('../layout/parte1.php');
include('../app/controllers/compras/listado_compras.php');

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
            <h1 class="m-0">Listado de Compras</h1>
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
                <h3 class="card-title">Compras Registradas</h3>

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
                    <th><center>No. de la Compra</center></th>
                    <th><center>Producto</center></th>
                    <th><center>Fecha de Compra</center></th>
                    <th><center>Proveedor</center></th>
                    <th><center>Comprobante</center></th>
                    <th><center>Usuario</center></th>
                    <th><center>Precio de Compra</center></th>
                    <th><center>Cantidad</center></th>
                    <th><center>Acciones</center></th>
                  </tr>
                  </thead>
                  <tbody>
                    <?php
                    $contador= 0;
                    foreach($datos_compras as $datos_compra){
                      $id_compra= $datos_compra['id_compra'];
                      ?>
                      
                      <tr>
                        <td><?php echo $contador=$contador+1;?></td>
                        <td><?php echo $datos_compra['nro_compra'];?></td>
                        <td>
                            <button type="button" class="btn btn-warning" data-toggle="modal" 
                            data-target="#modal-producto<?php echo $id_compra;?>">
                            <i></i><?php echo $datos_compra['nombre_producto'];?>
                            </button>


<div class="modal fade" id="modal-producto<?php echo $id_compra;?>">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">

            <div class="modal-header" style="background-color: #27a2e4;color: white">
                <h4 class="modal-title">Datos del Producto</h4>

                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body">

                <div class="row">

                    <div class="col-md-9">

                        <div class="row">

                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="">Código</label>
                                    <input type="text" value="<?php echo $datos_compra['codigo'];?>" class="form-control" disabled>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="">Nombre</label>
                                    <input type="text" value="<?php echo $datos_compra['nombre_producto'];?>" class="form-control" disabled>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="">Descripción</label>
                                    <input type="text" value="<?php echo $datos_compra['descripcion'];?>" class="form-control" disabled>
                                </div>
                            </div>

                        </div>

                        <div class="row">

                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="">Stock</label>
                                    <input type="text" value="<?php echo $datos_compra['stock'];?>" class="form-control" disabled>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="">Stock Mínimo</label>
                                    <input type="text" value="<?php echo $datos_compra['stock_minimo'];?>" class="form-control" disabled>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="">Stock Máximo</label>
                                    <input type="text" value="<?php echo $datos_compra['stock_maximo'];?>" class="form-control" disabled>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="">Fecha de Ingreso</label>
                                    <input type="text" value="<?php echo $datos_compra['fecha_ingreso'];?>" class="form-control" disabled>
                                </div>
                            </div>

                        </div>

                        <div class="row">

                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="">Precio de Compra</label>
                                    <input type="text" value="<?php echo $datos_compra['precio_compra_producto'];?>" class="form-control" disabled>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="">Precio de Venta</label>
                                    <input type="text" value="<?php echo $datos_compra['precio_venta_producto'];?>" class="form-control" disabled>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="">Categoría</label>
                                    <input type="text" value="<?php echo $datos_compra['nombre_categoria'];?>" class="form-control" disabled>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="">Usuario</label>
                                    <input type="text" value="<?php echo $datos_compra['nombre_usuario'];?>" class="form-control" disabled>
                                </div>
                            </div>

                        </div>

                    </div>

                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="">Imagen</label>
                            <img src="<?php echo $URL.'/almacen/imgproductos/'.$datos_compra['imagen'];?>" width="100%" alt="">
                        </div>
                    </div>

                </div>

            </div>

        </div>
    </div>
</div>


            </div>
          </div>
          <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
      </div>
      <!-- /.modal -->




                        </td>
                        <td><?php echo $datos_compra['fecha_compra'];?></td>
                        <td>
                            <button type="button" class="btn btn-warning" data-toggle="modal" 
                            data-target="#modal-proveedor<?php echo $id_compra;?>">
                            <i></i><?php echo $datos_compra['nombre_proveedor'];?>
                            </button>


                            <div class="modal fade" id="modal-proveedor<?php echo $id_compra;?>">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">

            <div class="modal-header" style="background-color: #27a2e4;color: white">
                <h4 class="modal-title">Datos del Proveedor</h4>

                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body">
                <div class="row">
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="">Nombre</label>
                            <input type="text" value="<?php echo $datos_compra['nombre_proveedor'];?>" class="form-control" disabled>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="">Celular</label>
                            <a href="https://wa.me/57<?php echo $datos_compra['celular_proveedor'];?>" target="_blank" class="btn btn-success d-block">
                                <i class="fa fa-phone"></i>
                                <?php echo $datos_compra['celular_proveedor'];?>
                            </a>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="">Teléfono</label>
                            <input type="text" value="<?php echo $datos_compra['telefono_proveedor'];?>" class="form-control" disabled>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="">Empresa</label>
                            <input type="text" value="<?php echo $datos_compra['empresa'];?>" class="form-control" disabled>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="">Email</label>
                            <input type="text" value="<?php echo $datos_compra['email_proveedor'];?>" class="form-control" disabled>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="">Dirección</label>
                            <input type="text" value="<?php echo $datos_compra['direccion_proveedor'];?>" class="form-control" disabled>
                        </div>
                    </div>
                </div>
            </div>

            </div>

        </div>
    </div>
</div>


            </div>
          </div>
          <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
      </div>
      <!-- /.modal -->
                        </td>
                        <td><?php echo $datos_compra['comprobante'];?></td>
                        <td><?php echo $datos_compra['nombre_usuario'];?></td>
                        <td><?php echo $datos_compra['precio_compra'];?></td>
                        <td><?php echo $datos_compra['cantidad'];?></td>
                        <td>
                          <center><div class="btn-group">
                            <a href="mostrar.php?id=<?php echo $id_compra;?>" type="button" class="btn btn-info btn-sm"><i class="fa fa-eye"></i>Mostrar</a>
                            <a href="actualizar.php?id=<?php echo $id_compra;?>" type="button" class="btn btn-success btn-sm"><i class="fa fa-edit"></i>Actualizar</a>
                            <a href="eliminar.php?id=<?php echo $id_compra;?>" type="button" class="btn btn-danger btn-sm"><i class="fa fa-trash"></i>Eliminar</a>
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
              "info": "Mostrando _START_ a _END_ de _TOTAL_ Compras",
              "infoEmpty": "Mostrando 0 a 0 de 0 Compras",
              "infoFiltered": "(Filtrado de _MAX_ total Compras)",
              "infoPostFix": "",
              "thousands": ",",
              "lengthMenu": "Mostrar _MENU_ Compras",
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