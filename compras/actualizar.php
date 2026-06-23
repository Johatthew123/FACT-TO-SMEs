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
            <h1 class="m-0">Actualización de Compras</h1>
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

                <div style="display: flex">
                    <h5>Datos del Producto</h5>
                    <div style=" width: 20px"></div>
                    <button type="button" class="btn btn-success" data-toggle="modal" 
                    data-target="#modal-buscar_producto">
                    <i class="fa fa-search"></i>
                    Buscar Producto
                    </button>
                    




                    <div class="modal fade" id="modal-buscar_producto">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">

            <div class="modal-header" style="background-color: #033921;color: white">
                <h4 class="modal-title">Búsqueda del Producto</h4>

                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body">



            <div class="table table-responsive">
              <table id="example1" class="table table-bordered table-striped table-sm">
                  <thead>
                  <tr>
                    <th><center>No. de Registro</center></th>
                    <th><center>Seleccionar</center></th>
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
                        <td>
                            <button class="btn btn-info" id="btn_seleccionar<?php echo $id_producto;?>">
                                Seleccionar
                            </button>
                            <script>
                                $('#btn_seleccionar<?php echo $id_producto?>').click(function() {
                                    
                                var id_producto = "<?php echo $datos_producto['id_producto'];?>";
                                $('#id_producto').val(id_producto);

                                var codigo = "<?php echo $datos_producto['codigo'];?>";
                                $('#codigo').val(codigo);

                                var categoria = "<?php echo $datos_producto['categoria'];?>";
                                $('#categoria').val(categoria);

                                var nombre_producto = "<?php echo $datos_producto['nombre_producto'];?>";
                                $('#nombre_producto').val(nombre_producto);

                                var email = "<?php echo $datos_producto['email'];?>";
                                $('#usuario_producto').val(email);

                                var descripcion = "<?php echo $datos_producto['descripcion'];?>";
                                $('#descripcion_producto').val(descripcion);

                                var stock = "<?php echo $datos_producto['stock'];?>";
                                $('#stock').val(stock);
                                $('#stock_actual').val(stock);

                                var stock_minimo = "<?php echo $datos_producto['stock_minimo'];?>";
                                $('#stock_minimo').val(stock_minimo);

                                var stock_maximo = "<?php echo $datos_producto['stock_maximo'];?>";
                                $('#stock_maximo').val(stock_maximo);

                                var precio_compra = "<?php echo $datos_producto['precio_compra'];?>";
                                $('#precio_compra').val(precio_compra);

                                var precio_venta = "<?php echo $datos_producto['precio_venta'];?>";
                                $('#precio_venta').val(precio_venta);

                                var fecha_ingreso = "<?php echo $datos_producto['fecha_ingreso'];?>";
                                $('#fecha_ingreso').val(fecha_ingreso);

                                var ruta_img = "<?php echo $URL.'/almacen/imgproductos/'.$datos_producto['imagen'];?>";
                                $('#img_producto').attr({src: ruta_img});

                                $('#modal-buscar_producto').modal('toggle');

                                });
                            </script>
                        </td>
                        <td><?php echo $datos_producto['codigo'];?></td>
                        <td><?php echo $datos_producto['categoria'];?></td>
                        <td>
                            <img src="<?php echo $URL."/almacen/imgproductos/". $datos_producto['imagen'];?>" alt="" width="100px">
                        </td>
                        <td><?php echo $datos_producto['nombre_producto'];?></td>
                        <td><?php echo $datos_producto['descripcion'];?></td>
                        <td><?php echo $datos_producto['stock'];?></td>
                        <td><?php echo $datos_producto['precio_compra'];?></td>
                        <td><?php echo $datos_producto['precio_venta'];?></td>
                        <td><?php echo $datos_producto['fecha_ingreso'];?></td>
                        <td><?php echo $datos_producto['email'];?></td>
                      </tr>

                      <?php

                    }
                    ?>
                  </tbody>
                  </table>
