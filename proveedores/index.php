<?php

require_once ('../app/config.php');
include ('../layout/sesion.php');
include ('../layout/parte1.php');
include('../app/controllers/proveedores/listado_proveedores.php');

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
            <h1 class="m-0">Listado de Proveedores
                <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modal-create">
                  <i class="fa fa-plus"></i> Agregar
                </button>
            </h1>
            
                      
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
                <h3 class="card-title">Proveedores Registrados</h3>

                <div class="card-tools">
                  <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i>
                  </button>
                </div>
                <!-- /.card-tools -->
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                <table id="example1" class="table table-bordered table-striped table-sm">
                  <thead>
                  <tr>
                    <th><center>No. de Registro</center></th>
                    <th><center>Nombre del Proveedor</center></th>
                    <th><center>Celular</center></th>
                    <th><center>Teléfono</center></th>
                    <th><center>Empresa</center></th>
                    <th><center>Email</center></th>
                    <th><center>Dirección</center></th>
                    <th><center>Acciones</center></th>
                  </tr>
                  </thead>
                  <tbody>
                    <?php
                    $contador= 0;
                    foreach($datos_proveedores as $datos_proveedor){
                      $id_proveedor= $datos_proveedor['id_proveedor'];
                      $nombre_proveedor= $datos_proveedor['nombre_proveedor'];


                      ?>
                      <tr>
                        <td><center><?php echo $contador= $contador+1?></center></td>
                        <td><?php echo $nombre_proveedor;?></td>
                        <td>
                          <a href="https://wa.me/57<?php echo $datos_proveedor['celular'];?>" target="_blank" class="btn btn-success">
                            <i class="fa fa-phone"></i>
                            <?php echo $datos_proveedor['celular'];?>
                          </a>
                        </td>
                        <td><?php echo $datos_proveedor['telefono'];?></td>
                        <td><?php echo $datos_proveedor['empresa'];?></td>
                        <td><?php echo $datos_proveedor['email'];?></td>
                        <td><?php echo $datos_proveedor['direccion'];?></td>
                        <td>
                            
                        <button type="button" class="btn btn-success" data-toggle="modal" 
                            data-target="#modal-update<?php echo $id_proveedor;?>">
                                <i class="fa fa-pencil-alt"></i>Actualizar
                            </button>
                            <!-- modal para actualizar proveedores-->
    <div class="modal fade" id="modal-update<?php echo $id_proveedor;?>">
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header" style="background-color: #116f4a;color: white">
              <h4 class="modal-title">Actualización de Proveedores</h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body">

              <div class="row">
                <div class="col-md-6">
                    <div class="form-group">Nombre del Proveedor
                        <input type="text" class="form-control" id="nombre_proveedor<?php echo $id_proveedor;?>" value="<?php echo $nombre_proveedor?>">
                        <small style="color: red;display: none" id="lbl_nombre<?php echo $id_proveedor;?>">Este campo es OBLIGATORIO</small>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">Celular
                        <input type="number" class="form-control" id="celular<?php echo $id_proveedor;?>" value="<?php echo $datos_proveedor['celular'];?>">
                        <small style="color: red;display: none" id="lbl_celular<?php echo $id_proveedor;?>">Este campo es OBLIGATORIO</small>
                    </div>
                </div>
            </div>


            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">Teléfono
                        <input type="number" class="form-control" id="telefono<?php echo $id_proveedor;?>" value="<?php echo $datos_proveedor['telefono'];?>">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">Empresa
                        <input type="text" class="form-control" id="empresa<?php echo $id_proveedor;?>" value="<?php echo $datos_proveedor['empresa'];?>">
                        <small style="color: red;display: none" id="lbl_empresa<?php echo $id_proveedor;?>">Este campo es OBLIGATORIO</small>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                  <div class="form-group">Email
                        <input type="email" class="form-control" id="email<?php echo $id_proveedor;?>" value="<?php echo $datos_proveedor['email'];?>">
                    </div>  
                </div>
                <div class="col-md-6">
                        <div class="form-group">Dirección
                        <textarea name="" id="direccion<?php echo $id_proveedor;?>" cols="30" rows="3" class="form-control"><?php echo $datos_proveedor['direccion'];?></textarea>
                        <small style="color: red;display: none" id="lbl_direccion<?php echo $id_proveedor;?>">Este campo es OBLIGATORIO</small>
                    </div>
                </div>
            </div>

            </div>
            <div class="modal-footer justify-content-between">
              <button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>
              <button type="button" class="btn btn-success" id="btn_update<?php echo $id_proveedor;?>">Actualizar proveedor</button>
            
            </div>
          </div>
          <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
      </div>
      <!-- /.modal -->
       <script>
            $('#btn_update<?php echo $id_proveedor;?>').click(function () {
                var id_proveedor= '<?php echo $id_proveedor;?>';
                var nombre_proveedor= $('#nombre_proveedor<?php echo $id_proveedor;?>').val();
                var celular= $('#celular<?php echo $id_proveedor;?>').val();
                var telefono= $('#telefono<?php echo $id_proveedor;?>').val();
                var empresa= $('#empresa<?php echo $id_proveedor;?>').val();
                var email= $('#email<?php echo $id_proveedor;?>').val();
                var direccion= $('#direccion<?php echo $id_proveedor;?>').val();

                if (nombre_proveedor== "") {
                    $('#nombre_proveedor<?php echo $id_proveedor;?>').focus();
                    $('#lbl_nombre<?php echo $id_proveedor;?>').css('display','block');
                }
                else if (celular== ""){
                    $('#celular<?php echo $id_proveedor;?>').focus();
                    $('#lbl_celular<?php echo $id_proveedor;?>').css('display','block');
                }       
                else if (empresa== ""){
                    $('#empresa<?php echo $id_proveedor;?>').focus();
                    $('#lbl_empresa<?php echo $id_proveedor;?>').css('display','block');
                }
                else if (direccion== ""){
                    $('#direccion<?php echo $id_proveedor;?>').focus();
                    $('#lbl_direccion<?php echo $id_proveedor;?>').css('display','block');
                }else{
                    var url = "../app/controllers/proveedores/actualizar.php";
                    $.get(url,{id_proveedor:id_proveedor,nombre_proveedor:nombre_proveedor,celular:celular,telefono:telefono,
                    empresa:empresa,email:email,direccion:direccion}, function (datos) {
                    $('#respuesta').html(datos);
                    });
                }
            });
       </script>




<button type="button" class="btn btn-danger" data-toggle="modal" 
                            data-target="#modal-delete<?php echo $id_proveedor;?>">
                                <i class="fa fa-trash"></i>Eliminar
                            </button>
                            <!-- modal para eliminar proveedores-->
    <div class="modal fade" id="modal-delete<?php echo $id_proveedor;?>">
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header" style="background-color: #d61313;color: white">
              <h4 class="modal-title">¿Desea eliminar este proveedor permanentemente?</h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body">

              <div class="row">
                <div class="col-md-6">
                    <div class="form-group">Nombre del Proveedor
                        <input type="text" class="form-control" id="nombre_proveedor<?php echo $id_proveedor;?>" value="<?php echo $nombre_proveedor?>" disabled>
                        <small style="color: red;display: none" id="lbl_nombre<?php echo $id_proveedor;?>">Este campo es OBLIGATORIO</small>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">Celular
                        <input type="number" class="form-control" id="celular<?php echo $id_proveedor;?>" value="<?php echo $datos_proveedor['celular'];?>" disabled>
                        <small style="color: red;display: none" id="lbl_celular<?php echo $id_proveedor;?>">Este campo es OBLIGATORIO</small>
                    </div>
                </div>
            </div>


            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">Teléfono
                        <input type="number" class="form-control" id="telefono<?php echo $id_proveedor;?>" value="<?php echo $datos_proveedor['telefono'];?>" disabled>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">Empresa
                        <input type="text" class="form-control" id="empresa<?php echo $id_proveedor;?>" value="<?php echo $datos_proveedor['empresa'];?>" disabled>
                        <small style="color: red;display: none" id="lbl_empresa<?php echo $id_proveedor;?>">Este campo es OBLIGATORIO</small>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                  <div class="form-group">Email
                        <input type="email" class="form-control" id="email<?php echo $id_proveedor;?>" value="<?php echo $datos_proveedor['email'];?>" disabled>
                    </div>  
                </div>
                <div class="col-md-6">
                        <div class="form-group">Dirección
                        <textarea name="" id="direccion<?php echo $id_proveedor;?>" cols="30" rows="3" class="form-control" disabled><?php echo $datos_proveedor['direccion'];?></textarea>
                        <small style="color: red;display: none" id="lbl_direccion<?php echo $id_proveedor;?>">Este campo es OBLIGATORIO</small>
                    </div>
                </div>
            </div>

            </div>
            <div class="modal-footer justify-content-between">
              <button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>
              <button type="button" class="btn btn-danger" id="btn_delete<?php echo $id_proveedor;?>"><i class="fa fa-trash"></i> Eliminar</button>
            
            </div>
            <div id="respuesta_delete<?php echo $id_proveedor;?>"></div>
          </div>
          <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
      </div>
      <!-- /.modal -->
       <script>
            $('#btn_delete<?php echo $id_proveedor;?>').click(function () {
                var id_proveedor= '<?php echo $id_proveedor;?>';
                
                var url2 = "../app/controllers/proveedores/eliminar.php";
                $.get(url2,{id_proveedor:id_proveedor}, function (datos) {
                $('#respuesta_delete<?php echo $id_proveedor;?>').html(datos);
                });
                }
            );
       </script>





       
                        </td>
                      </tr>
                      <?php

                    }
                    ?>
                  </tbody>
                  </table>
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
              "info": "Mostrando _START_ a _END_ de _TOTAL_ Proveedores",
              "infoEmpty": "Mostrando 0 a 0 de 0 Proveedores",
              "infoFiltered": "(Filtrado de _MAX_ total Proveedores)",
              "infoPostFix": "",
              "thousands": ",",
              "lengthMenu": "Mostrar _MENU_ Proveedores",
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

