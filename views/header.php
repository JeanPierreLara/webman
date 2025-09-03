
<?php
$userName=$_SESSION['nombres'];
$userId = $_SESSION['userId'];
?>


<!DOCTYPE html>
<!--
This is a starter template page. Use this page to start your new project from
scratch. This page gets rid of all links and provides the needed markup only.
-->
<html>
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>Qubit</title>
  <!-- Tell the browser to be responsive to screen width -->
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
  <link rel="stylesheet" href="../bower_components/bootstrap/dist/css/bootstrap.min.css">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="../bower_components/font-awesome/css/font-awesome.min.css">
  <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.6.1/css/all.css">
  <!-- Ionicons -->
  <link rel="stylesheet" href="../bower_components/Ionicons/css/ionicons.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="../dist/css/AdminLTE.min.css">
  <!-- daterange picker -->
  <link rel="stylesheet" href="../../bower_components/bootstrap-daterangepicker/daterangepicker.css">
  <!-- AdminLTE Skins. We have chosen the skin-blue for this starter
        page. However, you can choose any other skin. Make sure you
        apply the skin class to the body tag so the changes take effect. -->
  <link rel="stylesheet" href="../dist/css/skins/skin-blue.min.css">

  

  <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
  <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
  <!--[if lt IE 9]>
  <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
  <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
  <![endif]-->


  <!-- DATATABLES -->
    <link rel="stylesheet" type="text/css" href="../public/datatables/jquery.dataTables.min.css">
    <link href="../public/datatables/buttons.dataTables.min.css" rel="stylesheet"/>
    <link href="../public/datatables/responsive.dataTables.min.css" rel="stylesheet"/>

    <link href="css/estilos.css" rel="stylesheet"/>

  <!-- Google Font -->
  <link rel="stylesheet"
        href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700,300italic,400italic,600italic">
</head>


<body class="hold-transition skin-blue sidebar-mini">

  <!-- Main Header -->
  <header class="main-header">

    <!-- Logo -->
    <a href="https://qubit.imbamanager.com/" class="logo" style="background-color:#ffffff !important;height:60px;">
      <!-- mini logo for sidebar mini 50x50 pixels -->
      <span class="logo-mini"><b>QB</b>Qubit</span>
      <!-- logo for regular state and mobile devices -->
      <span class="logo-lg">
      <img src="../assets/icon/logo.png" style="height:60px;">
      <!--<b>Gerka</b>Sys-->
      </span>
    </a>

    <!-- Header Navbar -->
    <nav class="navbar navbar-static-top" role="navigation" style="background-color:#52a2d6 !important;height:60px;" >
      <!-- Sidebar toggle button-->
      <a href="#" class="sidebar-toggle" data-toggle="push-menu" role="button">
        <span class="sr-only">Toggle navigation</span>
      </a>
      <!-- Navbar Right Menu -->
      <div class="navbar-custom-menu" style="margin-top:3px !important;">
        <ul class="nav navbar-nav">
          <!-- User Account: style can be found in dropdown.less -->
          <li class="dropdown user user-menu">
            <div class="dropdown-toggle" style="margin-top:15px;margin-right:20px;">
              <img src="../dist/img/user2-160x160.jpg" class="user-image" alt="User Image" style="margin-top:0px !important;">
              <span class="hidden-xs" style="color:#fff !important;"><?php echo strtoupper($userName);?></span>
              <a href="../API-REST/controller/usuario.php?op=salir" class="btn-danger" style="margin-left:10px;border-radius:6px;padding:7px;">Cerrar Sesión</a>
            </div>
        
          </li>
          <!-- Control Sidebar Toggle Button -->
   
        </ul>
      </div>
    </nav>
  </header>
  <!-- Left side column. contains the logo and sidebar -->
 

  <aside class="main-sidebar" style="margin-top:20px;background-color:#05487c;">

    <!-- sidebar: style can be found in sidebar.less -->
    <section class="sidebar">

      <!-- Sidebar user panel (optional) -->
      <div class="user-panel">
        <div class="pull-left image">
          <img src="../dist/img/user2-160x160.jpg" id="imagen_aside" class="img-circle" >
        </div>
        <div class="pull-left info">
          <p id="nombre_completo_aside">Usuario Conectado</p>
          <!-- Status -->
          <a href="#"><i class="fa fa-circle text-success"></i> <?php echo strtoupper($userName);?></a>
          <input type="hidden" id="id_user_system" value="<?php echo $userId;?>">
          <input type="hidden" id="fecha_servidor" value="<?php echo strftime("%Y-%m-%d");?>">
        </div>
      </div>



      <!-- Sidebar Menu -->
      <ul class="sidebar-menu" data-widget="tree">
      <li class="header" style="background-color:#033861 !important;">Menu</li>
        <!-- Optionally, you can add icons to the links -->
   
       


        <!-- gestion de rrss -->

        
            <li><a href="escritorio.php?date_ini=2019-03-22&date_fin=<?php echo strftime( "%Y-%m-%d", time() );?>&origen=&hora_ini=00:00&hora_fin=23:59"><i style="margin-right: 5px;" class="far fa-circle"></i><span> Dashboard</span></a></li>
            <li><a href="visitas.php"><i style="margin-right: 5px;" class="far fa-circle"></i><span> Visitas</span></a></li>
            <li><a href="contactos.php"><i style="margin-right: 5px;" class="far fa-circle"></i><span> Contactos</span></a></li>
            <li><a href="galeria.php"><i style="margin-right: 5px;" class="far fa-circle"></i><span> Galería</span></a></li>
            <li><a href="usuarios.php"><i style="margin-right: 5px;" class="far fa-circle"></i><span> Usuarios</span></a></li>
            <li><a href="noticias.php"><i style="margin-right: 5px;" class="far fa-circle"></i><span> Noticias y Eventos</span></a></li>



        <!--<li><a href="#"><span>Ayuda <small class="label pull-right bg-red">pdf</small></span></a></li>-->
        

      </ul>
      <!-- /.sidebar-menu -->





    </section>
    <!-- /.sidebar -->
  </aside>