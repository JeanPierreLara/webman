<?php
  //activamos el almacenamiento en el buffer

  ob_start();
  session_start();
  $nombre_user=$_SESSION['nombres'];

  if(!isset($_SESSION['nombres'])){
   header("https://qubit.imbamanager.com/");
  }else{


  require 'header.php';



  //grafico de barras
  require_once '../modelos/Escritorio.php';
  $consulta=new Escritorio();


  $fecha_inicio=$_GET['date_ini'];
  $fecha_fin=$_GET['date_fin'];

  $hora_inicio=$_GET['hora_ini'];
  $hora_fin=$_GET['hora_fin'];

  $origen=$_GET['origen'];




  /// cantidad visitas

  $cant_visitas=$consulta->cantidad_visitas($fecha_inicio,$fecha_fin,$origen,$hora_inicio,$hora_fin);
  $nro_visitas = $cant_visitas['cantidad'];

 /// cantidad de contactos

  $cant_contactos=$consulta->cantidad_contactos($fecha_inicio,$fecha_fin);
  $nro_contactos = $cant_contactos['cantidad'];


  // grafico 1
  $visitas10=$consulta->visitas_fecha($fecha_inicio,$fecha_fin,$origen,$hora_inicio,$hora_fin);
  $fechasc='';
  $visitasc='';

  while($regfechac=$visitas10->fetch_object()){
    $fechasc=$fechasc.'"'.$regfechac->fecha.'",';
    $visitasc=$visitasc.'"'.$regfechac->visitas.'",';
  }

  $fechasc=substr($fechasc,0,-1);
  $visitasc=substr($visitasc,0,-1);



// grafico 2
  $paginas=$consulta->paginas_visitadas($fecha_inicio,$fecha_fin,$origen,$hora_inicio,$hora_fin);
  $paginac='';
  $cantidadc='';

      while($reg=$paginas->fetch_object()){
          $paginac=$paginac.'"'.$reg->pagina.'",';
          $cantidadc=$cantidadc.'"'.$reg->visitas.'",';
      }
      
      $paginac=substr($paginac,0,-1);
      $cantidadc=substr($cantidadc,0,-1);


  // grafico 3

    $paises=$consulta->paises_visitantes($fecha_inicio,$fecha_fin,$origen,$hora_inicio,$hora_fin);
    $paisesc='';
    $cantidad_paisesc='';

        while($reg=$paises->fetch_object()){
            $paisesc=$paisesc.'"'.$reg->pais.'",';
            $cantidad_paisesc=$cantidad_paisesc.'"'.$reg->cantidad.'",';
        }  


    // grafico 3

    $ciudades=$consulta->ciudades_visitantes($fecha_inicio,$fecha_fin,$origen,$hora_inicio,$hora_fin);
    $ciudadesc='';
    $cantidad_ciudadesc='';

        while($reg=$ciudades->fetch_object()){
            $ciudadesc=$ciudadesc.'"'.$reg->ciudad.'",';
            $cantidad_ciudadesc=$cantidad_ciudadesc.'"'.$reg->cantidad.'",';
        }  

 ?>

<!--Contenido-->
      <!-- Content Wrapper. Contains page content -->

      <style type="text/css">
        @media screen and (max-width: 767px){
          .table-responsive{
            height: auto !important;
          }
        }
      </style>

      <div class="content-wrapper">


            <div class="row">
              <div class="col-md-12">
                  <div class="box">
                    <div class="box-header with-border">
                          <h2 class="box-title">Dashboard </h2>
                        <div class="box-tools pull-right">
                        </div>
                    </div>
                    <!-- /.box-header -->
                    <!-- centro -->
                    <div class="panel-body table-responsive" style="height: 500px;">



                       <!-- fechas -->
                      <div class="row container">
                      
                        <div class="col-xl-2 col-lg-2 col-md-3 col-sm-3">
                          
                          <div class="form-group">
                            <label for="fecha_ini" class="col-2 col-form-label">Fecha Desde</label>
                            <div class="col-10">
                              <input class="form-control" type="date"  id="fecha_ini" value="<?php echo $fecha_inicio;?>">
                            </div>
                          </div>
                        </div>



                        <div class="col-xl-2 col-lg-2 col-md-3 col-sm-3">
                          
                          <div class="form-group">
                            <label for="fechaActual" class="col-2 col-form-label">Fecha Hasta</label>
                            <div class="col-10">
                              <input class="form-control" type="date"  id="fecha_fin" value="<?php echo $fecha_fin;?>">
                            </div>
                          </div>
                        </div>

                        <div class="col-xl-2 col-lg-2 col-md-3 col-sm-3">
                          
                          <div class="form-group">
                            <label for="fecha_ini" class="col-2 col-form-label">Hora Desde</label>
                            <div class="col-10">
                              <input class="form-control" type="time"  id="hora_ini" value="<?php echo $hora_inicio;?>">
                            </div>
                          </div>
                        </div>



                        <div class="col-xl-2 col-lg-2 col-md-3 col-sm-3">
                          
                          <div class="form-group">
                            <label for="fechaActual" class="col-2 col-form-label">Hora Hasta</label>
                            <div class="col-10">
                              <input class="form-control" type="time"  id="hora_fin" value="<?php echo $hora_fin;?>">
                            </div>
                          </div>
                        </div>

                        <div class="col-xl-2 col-lg-2 col-md-3 col-sm-3">
                          
                          <div class="form-group">
                            <label for="fechaActual" class="col-2 col-form-label">Origen</label>
                            <div class="col-10">
                              <input type="text" id="val_origen" value="<?php echo $origen;?>" hidden>
                              <select class="form-control" id="origen" name="origen">
                                <option value="">Todo</option>
                                <option value="fabc">Facebook</option>
                                <option value="in">Instagram</option>
                                <option value="you">Youtube</option>
                                <option value="tw">Twitter</option>
                                <option value="li">LinkedIn</option>
                              </select>
                            </div>
                          </div>
                        </div>


                       <div class="col-xl-2 col-lg-2 col-md-2 col-sm-2">
                          <div class="form-group">
                             <button class="btn btn-primary" type="button" id="aplicar_busqueda" style="margin-top:25px;">Aplicar</button>
                          </div>
                       </div>


                      </div>
                       <!-- fin fechas -->


                      <!-- card de cantidades -->
                      <div class="row">
                      
                        <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4">

                          <div class="small-box bg-aqua">
                            <div class="inner">
                              <h4 style="font-size:17px;">
                              <strong><?php echo $nro_visitas; ?></strong>
                              </h4>

                              <p>Visitas</p>

                            </div>

                            <a href="visitas.php" class="small-box-footer">ir visitas <i class="fa fa-arrow-circle-right"></i></a>
                          </div>
                        
                        </div>



                        <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4">

                          <div class="small-box bg-green">
                            <div class="inner">
                              <h4 style="font-size:17px;">
                              <strong><?php echo $nro_contactos; ?></strong>
                              </h4>

                              <p>Contactos</p>

                            </div>

                            <a href="contactos.php" class="small-box-footer">ir contactos <i class="fa fa-arrow-circle-right"></i></a>
                          </div>

                        </div>




                        <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4">

                        

                        </div>


                      
                      
                      </div>

                      <!-- fin card de cantidades -->





                      <div class="row">

                        <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4">
                           <div class="small-box bg-gray">

                                <div class="inner" style="border-bottom: 1px solid #f2f2f2;">
                              
                                 <p>Porcentaje de Interes:</p>
                                 <h4 style="font-size:17px;">
                                  <strong id="procentaje_interes">0.0 %</strong>
                                  </h4>
                               </div>


                               <div class="inner" style="border-bottom: 1px solid #f2f2f2;">
                              
                                <p>Porcentaje de Rebote:</p>
                                <h4 style="font-size:17px;">
                                <strong id="">0.0 %</strong>
                                </h4>
                              </div>


                              <div class="inner" style="border-bottom: 1px solid #f2f2f2;">
                              
                                <p>Porcentaje de Retorno:</p>
                                <h4 style="font-size:17px;">
                                <strong id="">0.0 %</strong>
                                </h4>
                            </div>



                            <div class="inner" style="border-bottom: 1px solid #f2f2f2;">
                              
                              <p>Numero de sesiones por usuario:</p>
                              <h4 style="font-size:17px;">
                              <strong id="">0.0 </strong>
                              </h4>
                          </div>


                          <div class="inner" style="border-bottom: 1px solid #f2f2f2;">
                              
                              <p>Interacción Media:</p>
                              <h4 style="font-size:17px;">
                              <strong id="">0.0 </strong>
                              </h4>
                          </div>



                           
                           </div>
                        </div>

                        <div class="panel-body">
                  
                            <div class="col-xl-8 col-lg-8 col-md-8 col-sm-8">
                                <div class="box box-primary">

                                  <div class="box-header with-border">
                                     Ultimas 10 visitas
                                  </div>


                                  <div class="box-body">
                                    <canvas id="visitas_fechas" width="400" heigth="300">
                                    </canvas>
                                  </div>

                                </div>
                            </div>


                        </div>

                      
                      
                      </div>



                      <div class="row">

                          <div class="panel-body">
                            
                              <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6">
                                  <div class="box box-primary">

                                    <div class="box-header with-border">
                                      Paginas mas visitadas
                                    </div>


                                    <div class="box-body">
                                      <canvas id="grafico2" width="400" heigth="1000">
                                      </canvas>
                                    </div>

                                  </div>
                              </div>


                            
                            <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6">
                                <div class="box box-primary">

                                  <div class="box-header with-border">
                                    Paises visitantes
                                  </div>


                                  <div class="box-body">
                                    <canvas id="grafico3" width="400" heigth="300">
                                    </canvas>
                                  </div>

                                </div>
                            </div>

                            


                         </div>

                      
                      </div>

                      <div class="row">

                        <div class="panel-body">
                          
                            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
                                <div class="box box-primary">

                                  <div class="box-header with-border">
                                    Ciudades con mas visitas
                                  </div>


                                  <div class="box-body">
                                    <canvas id="grafico4" width="400" heigth="1000">
                                    </canvas>
                                  </div>

                                </div>
                            </div>

                        </div>

                      </div>




                        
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
 <script type="text/javascript" src="scripts/escritorio.js">
 <script type="text/javascript" src="../public/js/Chart.bundle.min.js"></script>
 <script type="text/javascript" src="../public/js/Chart.min.js"></script>

 <script type="text/javascript">

  var ctx = document.getElementById('visitas_fechas').getContext('2d');
  var chart = new Chart(ctx, {
    // The type of chart we want to create
    type: 'line',

    // The data for our dataset
    data: {
        labels: [<?php  echo $fechasc; ?>],
        datasets: [{
            label: "utlimos 10 días",
            backgroundColor: [
                'rgb(125, 128, 198)',
               ],

          borderColor: [
            'rgb(100, 51, 99)'
          ],
            data: [<?php  echo  $visitasc; ?>],
        }]
    },

    // Configuration options go here
    options: {
      elements: {
            line: {
                tension: 0, // disables bezier curves
            }
        }
    }
});

 </script>



  <script type="text/javascript">

var ctx = document.getElementById('grafico2').getContext('2d');
var chart = new Chart(ctx, {
  // The type of chart we want to create
  type: 'pie',

  // The data for our dataset
  data: {
      labels: [<?php  echo $paginac; ?>],
      datasets: [{
          label: "dataset",
          backgroundColor: ['rgb(255, 99, 132)',
                'rgb(94, 105, 122)',
                'rgb(61, 199, 211)',
                'rgb(93, 188, 69)',
                'rgb(203, 216, 60)',
                'rgb(224, 110, 17)',
                'rgb(226, 31, 31)',
                'rgb(17, 46, 173)',
                'rgb(51, 51, 99)'],

          borderColor: ['rgb(66, 134, 244)',
            'rgb(94, 105, 122)',
            'rgb(61, 199, 211)',
            'rgb(93, 188, 69)',
            'rgb(203, 216, 60)',
            'rgb(224, 110, 17)',
            'rgb(226, 31, 31)',
            'rgb(17, 46, 173)'
            ,'rgb(51, 51, 99)'],

          data: [<?php  echo  $cantidadc; ?>],
      }]
  },

  // Configuration options go here
  options: {}
});

</script>



 <script type="text/javascript">

var ctx = document.getElementById('grafico3').getContext('2d');
var chart = new Chart(ctx, {
  // The type of chart we want to create
  type: 'horizontalBar',

// The data for our dataset
data: {
    labels: [<?php  echo $paisesc; ?>],
    datasets: [{
        label: "paises visitantes",
        backgroundColor: ['rgb(255, 99, 132)',
            'rgb(94, 105, 122)',
            'rgb(61, 199, 211)',
            'rgb(93, 188, 69)',
            'rgb(203, 216, 60)',
            'rgb(224, 110, 17)',
            'rgb(226, 31, 31)',
            'rgb(17, 46, 173)',
            'rgb(51, 51, 99)',
            'rgb(100, 51, 99)'],

      borderColor: ['rgb(66, 134, 244)',
        'rgb(94, 105, 122)',
        'rgb(61, 199, 211)',
        'rgb(93, 188, 69)',
        'rgb(203, 216, 60)',
        'rgb(224, 110, 17)',
        'rgb(226, 31, 31)',
        'rgb(17, 46, 173)'
        ,'rgb(51, 51, 99)',
        'rgb(100, 51, 99)'],
        data: [<?php  echo  $cantidad_paisesc; ?>],
    }]
},

// Configuration options go here
options: {}
});

</script>


 <script type="text/javascript">

var ctx = document.getElementById('grafico4').getContext('2d');
var chart = new Chart(ctx, {
  // The type of chart we want to create
  type: 'bar',

  // The data for our dataset
  data: {
      labels: [<?php  echo $ciudadesc; ?>],
      datasets: [{
          label: "Ciudades con mayor visitas",
          backgroundColor: [
            'rgb(255, 99, 132)',
            'rgb(94, 105, 122)',
            'rgb(61, 199, 211)',
            'rgb(93, 188, 69)',
            'rgb(203, 216, 60)',
            'rgb(224, 110, 17)',
            'rgb(226, 31, 31)',
            'rgb(17, 46, 173)',
            'rgb(51, 51, 99)',
            'rgb(100, 51, 99)'
             ],

        borderColor: [
            'rgb(255, 99, 132)',
            'rgb(94, 105, 122)',
            'rgb(61, 199, 211)',
            'rgb(93, 188, 69)',
            'rgb(203, 216, 60)',
            'rgb(224, 110, 17)',
            'rgb(226, 31, 31)',
            'rgb(17, 46, 173)',
            'rgb(51, 51, 99)',
            'rgb(100, 51, 99)'
        ],
          data: [<?php  echo  $cantidad_ciudadesc; ?>],
      }]
  },

  // Configuration options go here
  options: {
    elements: {
          line: {
              tension: 0, // disables bezier curves
          }
      }
  }
});

</script>


<?php
  }
  ob_end_flush();
?>