<?php

  //activamos el almacenamiento en el buffer

  ob_start();
  session_start();
  $nombre_user=$_SESSION['nombres'];

  if(!isset($_SESSION['nombres'])){
    header("https://municipalidad-ongon.imbamanager.com");
  }else{


  require 'header.php';

?>

      <!--Contenido-->
          <div class="content-wrapper">

            <!-- Main content -->
            <section class="content">
                <div class="row">
                  <div class="col-md-12">
                      <div class="box">
                        <div class="box-header with-border">
                              <h1 class="box-title">Gestion de Usuarios <button style="margin-left: 7px;" class="btn btn-primary" onclick="mostrarform(true)"><i class="fa fa-plus-circle"></i> Agregar</button></h1>
                            <div class="box-tools pull-right">
                            </div>
                        </div>
                        <!-- /.box-header -->
                        <!-- centro -->
                        <div class="panel-body table-responsive" style="height: 450px;width:100%;" id="listado_usuarios">
                            <table id="tbllistado_usuarios" class="table table-striped table-bordered table-condensed table-hover" style="width:100%;">
                                <thead>
                                    <th style="width:150px;">Opción</th>
                                    <th>UserName</th>
                                    <th>Nombres</th>
                                    <th>Apellidos</th>
                                    <th>Correo</th>                          
                                </thead>
                                <tbody>
                                </tbody>
                                <tfoot>
                                    <th>Opción</th>
                                    <th>UserName</th>
                                    <th>Nombres</th>
                                    <th>Apellidos</th>
                                    <th>Correo</th>    
                                </tfoot>
                            </table>
                        </div>

                        <div class="panel-body" style="height: 450px;width:100%;" id="formularioregistros">
                           <form name="formulario" id="formulario" method="POST" style="width:100%;">
                                 <div class="form-group col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                   <label>UserName:</label>
                                   <input type="text" class="form-control" name="codigo" id="codigo" maxlength="15" placeholder="codigo" required>
                                   <input type="hidden" class="form-control" name="idusuario" id="idusuario">
                                 </div>

                                 <div class="form-group col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                   <label>Nombres:</label>
                                   <input type="text" class="form-control" name="nombres" id="nombres" maxlength="45" placeholder="nombres" required>
                                 </div>


                                 <div class="form-group col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                   <label>Apellidos:</label>
                                   <input type="text" class="form-control" name="apellidos" id="apellidos" maxlength="45" placeholder="apellidos" required>
                                 </div>


                                 <div class="form-group col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                   <label>Correo:</label>
                                   <input type="text" class="form-control" name="correo" id="correo" maxlength="50" placeholder="correo" required>
                                 </div>

                                 <div class="form-group col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                   <label>Contraseña:</label>
                                   <input type="password" class="form-control" name="pass" id="pass" maxlength="15" placeholder="contraseña" required>
                                 </div>

                                 <div class="form-group col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                 <button class="btn btn-danger" onclick="cancelarform()" type="button"><i class="fa fa-arrow-circle-left"></i> Cancelar</button>
                                   <button class="btn btn-primary" type="submit" id="btnGuardar"><i class="fa fa-save"></i> Guardar</button>
                                 </div>
                               </form>
                       </div>

                        <!--Fin centro -->
                      </div><!-- /.box -->
                  </div><!-- /.col -->
              </div><!-- /.row -->
          </section><!-- /.content -->

        </div><!-- /.content-wrapper -->
      <!--Fin-Contenido-->




<?php
  require 'footer.php'  
?>
<script type="text/javascript" src="scripts/usuarios.js"></script>



<?php
  }
  ob_end_flush();
?>