<!-- modal para registrar proveedores-->
 <div class="modal fade" id="modal-create">
        <div class="modal-dialog modal-lg">
          <div class="modal-content">
            <div class="modal-header" style="background-color: #0c84ff;color: white">
              <h4 class="modal-title">Creación de Proveedores</h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body">


            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                      <label for="">Nombre del Proveedor</label>
                        <input type="text" class="form-control" id="nombre_proveedor">
                        <small style="color: red;display: none" id="lbl_nombre">Este campo es OBLIGATORIO</small>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                      <label for="">Celular</label>
                        <input type="number" class="form-control" id="celular">
                        <small style="color: red;display: none" id="lbl_celular">Este campo es OBLIGATORIO</small>
                    </div>
                </div>
            </div>


            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                      <label for="">Teléfono</label>
                        <input type="number" class="form-control" id="telefono">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                      <label for="">Empresa</label>
                        <input type="text" class="form-control" id="empresa">
                        <small style="color: red;display: none" id="lbl_empresa">Este campo es OBLIGATORIO</small>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                  <div class="form-group">
                    <label for="">Email</label>
                        <input type="email" class="form-control" id="email">
                    </div>  
                </div>
                <div class="col-md-6">
                        <div class="form-group">
                          <label for="">Dirección</label>
                        <textarea name="" id="direccion" cols="30" rows="3" class="form-control"></textarea>
                        <small style="color: red;display: none" id="lbl_direccion">Este campo es OBLIGATORIO</small>
                    </div>
                </div>
            </div>
            </div>
            <div class="modal-footer justify-content-between">
              <button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>
              <button type="button" class="btn btn-primary" id="btn_create">Guardar categoría</button>
            
            </div>
          </div>
          <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
      </div>
      <!-- /.modal -->

<script>
    $('#btn_create').click (function () {
    //alert("Guardar");
    var nombre_proveedor = $('#nombre_proveedor').val();
    var celular = $('#celular').val();
    var telefono = $('#telefono').val();
    var empresa = $('#empresa').val();
    var email = $('#email').val();
    var direccion = $('#direccion').val();

    if (nombre_proveedor== "") {
      $('#nombre_proveedor').focus();
      $('#lbl_nombre').css('display','block');
    }
    else if (celular== ""){
      $('#celular').focus();
      $('#lbl_celular').css('display','block');
    }
    else if (empresa== ""){
      $('#empresa').focus();
      $('#lbl_empresa').css('display','block');
    }
    else if (direccion== ""){
      $('#direccion').focus();
      $('#lbl_direccion').css('display','block');
    }else{
        var url = "../app/controllers/proveedores/crear.php";
        $.get(url,{nombre_proveedor:nombre_proveedor,celular:celular,telefono:telefono,
        empresa:empresa,email:email,direccion:direccion}, function (datos) {
        $('#respuesta').html(datos);
        });
    }

    });
</script>
<div id="respuesta"></div>


