<?php

include ('../app/config.php');
include ('../layout/sesion.php');
include ('../layout/parte1.php');

include ('../app/controllers/almacen/cargar_producto.php');

?>







  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-12">
            <h1 class="m-0">Eliminar <?php echo $nombre_producto?></h1>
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
          <div class="card card-outline card-danger">
              <div class="card-header">
                <h3 class="card-title">¿Desea eliminar este producto permanentemente?</h3>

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

                    <form action="../app/controllers/almacen/eliminar.php" method="post">
                        <input type="text" name="id_producto" value="<?php echo $id_producto_get?>" hidden>  
                    <div class="row">
                        <div class="col-md-9">
                            <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="">Código</label>
                                    <input type="text" class="form-control"
                                    value="<?php echo $codigo;?>" disabled>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="">Categoría del Producto</label>
                                    <div style="display: flex">
                                        <input type="text" class="form-control" value="<?php echo $nombre_categoria;?>" disabled>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="">Nombre del Producto</label>
                                    <input type="text" name="nombre_producto" value="<?php echo $nombre_producto?>" class="form-control" disabled>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="">Usuario</label>
                                    <input type="text" class="form-control" value="<?php echo $email;?>" disabled>
                                </div>
                            </div>
                            <div class="col-md-8">
                                <div class="form-group">
                                    <label for="">Descripción del Producto</label>
                                    <textarea name="descripcion" id="" class="form-control" disabled><?php echo $descripcion;?></textarea>
                                </div>
                            </div>
                        </div>


                        <div class="row">
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="">Stock</label>
                                    <input type="number" name="stock" value="<?php echo $stock?>" class="form-control" disabled>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="">Stock Mínimo</label>
                                    <input type="number" name="stock_minimo" value="<?php echo $stock_minimo?>" class="form-control" disabled>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="">Stock Máximo</label>
                                    <input type="number" name="stock_maximo" value="<?php echo $stock_maximo?>" class="form-control" disabled>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="">Precio de Compra</label>
                                    <input type="number" name="precio_compra" value="<?php echo $precio_compra?>" class="form-control" disabled>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="">Precio de Venta</label>
                                    <input type="number" name="precio_venta" value="<?php echo $precio_venta?>" class="form-control" disabled>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="">Fecha de Ingreso</label>
                                    <input type="date" name="fecha_ingreso" value="<?php echo $fecha_ingreso?>" class="form-control" disabled>
                                </div>
                            </div>
                        </div>


                        </div>


                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="">Imagen del producto</label>
                                <center>
                                    <img src="<?php echo $URL."/almacen/imgproductos/".$imagen?>" width="100%" alt="">
                                </center>
                            </div>
                        </div>
                    </div>


                      <div class="form-group">
                        <center>
                            <a href="index.php" class="btn btn-secondary">Cancelar</a>
                            <button class="btn btn-danger"><i class="fa fa-trash"></i> Eliminar</button>
                        </center>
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
