<?php

include ('../app/config.php');
include ('../layout/sesion.php');
include ('../layout/parte1.php');
include('../app/controllers/almacen/listado_productos.php');
include('../app/controllers/proveedores/listado_proveedores.php');
include('../app/controllers/compras/cargar_compra.php');

?>







  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-12">
            <h1 class="m-0">Eliminar Compra No. <?php echo $nro_compra?></h1>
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
        <div class="col-md-9">
                  <div class="row">
        <div class="col-md-12">
          <div class="card card-outline card-danger">
              <div class="card-header">
                <h3 class="card-title">¿Desea eliminar esta compra permanentemente?</h3>

                <div class="card-tools">
                  <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i>
                  </button>
                </div>
                <!-- /.card-tools -->
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                    

                <hr>
                <div class="row">
                        <div class="col-md-9">
                            <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <input type="text" value="<?php echo $id_producto?>" id="id_producto" hidden>
                                    <label for="">Código</label>
                                    <input type="text" class="form-control" value="<?php echo $codigo?>" id="codigo" disabled>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="">Categoría del Producto</label>
                                    <div style="display: flex">
                                        <input type="text" class="form-control" value="<?php echo $nombre_categoria?>" id="categoria" disabled>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="">Nombre del Producto</label>
                                    <input type="text" name="nombre_producto" value="<?php echo $nombre_producto?>" id="nombre_producto" class="form-control" disabled>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="">Usuario</label>
                                    <input type="text" class="form-control" value="<?php echo $nombre_usuario?>" id="usuario_producto" disabled>
                                </div>
                            </div>
                            <div class="col-md-8">
                                <div class="form-group">
                                    <label for="">Descripción del Producto</label>
                                    <textarea name="descripcion" id="descripcion_producto" class="form-control" disabled><?php echo $descripcion?></textarea>
                                </div>
                            </div>
                        </div>


                        <div class="row">
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="">Stock</label>
                                    <input type="number" name="stock" value="<?php echo $stock?>" id="stock" class="form-control" style="background-color: yellow" disabled>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="">Stock Mínimo</label>
                                    <input type="number" name="stock_minimo" value="<?php echo $stock_minimo?>" id="stock_minimo" class="form-control" disabled>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="">Stock Máximo</label>
                                    <input type="number" name="stock_maximo" value="<?php echo $stock_maximo?>" id="stock_maximo" class="form-control" disabled>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="">Precio de Compra</label>
                                    <input type="number" name="precio_compra" value="<?php echo $precio_compra_producto?>" id="precio_compra" class="form-control" disabled>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="">Precio de Venta</label>
                                    <input type="number" name="precio_venta" value="<?php echo $precio_venta_producto?>" id="precio_venta" class="form-control" disabled>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="">Fecha de Ingreso</label>
                                    <input type="date" name="fecha_ingreso" value="<?php echo $fecha_ingreso?>" id="fecha_ingreso" class="form-control" disabled>
                                </div>
                            </div>
                        </div>


                        </div>


                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="">Imagen del producto</label>
                                <center>
                                    <img src="<?php echo $URL."/almacen/imgproductos/".$imagen?>" id="img_producto" width="100%" alt="">
                                </center>
                            </div>
                        </div>
                    </div>
                    
                    <hr>
                    <div style="display: flex">
                    <h5>Datos del Proveedor</h5>


</div>
      <hr>

<div class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        <input type="text" id="id_proveedor" hidden>
                        <label for="">Nombre del Proveedor</label>
                        <input type="text" class="form-control" value="<?php echo $nombre_proveedor_tabla?>" id="nombre_proveedor" disabled>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="">Celular</label>
                        <input type="number" class="form-control" value="<?php echo $celular_proveedor?>" id="celular" disabled>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="">Teléfono</label>
                        <input type="number" class="form-control" value="<?php echo $telefono_proveedor?>" id="telefono" disabled>
                    </div>
                </div>
            </div>


            <div class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="">Empresa</label>
                        <input type="text" class="form-control" value="<?php echo $empresa?>" id="empresa" disabled>
                    </div>
                </div>
                <div class="col-md-4">
                  <div class="form-group">
                    <label for="">Email</label>
                        <input type="email" class="form-control" value="<?php echo $email_proveedor?>" id="email" disabled>
                    </div>  
                </div>
                <div class="col-md-4">
                        <div class="form-group">
                            <label for="">Dirección</label>
                        <textarea name="" id="direccion" cols="30" rows="3" class="form-control" disabled><?php echo $direccion_proveedor?> </textarea>
                    </div>
                </div>
            </div>



            </div>
        </div>
      </div>
        </div>
        </div>
        <div class="col-md-3">

        <div class="col-md-12">
            <div class="card card-outline card-danger">
              <div class="card-header">
                <h3 class="card-title"></h3>

                <div class="card-tools">
                  <button type="button" class="btn btn-tool" data-card-widget="collapse">
                    <i class="fas fa-minus"></i>
                  </button>
                </div>
                <!-- /.card-tools -->
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="">Número de la Compra</label>
                                <input type="text" value="<?php echo $id_compra_get;?>" class="form-control" disabled>
                                <input type="text" value="<?php echo $id_compra_get;?>" id="nro_compra" hidden>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="">Fecha de la Compra</label>
                                <input type="date" value="<?php echo $fecha_compra;?>" class="form-control" id="fecha_compra" disabled>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="">Comprobante de la Compra</label>
                                <input type="text" value="<?php echo $comprobante;?>" class="form-control" id="comprobante" disabled>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="">Precio de la Compra</label>
                                <input type="number" value="<?php echo $precio_compra;?>" class="form-control" id="precio_compra_controlador" disabled>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="">Cantidad de la Compra</label>
                                <input type="number" value="<?php echo $cantidad;?>" id="cantidad" class="form-control" disabled>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="">Usuario</label>
                                <input type="text" class="form-control" value="<?php echo $nombre_usuario?>" disabled>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <button id="btn_eliminar" class="btn btn-danger btn-block"><i class="fa fa-trash"></i> Eliminar</button>
                            </div>
                        </div>

                        <div id="respuesta_eliminar"></div>

                        <script>
                                            $('#btn_eliminar').click(function () {
                                                var id_compra = '<?php echo $id_compra_get;?>';
                                                var id_producto = $('#id_producto').val();
                                                var cantidad_compra = '<?php echo $cantidad;?>';
                                                var stock_actual = '<?php echo $stock;?>';

                                                Swal.fire({
                                                    title: '¿Está seguro de eliminar la compra?',
                                                    icon: 'question',
                                                    showCancelButton: true,
                                                    confirmButtonColor: '#3085d6',
                                                    cancelButtonColor: '#d33',
                                                    confirmButtonText: 'Si, deseo eliminar la compra',
                                                    cancelButtonText: 'Cancelar'
                                                }).then((result) => {
                                                    if (result.isConfirmed) {
                                                        Swal.fire(
                                                            eliminar(),
                                                            'Compra Eliminada',
                                                            'success'

                                                        )
                                                    }
                                                });

                                                function eliminar() {
                                                    var url = "../app/controllers/compras/eliminar.php";
                                                    $.get(url,{id_compra:id_compra,id_producto:id_producto,cantidad_compra:cantidad_compra,stock_actual:stock_actual},function (datos) {
                                                        $('#respuesta_eliminar').html(datos);
                                                    });
                                                }
                                            });
                                        </script>



        </div>
              </div>
              <!-- /.card-body -->
            </div>
            <!-- /.card -->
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