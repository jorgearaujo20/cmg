<!DOCTYPE html>



<html lang="pt-br">







<head>



    <meta charset="UTF-8">



    <meta content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no" name="viewport">



    <title>GESTÃO DIRSEG</title>



    <!-- General CSS Files -->



    <link rel="stylesheet" href="../assets/css/app.min.css">



    <!-- Template CSS -->



    <link rel="stylesheet" href="../assets/css/style.css">



    <link rel="stylesheet" href="../assets/css/components.css">



    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />



    <!-- Custom style CSS -->



    <link rel="stylesheet" href="../assets/css/custom.css">



    <link rel="stylesheet" href="../assets/css/loading.css">



    <!-- <link rel="stylesheet" href="assets/css/mapAutoComplete.css"> -->



    <link rel='shortcut icon' type='image/x-icon' href='assets/img/distintivo.jpg' />



    <script src="../assets/vendors/jquery/jquery.min.js"></script>



    <script src="../assets/vendors/sweetalert2/sweetalert2.all.min.js"></script>



    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>



    <script src="https://polyfill.io/v3/polyfill.min.js?features=default"></script>



    <script type="module" src="../app/dirseg/home/map.js"></script>

    <script type="module" src="../app/dirseg/cidade/map.js"></script> 



    <style>



        #map {

            width: 100%;

            height: 450px;

            margin-bottom: 10px;

        }

        

    </style>



</head>







<body>



    <div class="loader"></div>



    <div id="app">



        <div class="main-wrapper main-wrapper-1">



            <div class="navbar-bg"></div>



            <!-- Navibar -->



            <nav class="navbar navbar-expand-lg main-navbar sticky">



                <div class="form-inline mr-auto">



                    <ul class="navbar-nav mr-3">



                        <li><a href="#" data-toggle="sidebar" class="nav-link nav-link-lg



									collapse-btn"> <i data-feather="align-justify"></i></a></li>



                        <li><a href="#" class="nav-link nav-link-lg fullscreen-btn">



                                <i data-feather="maximize"></i>



                            </a></li>



                        <li>



                        </li>



                    </ul>



                </div>



                <ul class="navbar-nav navbar-right">



                    <li class="dropdown dropdown-list-toggle"><a href="#" data-toggle="dropdown" class="nav-link nav-link-lg message-toggle"><i data-feather="mail"></i>



                        </a>



                        <div class="dropdown-menu dropdown-list dropdown-menu-right pullDown">







                        </div>



                    </li>



                    <li class="dropdown dropdown-list-toggle"><a href="#" data-toggle="dropdown" class="nav-link notification-toggle nav-link-lg"><i data-feather="bell" class="bell"></i>



                        </a>



                        <div class="dropdown-menu dropdown-list dropdown-menu-right pullDown">







                        </div>



                    </li>



                    <li class="dropdown"><a href="#" data-toggle="dropdown" class="nav-link dropdown-toggle nav-link-lg nav-link-user"> <img alt="image" src="assets/img/user.png" class="user-img-radious-style"> <span class="d-sm-none d-lg-inline-block"></span></a>



                        <div class="dropdown-menu dropdown-menu-right pullDown">



                            <div class="dropdown-title">Hello Sarah Smith</div>



                            <div class="dropdown-divider"></div>



                            <a href="#" class="dropdown-item has-icon text-danger"> <i class="fas fa-sign-out-alt"></i>



                                Sair



                            </a>



                        </div>



                    </li>



                </ul>



            </nav>



            <!-- FIM navbar -->







            <div class="main-sidebar sidebar-style-2">



                <aside id="sidebar-wrapper">



                    <div class="sidebar-brand">



                        <a href="/gestor"> <img alt="image" src="assets/img/brasao.jpg" class="header-logo" /> <span class="logo-name">CMG</span>



                        </a>



                    </div>



                    <ul class="sidebar-menu">



                        <li class="menu-header">PAINEL SEGURANÇA</li>



                        <li class="dropdown active">



                            <a href="dirseg.php?link=1" class="nav-link"><i data-feather="monitor"></i><span>PRINCIPAL</span></a>



                        </li>



                        <li class="dropdown">



                            <a href="#" class="menu-toggle nav-link has-dropdown"><i data-feather="database"></i><span>MENU</span></a>



                            <ul class="dropdown-menu">

                                

                                <!-- <li><a class="nav-link" href="dirseg.php?link=4">HOSPEDAGEM</a></li> -->

                                <li><a class="nav-link" href="dirseg.php?link=3">CIDADES</a></li>

                                <li><a class="nav-link" href="dirseg.php?link=2">EFETIVOS</a></li>

                                <li><a class="nav-link" href="dirseg.php?link=5">PERMUTAS</a></li>



                            </ul>



                        </li>



                        <li class="dropdown">



                            <a href="#" class="menu-toggle nav-link has-dropdown"><i data-feather="command"></i><span>RELATÓRIO</span></a>



                            <ul class="dropdown-menu">







                            </ul>



                        </li>



                        <li class="dropdown">



                            <a href="#" class="nav-link has-dropdown btn-sair"><i data-feather="log-out"></i><span>SAIR</span></a>



                        </li>



                    </ul>



                </aside>



            </div>



            <!-- Main Content -->



            <div class="main-content">