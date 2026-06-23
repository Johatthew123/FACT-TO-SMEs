<?php

include ('../app/config.php');
include ('../layout/sesion.php');
include ('../layout/parte1.php');

include('../app/controllers/categorias/listado_categorias.php');
include('../app/controllers/almacen/cargar_producto.php');

?>







  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-12">
            <h1 class="m-0">Actualizar Producto</h1>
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
                    <form action="../app/controllers/almacen/actualizar.php" method="post" enctype="multipart/form-data">
                      <input type="text" name="id_producto" value="<?php echo $id_producto_get;?>" hidden>

                    <div class="row">
                        <div class="col-md-9">
                            <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="">Código</label>
                                    <input type="text" class="form-control"
                                    value="<?php echo $codigo;?>" disabled>
                                    <input type="text" name="codigo" value="<?php echo $codigo;?>" hidden>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="">Categoría del Producto</label>
                                    <div style="display: flex">
                                        <select name="id_categoria" id="" class="form-control">
                                        <?php
                                        foreach ($datos_categorias as $datos_categoria) {
                                            $nombre_categoria_tabla= $datos_categoria['nombre_categoria'];
                                            $id_categoria= $datos_categoria['id_categoria'];
                                            ?>
                                            <option value="<?php echo $id_categoria;?>" 
                            <?php 
                            if ($nombre_categoria_tabla == $nombre_categoria) {?>
                              selected="selected"
                            <?php
                            }
                            ?> ><?php echo $nombre_categoria_tabla?></option>
                                            <?php
                                        }
                                        ?>
                                        
                                    </select>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="">Nombre del Producto</label>
                                    <input type="text" name="nombre_producto" value="<?php echo $nombre_producto;?>" class="form-control" required>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="">Usuario</label>
                                    <input type="text" class="form-control" value="<?php echo $email;?>" disabled>
                                    <input type="text" name="id_usuario" value="<?php echo $id_usuario;?>" hidden>
                                </div>
                            </div>
                            <div class="col-md-8">
                                <div class="form-group">
                                    <label for="">Descripción del Producto</label>
                                    <textarea name="descripcion" id="" class="form-control"><?php echo $descripcion;?></textarea>
                                </div>
                            </div>
                        </div>


                        <div class="row">
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="">Stock</label>
                                    <input type="number" name="stock" value="<?php echo $stock;?>" class="form-control" required>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="">Stock Mínimo</label>
                                    <input type="number" name="stock_minimo" value="<?php echo $stock_minimo;?>" class="form-control">
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="">Stock Máximo</label>
                                    <input type="number" name="stock_maximo" value="<?php echo $stock_maximo;?>" class="form-control">
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="">Precio de Compra</label>
                                    <input type="number" name="precio_compra" value="<?php echo $precio_compra;?>" class="form-control" required>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="">Precio de Venta</label>
                                    <input type="number" name="precio_venta" value="<?php echo $precio_venta;?>" class="form-control" required>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="">Fecha de Ingreso</label>
                                    <input type="date" name="fecha_ingreso" value="<?php echo $fecha_ingreso;?>" class="form-control" required>
                                </div>
                            </div>
                        </div>


                        </div>


                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="">Imagen del producto</label>
                                <input type="file" name="imagen" class="form-control" id="file">
                                <input type="text" name="imagen_texto" value="<?php echo $imagen?>" hidden>
                                <br>
                                <output id="list">
                                    <img src="<?php echo $URL."/almacen/imgproductos/".$imagen;?>" width="100%" alt="">
                                </output>
                                <script>
                                    function archivo(evt) {
                                                            var files = evt.target.files; // FileList object
                                                            // Obtenemos la imagen del campo "file".
                                                            for (var i = 0, f; f = files[i]; i++) {
                                                                //Solo admitimos imágenes.
                                                                if (!f.type.match('image.*')) {
                                                                    continue;
                                                                }
                                                                var reader = new FileReader();
                                                                reader.onload = (function (theFile) {
                                                                    return function (e) {
                                                                        // Insertamos la imagen
                                                                        document.getElementById("list").innerHTML = ['<img class="thumb thumbnail" src="',e.target.result, '" width="100%" title="', escape(theFile.name), '"/>'].join('');
                                                                    };
                                                                })(f);
                                                                reader.readAsDataURL(f);
                                                            }
                                                        }
                                                        document.getElementById('file').addEventListener('change', archivo, false);
                                </script>
                            </div>
                        </div>
                    </div>


                      <div class="form-group">
                        <center><button type="submit" class="btn btn-success">Actualizar</button></center>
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
