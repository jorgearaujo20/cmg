<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no" name="viewport">
    <title>GESTÃO CHEFE OPERAÇÕES</title>
    <!-- General CSS Files -->
    <link rel="stylesheet" href="../assets/css/app.min.css"> <!-- Template CSS -->
    <link rel="stylesheet" href="assets/bundles/summernote/summernote-bs4.css">
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/components.css">
    <link rel="stylesheet" href="../assets/bundles/izitoast/css/iziToast.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />
    <!-- Custom style CSS -->
    <link rel="stylesheet" href="../assets/css/custom.css">
    <link rel="stylesheet" href="../assets/css/loading.css">
    <!-- <link rel="stylesheet" href="assets/css/mapAutoComplete.css"> -->
    <link rel='shortcut icon' type='image/x-icon' href='assets/img/distintivo.jpg' />
    <script src="../assets/vendors/jquery/jquery.min.js"></script>
    <script src="../assets/vendors/sweetalert2/sweetalert2.all.min.js"></script>
    <script src="../assets/bundles/izitoast/js/iziToast.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
    <style>
        .cmg-user-chip {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 5px 16px 5px 5px;
            background: rgba(17, 17, 17, .88);
            border: 1px solid rgba(255, 255, 255, .12);
            border-left: 3px solid #c8a24a;
            border-radius: 999px;
            box-shadow: 0 4px 14px rgba(0, 0, 0, .25);
            backdrop-filter: blur(4px);
            line-height: 1.15;
            max-width: 360px;
        }
        .cmg-user-chip__avatar {
            flex: 0 0 34px;
            width: 34px;
            height: 34px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #b71c1c, #7f0000);
            color: #fff;
            font-weight: 700;
            font-size: 13px;
            letter-spacing: .5px;
            border: 2px solid #c8a24a;
        }
        .cmg-user-chip__text {
            display: flex;
            flex-direction: column;
            min-width: 0;
        }
        .cmg-user-chip__label {
            font-size: 10px;
            font-weight: 600;
            letter-spacing: 1px;
            text-transform: uppercase;
            color: #c8a24a;
        }
        .cmg-user-chip__name {
            font-size: 14px;
            font-weight: 700;
            color: #fff;
            text-transform: uppercase;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        @media (max-width: 575.98px) {
            .cmg-user-chip { padding-right: 5px; }
            .cmg-user-chip__text { display: none; }
        }
        .main-footer.cmg-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            padding-top: 12px;
            padding-bottom: 12px;
            padding-right: 24px;
            margin-top: 24px;
            text-transform: none;
            font-weight: 400;
            background: #111;
            border-top: 3px solid #c8a24a;
            color: rgba(255, 255, 255, .75);
            box-shadow: 0 -4px 14px rgba(0, 0, 0, .15);
        }
        .cmg-footer__left {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .cmg-footer__logo {
            width: 38px;
            height: 38px;
            object-fit: contain;
        }
        .cmg-footer__text {
            display: flex;
            flex-direction: column;
            line-height: 1.2;
        }
        .cmg-footer__title {
            font-size: 13px;
            font-weight: 700;
            letter-spacing: .5px;
            text-transform: uppercase;
            color: #fff;
        }
        .cmg-footer__sub {
            font-size: 11px;
            letter-spacing: 1px;
            text-transform: uppercase;
            color: #c8a24a;
        }
        .cmg-footer__right {
            display: flex;
            align-items: center;
            gap: 14px;
            font-size: 12px;
        }
        .cmg-footer__badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 3px 10px;
            border-radius: 999px;
            background: rgba(183, 28, 28, .2);
            border: 1px solid rgba(183, 28, 28, .6);
            color: #ff8a80;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 10px;
            letter-spacing: 1px;
        }
        @media (max-width: 575.98px) {
            .main-footer.cmg-footer { justify-content: center; text-align: center; }
        }
    </style>
</head>

<body>
    <div class="loader"></div>
    <div id="app">
        <div class="main-wrapper main-wrapper-1 backgroud-fundo-in">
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
                    <div class="cmg-user-chip" title="Usuário conectado">
                        <span class="cmg-user-chip__avatar" id="iniciais-usuario"><i class="fas fa-user"></i></span>
                        <span class="cmg-user-chip__text">
                            <span class="cmg-user-chip__label">Usuário conectado</span>
                            <span class="cmg-user-chip__name" id="nome-usuario">Carregando…</span>
                        </span>
                    </div>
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
                        <!-- <div class="dropdown-menu dropdown-menu-right pullDown">
                            <div class="dropdown-title">Hello Sarah Smith</div>
                            <div class="dropdown-divider"></div>
                            <a href="#" class="dropdown-item has-icon text-danger"> <i class="fas fa-sign-out-alt"></i>
                                Sair
                            </a>
                        </div> -->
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
                        <li class="menu-header">PAINEL CHEFE OPERAÇÕES</li>
                        <li class="dropdown active">
                            <a href="despachante.php?link=1" class="nav-link"><i data-feather="monitor"></i><span>PRINCIPAL</span></a>
                        </li>
                        <li class="dropdown">
                            <a href="#" class="menu-toggle nav-link has-dropdown"><i data-feather="database"></i><span>MENU</span></a>
                            <ul class="dropdown-menu">
                                <li><a class="nav-link" href="despachante.php?link=2">VEÍCULO</a></li>
                                <li><a class="nav-link" href="despachante.php?link=7">MOTORISTA</a></li>
                                <li><a class="nav-link" href="despachante.php?link=5">CHECKLIST VEÍCULO</a></li>
                                <li><a class="nav-link" href="despachante.php?link=6">O.S OFICINA</a></li>
                                <li><a class="nav-link" href="despachante.php?link=3">SETOR EMPRESTIMO</a></li>
                                <li><a class="nav-link" href="despachante.php?link=8">LIVRO PARTE</a></li>
                                <li><a class="nav-link" href="despachante.php?link=9">LISTA VEÍCULOS VIAGEM</a></li>
                                <li><a class="nav-link" href="despachante.php?link=10">SUBSTITUIÇÃO VEÍCULOS</a></li>
                                <li><a class="nav-link" href="despachante.php?link=11">GIROFLEX</a></li>
                                <li><a class="nav-link" href="despachante.php?link=4">USUÁRIOS</a></li>
                            </ul>
                        </li>
                        <li class="dropdown">
                            <!-- <a href="#" class="menu-toggle nav-link has-dropdown"><i data-feather="command"></i><span>RELATÓRIO</span></a> -->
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