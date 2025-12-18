<?php 
session_start();
require_once '../App/restrito.php';
?>
<!DOCTYPE html>
<html lang="pt-br">

    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="">
        <meta name="author" content="">

        <title>App Pedidos</title>

        <!-- Bootstrap Core CSS -->
        <link href="../Components/css/bootstrap.min.css" rel="stylesheet">

        <!-- MetisMenu CSS -->
        <link href="../Components/css/metisMenu.min.css" rel="stylesheet">

        <!-- DataTables CSS -->
        <link href="../Components/css/dataTables/dataTables.bootstrap.css" rel="stylesheet">

        <!-- DataTables Responsive CSS -->
        <link href="../Components/css/dataTables/dataTables.responsive.css" rel="stylesheet">

        <!-- Custom CSS -->
        <link href="../Components/css/startmin.css" rel="stylesheet">

        <!-- Custom Fonts -->
        <link href="../Components/css/font-awesome.min.css" rel="stylesheet" type="text/css">
        <link href="../Components/style.css" rel="stylesheet" type="text/css">
        <script src="../Components/grafico.js"></script>
    </head>

    <body>

        <div id="wrapper">

            <!-- Navigation -->
            <nav class="navbar navbar-fixed-top" role="navigation" id="barra-topo">
                <div class="navbar-header" id="barra-topo">
                    <a class="navbar-brand" href="" id="barra-topo"><i class="fa  fa-shopping-cart"></i>
                       App Pedidos </a>
                </div>

                <button type="button" class="navbar-toggle" data-toggle="collapse" data-target=".navbar-collapse" id="barra-topo">
                    <span class="sr-only">Toggle navigation</span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                </button>
                <ul class="nav navbar-right navbar-top-links">
                    <li class="dropdown navbar-inverse">
                    </li>
                    <li class="dropdown" id="barra-topo">
                        <a class="dropdown-toggle" data-toggle="dropdown" href="#" id="link-barra-topo2">
                          Usuário:  <i class="fa fa-user fa-fw"></i> <?= $_SESSION['nome_usuario'];?> <b class="caret"></b>
                        </a>
                        <ul class="dropdown-menu dropdown-user">
                            <li id="link-barra-topo3">
                                <a href="perfil-usuario.php?usuario=<?= $_SESSION['id_usuario'];?>" id="link-barra-topo3"><i class="fa fa-user fa-fw"></i> perfil</a>
                            </li>
                            <li  id="link-barra-topo3">
                                <a href="../App/logout.php" id="link-barra-topo3"><i class="fa fa-sign-out fa-fw"></i> Sair</a>
                            </li>
                        </ul>
                    </li>
                       <li>
                        <a  href="../App/logout.php" id="barra-topo">
                            <button class="btn btn-danger"><i class="fa fa-sign-out fa-fw"></i> Sair</button>
                        </a>
                    </li>
                </ul>
                <!-- /.navbar-top-links -->
            </nav>

            <aside class="sidebar navbar-default" role="navigation" id="barra-menu">
                <div class="sidebar-nav navbar-collapse">
                    <ul class="nav" id="side-menu">
                        <li class="sidebar-search">
                            <div class="input-group custom-search-form" id="logo-pagina-menu">
                               <i class="fa  fa-shopping-cart"></i> App Pedidos
                            </div>
                            <!-- /input-group -->
                        </li>
                         <li  id="link-menu">
                            <a href="carrinho.php" id="link-menu"><i class="fa fa-shopping-cart fa-fw"></i> Carrinho</a>
                        </li>
                        <li id="link-menu">
                            <a href="produtos.php"  id="link-menu"><i class="fa fa-barcode fa-fw"></i> Produtos</a>
                           </li>
                             <li  id="link-menu">
                            <a href="clientes.php"  id="link-menu"><i class="fa fa-users fa-fw"></i> Clientes</a>
                             </li>
                            <li id="link-menu">
                            <a href="vendas.php" id="link-menu"><i class="fa fa-shopping-basket fa-fw"></i> Vendas</a>
                            </li>
                             <li id="link-menu">
                            <a href="usuarios.php" id="link-menu"><i class="fa fa-user fa-fw"></i> Usuários</a>
                            </li>
                    </ul>
                </div>
            </aside>
            <!-- /.sidebar -->
