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
                          <h2 class="box-title">Visitas </h2>
                        <div class="box-tools pull-right">
                        </div>
                    </div>
                    <!-- /.box-header -->
                    <!-- centro -->
                    <div class="panel-body table-responsive" style="height: 500px;" id="listadoregistros">
                        <table id="tblistadoVisitas" class="table table-striped table-bordered table-condensed table-hover">
                          <thead>
                            <th>pagina</th>
                            <th>fecha</th>
                            <th>hora</th>
                            <th>ip</th>
                            <th>pais</th>
                            <th>ciudad</th>
                            <th>zona horaria</th>
                            <th>origen</th>
                    

                          </thead>
                          <tbody>

                          </tbody>

                          <tfoot>
                            <th>pagina</th>
                            <th>fecha</th>
                            <th>hora</th>
                            <th>ip</th>
                            <th>pais</th>
                            <th>ciudad</th>
                            <th>zona horaria</th>
                            <th>origen</th>

                          </tfoot>
                        </table>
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
 <script type="text/javascript" src="scripts/admin.js">

 </script>


<?php
  }
  ob_end_flush();
?>