<?php

require_once ('../app/config.php');
include ('../layout/sesion.php');
include ('../layout/parte1.php');
include('../app/controllers/usuarios/listado_usuarios.php');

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
            <h1 class="m-0">Listado de Usuarios</h1>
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
                <h3 class="card-title">Usuarios Registrados</h3>

                <div class="card-tools">
                  <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i>
                  </button>
                </div>
                <!-- /.card-tools -->
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                <table id="example1" class="table table-bordered table-striped">
                  <thead>
                  <tr>
                    <th><center>No. de Registro</center></th>
                    <th><center>Nombre del Usuario</center></th>
                    <th><center>Nombre del Email</center></th>
                    <th><center>Rol del Usuario</center></th>
                    <th><center>Acciones</center></th>
                  </tr>
                  </thead>
                  <tbody>
                    <?php
                    $contador= 0;
                    foreach($datos_usuarios as $dato_usuario){
                      $id_usuario= $dato_usuario['id_usuario'];
                      ?>
                      <tr>
                        <td><center><?php echo $contador= $contador+1?></center></td>
                        <td><?php echo $dato_usuario['nombre'];?></td>
                        <td><?php echo $dato_usuario['email'];?></td>
                        <td><?php echo $dato_usuario['rol'];?></td>
                        <td>
                      <center><div class="btn-group">
                        <a href="mostrar.php?id=<?php echo $id_usuario;?>" type="button" class="btn btn-info"><i class="fa fa-eye"></i>Mostrar</a>
                        <a href="actualizar.php?id=<?php echo $id_usuario;?>" type="button" class="btn btn-success"><i class="fa fa-edit"></i>Actualizar</a>
                        <a href="eliminar.php?id=<?php echo $id_usuario;?>" type="button" class="btn btn-danger"><i class="fa fa-trash"></i>Eliminar</a>
                      </div></center>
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
              "info": "Mostrando _START_ a _END_ de _TOTAL_ Usuarios",
              "infoEmpty": "Mostrando 0 a 0 de 0 Usuarios",
              "infoFiltered": "(Filtrado de _MAX_ total Usuarios)",
              "infoPostFix": "",
              "thousands": ",",
              "lengthMenu": "Mostrar _MENU_ Usuarios",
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