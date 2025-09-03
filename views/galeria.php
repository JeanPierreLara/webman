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
      <!-- Content Wrapper. Contains page content -->
      <div class="content-wrapper">


            <div class="row">
              <div class="col-md-12">
                  <div class="box">
                      <div class="box-header with-border">
                          <h2 class="box-title">Galería de Imagenes <button style="margin-left: 7px;" class="btn btn-primary" onclick="mostrarform(true)"><i class="fa fa-plus-circle"></i> Agregar</button></h2>
                          <div class="box-tools pull-right"></div>
                      </div>
                      <!-- /.box-header -->
                      <!-- centro -->
                      <div class="panel-body table-responsive" style="height: auto;" id="galleryImagesList">
                          <div class="row" id="galleryContainer">
                            
                          </div>
                      </div>

                      <div class="panel-body" style="height: 450px;width:100%;" id="formularioregistros">
                          <form name="formulario" id="formulario" method="POST" style="width:100%;">
                                
                                  <div class="form-group col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                    <label>Nombre del archivo:</label>
                                    <input type="text" class="form-control" name="fileName" id="fileName" maxlength="15" placeholder="Nombre del archivo">
                                  </div>

                                  <div class="form-group col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                    <label>Subir Archivo:</label>
                                    <div class="custom-file">
                                      <input type="file" class="custom-file-input" id="file" name="file" accept="image/png, image/jpg, image/jpeg">
                                      <label class="custom-file-label" for="inputGroupFile02" aria-describedby="inputGroupFileAddon02">Elegir archivo</label>
                                    </div>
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
 <script type="text/javascript" src="scripts/galeria.js">

 </script>



<?php
  }
  ob_end_flush();
?>