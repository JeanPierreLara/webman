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
                      <h2 class="box-title">
                        Recursos
                        <button style="margin-left:7px;" class="btn btn-primary" onclick="mostrarform(true)">
                          <i class="fa fa-plus-circle"></i> Agregar
                        </button>
                      </h2>
                    </div>

                    <!-- Tabs -->
                    <ul class="nav nav-tabs" role="tablist" style="margin:0 15px;">
                      <li class="active"><a href="#tab-images" role="tab" data-toggle="tab">Imágenes</a></li>
                      <li><a href="#tab-videos" role="tab" data-toggle="tab">Videos</a></li>
                    </ul>

                    <!-- Listado -->
                    <div class="tab-content">
                      <div class="tab-pane active" id="tab-images">
                        <div class="panel-body table-responsive" id="galleryImagesList">
                          <div class="row" id="galleryImagesContainer"></div>
                        </div>
                      </div>

                      <div class="tab-pane" id="tab-videos">
                        <div class="panel-body table-responsive" id="galleryVideosList">
                          <div class="row" id="galleryVideosContainer"></div>
                        </div>
                      </div>
                    </div>

                    <!-- Formulario -->
                    <div class="panel-body" style="height:auto;width:100%;" id="formularioregistros">
                      <form name="formulario" id="formulario" method="POST" enctype="multipart/form-data" style="width:100%;">
                        <div class="form-group col-lg-6 col-md-6 col-sm-6">
                          <label>Tipo de recurso:</label><br>
                          <label class="radio-inline">
                            <input type="radio" name="type" value="image" checked onchange="toggleFields()"> Imagen
                          </label>
                          <label class="radio-inline" style="margin-left:15px;">
                            <input type="radio" name="type" value="video" onchange="toggleFields()"> Video
                          </label>
                        </div>

                        <div class="form-group col-lg-6 col-md-6 col-sm-6">
                          <label>Nombre del archivo:</label>
                          <input type="text" class="form-control" name="fileName" id="fileName" maxlength="50" placeholder="Nombre sin extensión">
                        </div>

                        <!-- Campo archivo imágenes -->
                        <div class="form-group col-lg-6 col-md-6 col-sm-6" id="field-image">
                          <label>Subir imagen:</label>
                          <input type="file" class="form-control" id="file_image" name="file" accept="image/png,image/jpeg,image/jpg">
                        </div>

                        <!-- Campo archivo videos -->
                        <div class="form-group col-lg-6 col-md-6 col-sm-6" id="field-video" style="display:none;">
                          <label>Subir video (máx. 10MB):</label>
                          <input type="file" class="form-control" id="file_video" name="file" accept="video/mp4,video/webm,video/ogg">
                          <input type="hidden" id="thumbData" name="thumbData"> <!-- base64 de miniatura -->
                        </div>

                        <!-- Preview -->
                        <div class="form-group col-lg-12">
                          <div id="previewArea" style="display:none;">
                            <img id="imgPreview" style="display:none;max-width:280px;border:1px solid #e0e0e0;border-radius:6px;object-fit:cover;">
                            <video id="videoPreview" controls style="display:none;max-width:320px;border:1px solid #e0e0e0;border-radius:6px;"></video>
                            <canvas id="thumbCanvas" width="320" height="180" style="display:none;"></canvas>
                            <p id="previewInfo" style="margin-top:8px;color:#666;"></p>
                          </div>
                        </div>

                        <div class="form-group col-lg-12">
                          <button class="btn btn-danger" onclick="cancelarform()" type="button"><i class="fa fa-arrow-circle-left"></i> Cancelar</button>
                          <button class="btn btn-primary" type="submit" id="btnGuardar"><i class="fa fa-save"></i> Guardar</button>
                        </div>
                      </form>
                    </div>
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