<?php

include ('../app/config.php');
include ('../layout/sesion.php');
include ('../layout/parte1.php');
include ('../app/controllers/usuarios/actualizar_usuarios.php');
include ('../app/controllers/roles/listado_roles.php');

if (isset($_SESSION['mensaje'])) {
    echo '<div class="alert alert-warning">';
    echo $_SESSION['mensaje'];
    echo '</div>';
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
            <h1 class="m-0">Actualizar usuario</h1>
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
          <div class="card card-outline card-success">
              <div class="card-header">
                <h3 class="card-title">Actualice los siguientes datos:</h3>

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
                    <form action="../app/controllers/usuarios/actualizar.php" method="post">
                        <input type="text" name="id_usuario" value="<?php echo $id_usuario_get;?>" class="form-control" hidden>
                      <div class="form-group">
                        <label for="">Nombre Completo</label>
                        <input type="text" name="nombre" class="form-control" value="<?php echo $nombres;?>" placeholder="Escriba el nombre completo del nuevo usuario" required>
                      </div>
                      <div class="form-group">
                        <label for="">Correo electrónico</label>
                        <input type="email" name="email" class="form-control" value="<?php echo $email;?>" placeholder="Escriba el correo electrónico del nuevo usuario" required>
                      </div>
                      <div class="form-group">
                        <label for="">Rol</label>
                        <select name="rol" id="" class="form-control">
                          <?php
                          foreach ($datos_roles as $datos_rol) {
                          $rol_tabla = $datos_rol['rol'];
                          $id_rol = $datos_rol['id_rol'];?>

                          <option value="<?php echo $id_rol;?>" 
                            <?php 
                            if ($rol_tabla == $rol) {?>
                              selected="selected"
                            <?php
                            }
                            ?> ><?php echo $rol_tabla?></option>
                            <?php
                          }
                          ?>
                          
                        </select>
                      </div>
                      <div class="form-group">
                        <label for="">Contraseña</label>
                        <input type="text" name="password_user" class="form-control" required>
                      </div>
                      <div class="form-group">
                        <label for="">Verifique su Contraseña</label>
                        <input type="text" name="password_repeat" class="form-control required">
                      </div>
                      <hr>
                      <div class="form-group">
                        <center><button type="submit" class="btn btn-success">Actualizar datos</button></center>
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
