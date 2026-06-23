<?php

include ('../app/config.php');
include ('../layout/sesion.php');
include ('../layout/parte1.php');

?>







  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-12">
            <h1 class="m-0">Creación de Roles</h1>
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
        <div class="col-md-5">
          <div class="card card-outline card-primary">
              <div class="card-header">
                <h3 class="card-title">Digite los siguientes datos:</h3>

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
                    <form action="../app/controllers/roles/crear.php" method="post">
                      <div class="form-group">
                        <label for="">Nombre del Rol</label>
                        <input type="text" name="rol" class="form-control" placeholder="Escriba el nuevo rol o cargo correspondiente" required>
                      </div>

                      <div class="form-group">
                        <center><button type="submit" class="btn btn-primary">Guardar</button></center>
                      </div>
                      <div class="form-group">
                        <center><a href="index.php" class="btn btn-danger">Cancelar</a></center>
                      </div>
                      
                    </form>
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
