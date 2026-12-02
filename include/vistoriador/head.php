<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no" name="viewport">
    <title>VISTORIADOR</title>
    <!-- General CSS Files -->
    <link rel="stylesheet" href="../assets/css/app.min.css">
    <!-- Template CSS -->
    <link rel="stylesheet" href="../assets/bundles/lightgallery/dist/css/lightgallery.css">
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/components.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"/>
    <!-- Custom style CSS -->
    <link rel="stylesheet" href="../assets/css/custom.css">
    <link rel="stylesheet" href="../assets/css/loading.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/lightgallery/2.7.2/css/lightgallery-bundle.min.css">
    <!-- <link rel="stylesheet" href="assets/css/mapAutoComplete.css"> -->
    <link rel='shortcut icon' type='image/x-icon' href='assets/img/distintivo.jpg' />
    <script src="../assets/vendors/jquery/jquery.min.js"></script>
    <script src="../assets/vendors/sweetalert2/sweetalert2.all.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>     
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
            </nav>
            <!-- FIM navbar -->
            <div class="main-sidebar sidebar-style-2">
                <aside id="sidebar-wrapper">
                    <div class="sidebar-brand">
                        <a href="vistoriador.php"> <img alt="image" src="assets/img/brasao.jpg" class="header-logo" /> <span class="logo-name">CMG</span>
                        </a>
                    </div>
                    <ul class="sidebar-menu">
                        <li class="menu-header">PAINEL VISTORIADOR</li>
                        <li class="dropdown active">
                            <a href="vistoriador.php" class="nav-link"><i data-feather="monitor"></i><span>PRINCIPAL</span></a>
                        </li>
                        <li class="dropdown">
                            <a href="vistoriador.php?link=2" class="nav-link"><i data-feather="check-square"></i><span>CHECKLIST</span></a>
                        </li>
                        <li class="dropdown">
                            <a href="vistoriador.php?link=3" class="nav-link"><i data-feather="command"></i><span>O.S</span></a>
                        </li>
                        <li class="dropdown">
                            <a href="vistoriador.php?link=4" class="nav-link"><i data-feather="droplet"></i><span>CHECKIN LAVAGENS</span></a>
                        </li>
                        <li class="dropdown">
                            <a href="#" class="nav-link has-dropdown btn-sair"><i data-feather="log-out"></i><span>SAIR</span></a>
                        </li>
                    </ul>
                </aside>
            </div>
            <!-- Main Content -->
            <div class="main-content">