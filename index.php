<?php session_start();?>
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
        <link href="Components/css/bootstrap.min.css" rel="stylesheet">

        <!-- MetisMenu CSS -->
        <link href="Components/css/metisMenu.min.css" rel="stylesheet">

        <!-- DataTables CSS -->
        <link href="Components/css/dataTables/dataTables.bootstrap.css" rel="stylesheet">

        <!-- DataTables Responsive CSS -->
        <link href="Components/css/dataTables/dataTables.responsive.css" rel="stylesheet">

        <!-- Custom CSS -->
        <link href="Components/css/startmin.css" rel="stylesheet">

        <!-- Custom Fonts -->
        <link href="Components/css/font-awesome.min.css" rel="stylesheet" type="text/css">
         <link href="Components/style.css" rel="stylesheet" type="text/css">
    </head>
        <?php
         unset($_SESSION['nome_usuario'],
         $_SESSION['senha_usuario']);
        ?>
    <body>
        <div class="container">
            <div class="row">
                <div class="col-md-4 col-md-offset-4">
                    <div class="login-panel">
                        <div class="panel-body text-center" id="logo-index">
                            <i class="fa  fa-shopping-cart" id="icon-index"></i><br>
                         <small id="logo1-index">App </small><small id="logo2-index">Pedidos </small>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 col-md-offset-4">
                    <div class="login-panel panel panel-danger">
                        <div class="panel-heading text-center" id="barra-login">
                          Login
                        </div>
                        <div class="panel-body text-center">
                            <form role="form" action="App/login.php" method="post">
                                <?php if(isset($_SESSION['usuario_inicial_ok'])){?>
                                <div class="alert alert-success" role="alert">
                                 <?= $_SESSION['usuario_inicial_ok'];?>
                                </div>
                                <?php unset($_SESSION['usuario_inicial_ok']); } ?>

                                <?php if(isset($_SESSION['loginErro'])){?>
                                <div class="alert alert-danger" role="alert">
                                 <?= $_SESSION['loginErro'];?>
                                </div>
                                <?php unset($_SESSION['loginErro']); } ?>

                                 <?php if(isset($_SESSION['secury'])){?>
                                <div class="alert alert-danger" role="alert">
                                 <?= $_SESSION['secury'];?>
                                </div>
                                <?php unset($_SESSION['secury']); } ?>
                                <fieldset>
                                    <div class="form-group">
                                        <input class="form-control" placeholder="Usuário" name="nome_usuario" type="text" id="input-login">
                                    </div>
                                    <div class="form-group">
                                        <input class="form-control" placeholder="Senha" name="senha_usuario" type="password" id="input-login">
                                    </div>
                                    <button class="btn btn-danger btn-block" id="btn-login"><i class="fa fa-sign-in"></i> Entrar</button>
                                    <hr>
                                    <a href="View/usuario-inicial.php" id="link-cadastro-index"><i class="fa fa-pencil"></i> Cadastro</a>
                                </fieldset>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
         <!-- jQuery -->
        <script src="../Components/js/jquery.min.js"></script>

        <!-- Bootstrap Core JavaScript -->
        <script src="../Components/js/bootstrap.min.js"></script>

        <!-- Metis Menu Plugin JavaScript -->
        <script src="../Components/js/metisMenu.min.js"></script>

        <!-- DataTables JavaScript -->
        <script src="../Components/js/dataTables/jquery.dataTables.min.js"></script>
        <script src="../Components/js/dataTables/dataTables.bootstrap.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="../Components/js/startmin.js"></script>

        <!-- Page-Level Demo Scripts - Tables - Use for reference -->
        <script>
            $(document).ready(function () {
                $('#dataTables-example').DataTable({
                    responsive: true
                });
            });
        </script>