</div>



            </div>
          </div>
          <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
      </div>
      <!-- /.modal -->





                </div>

                <hr>
                <div class="row">
                        <div class="col-md-9">
                            <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <input type="text" value="<?php echo $id_producto?>" id="id_producto" hidden>
                                    <label for="">Código</label>
                                    <input type="text" value="<?php echo $codigo?>" class="form-control" id="codigo" disabled>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="">Categoría del Producto</label>
                                    <div style="display: flex">
                                        <input type="text" value="<?php echo $nombre_categoria?>" class="form-control" id="categoria" disabled>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="">Nombre del Producto</label>
                                    <input type="text" value="<?php echo $nombre_producto?>" name="nombre_producto" id="nombre_producto" class="form-control" disabled>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="">Usuario</label>
                                    <input type="text" value="<?php echo $nombre_usuario?>" class="form-control" id="usuario_producto" disabled>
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
                                    <input type="number" value="<?php echo $stock?>" name="stock" id="stock" class="form-control" style="background-color: yellow" disabled>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="">Stock Mínimo</label>
                                    <input type="number" value="<?php echo $stock_minimo?>" name="stock_minimo" id="stock_minimo" class="form-control" disabled>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="">Stock Máximo</label>
                                    <input type="number" value="<?php echo $stock_maximo?>" name="stock_maximo" id="stock_maximo" class="form-control" disabled>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="">Precio de Compra</label>
                                    <input type="number" value="<?php echo $precio_compra_producto?>" name="precio_compra" id="precio_compra" class="form-control" disabled>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="">Precio de Venta</label>
                                    <input type="number" value="<?php echo $precio_venta_producto?>" name="precio_venta" id="precio_venta" class="form-control" disabled>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="">Fecha de Ingreso</label>
                                    <input type="date" value="<?php echo $fecha_ingreso?>"  name="fecha_ingreso" id="fecha_ingreso" class="form-control" disabled>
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
                    <div style=" width: 20px"></div>
                    <button type="button" class="btn btn-success" data-toggle="modal" 
                    data-target="#modal-buscar_proveedor">
                    <i class="fa fa-search"></i>
                    Buscar Proveedor
                    </button>


                    <div class="modal fade" id="modal-buscar_proveedor">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">

            <div class="modal-header" style="background-color: #033921;color: white">
                <h4 class="modal-title">Búsqueda del Proveedor</h4>

                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body">



            <div class="table table-responsive">
                <table id="example2" class="table table-bordered table-striped table-sm">
                  <thead>
                  <tr>
                    <th><center>No. de Registro</center></th>
                    <th><center>Seleccionar</center></th>
                    <th><center>Nombre del Proveedor</center></th>
                    <th><center>Celular</center></th>
                    <th><center>Teléfono</center></th>
                    <th><center>Empresa</center></th>
                    <th><center>Email</center></th>
                    <th><center>Dirección</center></th>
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
                        <td>
                            <button class="btn btn-info" id="btn_seleccionar_proveedor<?php echo $id_proveedor;?>">
                                Seleccionar
                            </button>
                            <script>
                                $('#btn_seleccionar_proveedor<?php echo $id_proveedor;?>').click(function () {
                                    var id_proveedor = '<?php echo $id_proveedor;?>';
                                    $('#id_proveedor').val(id_proveedor);

                                    var nombre_proveedor = '<?php echo $nombre_proveedor;?>';
                                    $('#nombre_proveedor').val(nombre_proveedor);

                                    var celular_proveedor = '<?php echo $datos_proveedor['celular'];?>';
                                    $('#celular').val(celular_proveedor);

                                    var telefono_proveedor = '<?php echo $datos_proveedor['telefono'];?>';
                                    $('#telefono').val(telefono_proveedor);

                                    var empresa_proveedor = '<?php echo $datos_proveedor['empresa'];?>';
                                    $('#empresa').val(empresa_proveedor);

                                    var email_proveedor = '<?php echo $datos_proveedor['email'];?>';
                                    $('#email').val(email_proveedor);

                                    var direccion_proveedor = '<?php echo $datos_proveedor['direccion'];?>';
                                    $('#direccion').val(direccion_proveedor);

                                    $('#modal-buscar_proveedor').modal('toggle');
                                });
                            </script>
                        </td>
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
                      </tr>
                      <?php

                    }
                    ?>
                  </tbody>
                  </table>
              <!-- /.card-body -->
</div>



            </div>
          </div>
          <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
      </div>
      <!-- /.modal -->


</div>
      <hr>

