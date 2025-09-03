<?php

  //activamos el almacenamiento en el buffer

  ob_start();
  session_start();

  if(!isset($_SESSION['nombres'])){
    header("https://municipalidad-ongon.imbamanager.com");
  }else{

  require 'header.php';

?>
<!--Contenido-->
      <!-- Content Wrapper. Contains page content -->
      <div class="content-wrapper">


            <div class="row">
              <div class="col-md-12">
                  <div class="box">
                    <div class="box-header with-border">
                          <h2 class="box-title">Contactos </h2>
                        <div class="box-tools pull-right">
                        </div>
                    </div>
                    <!-- /.box-header -->
                    <!-- centro -->
                    <div class="panel-body table-responsive" style="height: 500px;" id="listadoContactos">
                        <div class="row" style="margin-bottom:20px;margin-left:0px;">
                          <button class="btn btn-primary" onclick="mostrarform(true)">Subir LEADS RRSS</button>
                        </div>

                        <table id="tblistadoContactos" class="table table-striped table-bordered table-condensed table-hover">
                          <thead>
                            <th>Nombres</th>
                            <th>Correo</th>
                            <th>Teléfono</th>
                            <th>Fecha Registro</th>
                            <th>Observación</th>
                    

                          </thead>
                          <tbody>

                          </tbody>

                        </table>
                    </div>

                    <div class="panel-body" style="height: 450px;" id="formularioregistros">
                           <form name="formulario" id="formulario" method="POST">
                                 <div class="form-group col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                   <label>Archivo xlsx</label>
                                   <br>
                                   <label>Columnas:fecha,correo,nombres,teléfono</label>
                                   <input class="form-control" type="file" name="archivoexcel" id="archivoexcel" />
                                 </div>

                                  <div class="form-group col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                    <label>Visualización en formato JSON:</label>
                                    <pre id="json" style="height:200px;overflow: scroll;"></pre>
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


    </div><!-- /.content-wrapper -->
  <!--Fin-Contenido-->

<?php
  require 'footer.php'
 ?>




  <!-- Librería Sheet JS y archivo de configuracion app.js -->
  <script src="../bower_components/excel_to_json/xlsx.full.min.js"></script>

      
 <script type="text/javascript" src="scripts/contactos.js">

 </script>

<?php
  }
  ob_end_flush();
?>