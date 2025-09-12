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
                              <h1 class="box-title">Páginas <button style="margin-left: 7px;" class="btn btn-primary" onclick="mostrarform(true)"><i class="fa fa-plus-circle"></i> Agregar</button></h1>
                            <div class="box-tools pull-right">
                            </div>
                        </div>
                        <!-- /.box-header -->
                        <!-- centro -->
                        <div class="panel-body table-responsive" style="height: auto;" id="listado_noticias">
                            <table id="tbllistado_noticias" style="width: 100%;" class="table table-striped table-bordered table-condensed table-hover">
                                    <thead>
                                        <th style="width:90px;">Opción</th>
                                        <th>Categoria</th>
                                        <th>Título</th>
                                        <th>Resumen</th>                           
                                    </thead>
                                    <tbody>

                                    </tbody>

                                    <tfoot>
                                        <th>Opción</th>
                                        <th>Categoria</th>
                                        <th>Tipo</th>
                                        <th>Resumen</th>                                                  
                                    </tfoot>
                                </table>
                        </div>

                        <div class="panel-body" style="height: auto;" id="formularioregistros">
                            <form name="formulario" id="formulario" method="POST">
                                 
                                 <input type="hidden" class="form-control" name="idnoticia" id="idnoticia">
                                 
                                 <div class="form-group col-lg-8 col-md-8 col-sm-8 col-xs-12">
                                   <label>Título:</label>
                                   <input type="text" class="form-control" name="titulo" id="titulo" maxlength="100" required>
                                 </div>

                                 <div class="form-group col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                   <label>Ítem de navegación:</label>
                                   <select class="form-control" id="tipo" name="tipo" required>
                                    <option value="">Selecciona ítem</option>
                                    <!-- opciones se llenarán dinámicamente desde la tabla category -->
                                   </select>
                                 </div>

                                 <div class="form-group col-lg-8 col-md-8 col-sm-8 col-xs-12">
                                   <label>Imagen Portada(URL):</label>
                                   <input type="text" class="form-control" name="headImageUrl" id="headImageUrl" maxlength="80" required>
                                 </div>

                                 <div id="containerEventDate" class="form-group col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                   <label>Fecha de Evento:</label>
                                   <input type="date" class="form-control" name="date" id="date" required>
                                 </div>

                                 <div class="form-group col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                   <label>Resumen:</label>
                                   <textarea type="text" class="form-control" name="resumen" id="resumen" minlength="50" maxlength="150" required></textarea>
                                 </div>

                                 <div class="form-group col-lg-12 col-md-12 col-sm-12 col-xs-12">                                                                  
                                    <div id="editor" style="height: 300px; background:#fff;"></div>
                                    <textarea id="contenido" name="contenido" hidden></textarea>                                                                      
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

<!-- Quill -->
<link href="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.snow.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.js"></script>

<script src="../env.js"></script>
<script type="text/javascript" src="scripts/noticias.js"></script>

<?php
  }
  ob_end_flush();
?>