<div class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        <input type="text" value="<?php echo $id_proveedor_tabla?>" id="id_proveedor" hidden>
                        <label for="">Nombre del Proveedor</label>
                        <input type="text" value="<?php echo $nombre_proveedor_tabla?>" class="form-control" id="nombre_proveedor" disabled>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="">Celular</label>
                        <input type="number" value="<?php echo $celular_proveedor?>" class="form-control" id="celular" disabled>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="">Teléfono</label>
                        <input type="number" value="<?php echo $telefono_proveedor?>" class="form-control" id="telefono" disabled>
                    </div>
                </div>
            </div>


            <div class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="">Empresa</label>
                        <input type="text" value="<?php echo $empresa?>" class="form-control" id="empresa" disabled>
                    </div>
                </div>
                <div class="col-md-4">
                  <div class="form-group">
                    <label for="">Email</label>
                        <input type="email" value="<?php echo $email_proveedor?>" class="form-control" id="email" disabled>
                    </div>  
                </div>
                <div class="col-md-4">
                        <div class="form-group">
                            <label for="">Dirección</label>
                        <textarea name="" id="direccion" cols="30" rows="3" class="form-control" disabled><?php echo $direccion_proveedor?></textarea>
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
            <div class="card card-outline card-success">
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
                                <?php
                                $contador_compras= 1;
                                foreach ($datos_compras as $datos_compra) {
                                  $contador_compras= $contador_compras+1;  
                                }
                                ?>
                                <label for="">Número de la Compra</label>
                                <input type="text" value="<?php echo $nro_compra;?>" class="form-control" disabled>
                                <input type="text" value="<?php echo $nro_compra;?>" id="nro_compra" hidden>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="">Fecha de la Compra</label>
                                <input type="date" value="<?php echo $fecha_compra;?>" class="form-control" id="fecha_compra">
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="">Comprobante de la Compra</label>
                                <input type="text" value="<?php echo $comprobante;?>" class="form-control" id="comprobante">
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="">Precio de la Compra</label>
                                <input type="number" value="<?php echo $precio_compra;?>" class="form-control" id="precio_compra_controlador">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="">Stock Actual</label>
                                <input type="text" value="<?php echo $stock=$stock-$cantidad;?>" style="background-color: yellow" id="stock_actual" class="form-control" disabled>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="">Stock Total</label>
                                <input type="text" id="stock_total" class="form-control" disabled>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="">Cantidad de la Compra</label>
                                <input type="number" value="<?php echo $cantidad;?>" id="cantidad" class="form-control">
                            </div>
                            <script>
                                $('#cantidad').keyup(function () {
                                    sumacantidades();
                                });
                                sumacantidades();
                                function sumacantidades (){
                                    var stock_actual = $('#stock_actual').val();
                                    var stock_compra = $('#cantidad').val();

                                    var total = parseInt(stock_actual) + parseInt(stock_compra);
                                    $('#stock_total').val(total);
                                }
                            </script>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="">Usuario</label>
                                <input type="text" class="form-control" value="<?php echo $nombre_usuario?>" disabled>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                               <button class="btn btn-success btn-block" id="btn_actualizar_compra">Actualizar Compra</button> 
                            </div>
                        </div>
                        <script>
                            $('#btn_actualizar_compra').click (function () {
                                var id_compra = '<?php echo $id_compra;?>';
                                var id_producto = $('#id_producto').val();
                                var nro_compra = $('#nro_compra').val();
                                var fecha_compra = $('#fecha_compra').val();
                                var id_proveedor = $('#id_proveedor').val();
                                var comprobante = $('#comprobante').val();
                                var id_usuario = '<?php echo $id_usuario_sesion;?>';
                                var precio_compra = $('#precio_compra_controlador').val();
                                var cantidad = $('#cantidad').val();
                                var stock_total = $('#stock_total').val();

                                if (id_producto == "") {
                                    $('#id_producto').focus();
                                    alert("Todos los campos se deben llenar OBLIGATORIAMENTE");
                                }else if (fecha_compra == ""){
                                    $('#fecha_compra').focus();
                                    alert("Todos los campos se deben llenar OBLIGATORIAMENTE");
                                }else if (comprobante == ""){
                                    $('#comprobante').focus();
                                    alert("Todos los campos se deben llenar OBLIGATORIAMENTE");
                                }else if (precio_compra == ""){
                                    $('#precio_compra_controlador').focus();
                                    alert("Todos los campos se deben llenar OBLIGATORIAMENTE");
                                }else if (cantidad == ""){
                                    $('#cantidad').focus();
                                    alert("Todos los campos se deben llenar OBLIGATORIAMENTE");
                                }
                                else{
                                    var url = "../app/controllers/compras/actualizar.php";
                                    $.get(url,{id_compra:id_compra,id_producto:id_producto,nro_compra:nro_compra,fecha_compra:fecha_compra,
                                        id_proveedor:id_proveedor,comprobante:comprobante,id_usuario:id_usuario,
                                        precio_compra:precio_compra,cantidad:cantidad,stock_total:stock_total
                                    }, function (datos) {
                                    $('#respuesta_actualizar').html(datos);
                                    });
                                }
                                
                            });
                        </script>
                    </div>
        </div>
              </div>
               <div id="respuesta_actualizar"></div>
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

<script>
  $(function () {
    $("#example1").DataTable({
/* cambio de idiomas de datatable */
      "pageLength": 10,
          language: {
              "emptyTable": "No hay información",
              "decimal": "",
              "info": "Mostrando _START_ a _END_ de _TOTAL_ Productos",
              "infoEmpty": "Mostrando 0 a 0 de 0 Productos",
              "infoFiltered": "(Filtrado de _MAX_ total Productos)",
              "infoPostFix": "",
              "thousands": ",",
              "lengthMenu": "Mostrar _MENU_ Productos",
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
    }).buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');
  });



  $(function () {
    $("#example2").DataTable({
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
    }).buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');
  });
</script>