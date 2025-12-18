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
    </head>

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
                          Cadastrar Usuário
                        </div>
                        <div class="panel-body text-center">
                            <form action="../Controller/criar_usuario_inicial.php" method="post">
                                <?php if(isset($_SESSION['usuario_inicial_erro'])){?>
                                <div class="alert alert-danger" role="alert">
                                 <?= $_SESSION['usuario_inicial_erro'];?>
                                </div>
                                <?php unset($_SESSION['usuario_inicial_erro']); } ?>
                                      <div class="form-row">
                                        <div class="form-group">
                                          <input type="text" class="form-control" placeholder="Usuário *" name="nome_usuario" required>
                                        </div>
                                        <div class="form-group">
                                          <input type="number" class="form-control" placeholder="Cpf *" name="cpf_usuario" required>
                                        </div>
                                      </div>
                                      <div class="form-group">
                                          <input type="email" class="form-control" placeholder="E-mail *" name="email_usuario" required>
                                        </div>
                                        <div class="form-group">
                                          <select type="text" class="form-control" name="nivel_usuario">
                                            <option>Admin</option>
                                          </select>
                                        </div>
                                         <div class="form-group">
                                          <input type="text" class="form-control"  placeholder="Endereço" name="endereco_usuario">
                                        </div>
                                         <div class="form-group">
                                          <input type="password" class="form-control"  placeholder="Senha *"  name="senha_usuario" required>
                                        </div>
                                         <?php
                                       date_default_timezone_set('America/Sao_Paulo');
                                        $data_usuario = date('d-m-Y H:i:s');
                                        ?>
                                         <input type="hidden" class="form-control" name="data_usuario" value="<?= $data_usuario;?>">
                                        <div class="form-group">
                                         <button class="btn btn-danger col-md-12"><i class="fa fa-save"></i> Salvar Cadastro</button>
                                        
                                        </div>
                                        <br>
                                         <hr>
                                         <a href="/../app-pedidos/index.php" id="link-cadastro-index"><i class="fa fa-mail-reply"></i> Voltar</a>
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