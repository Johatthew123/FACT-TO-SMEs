<?php

include ('../app/config.php');
include ('../layout/sesion.php');
include ('../layout/parte1.php');
include ('../app/controllers/usuarios/mostrar_usuarios.php');


?>







  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-12">
            <h1 class="m-0">Usuario mostrado</h1>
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
        <div class="col-md-8">
          <div class="card card-outline card-primary">
              <div class="card-header">
                <h3 class="card-title">Datos del Usuario</h3>

                <div class="card-tools">
                  <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i>
                  </button>
                </div>
                <!-- /.card-tools -->
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                <div class="row">
                  <div class="col-md-12">
                      <div class="form-group">
                        <label for="">Nombre Completo</label>
                        <input type="text" name="nombre" value="<?php echo $nombres;?>" class="form-control" disabled>
                      </div>
                      <div class="form-group">
                        <label for="">Correo electrónico</label>
                        <input type="email" name="email" value="<?php echo $email;?>" class="form-control" disabled class="form-control">
                      <div class="form-group">
                        <label for="">Rol</label>
                        <input type="text" name="nombre" value="<?php echo $rol;?>" class="form-control" disabled>
                      </div>
                        <br>
                        <center><a href="index.php" class="btn btn-primary">Volver a la lista</a></center>
                      </div>
                      <hr>
                  </div>
                </div>
              </div>
              <!-- /.card-body -->
            </div>
  </div>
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
