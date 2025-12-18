<?php
session_start();
?>
<!DOCTYPE html>
<html lang="pt-br">

    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="">
        <meta name="author" content="">

        <title>App - Farmácia</title>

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

        <div id="wrapper">

            <!-- Navigation -->
            <nav class="navbar navbar-fixed-top" role="navigation" id="barra-topo">
                <div class="navbar-header" id="barra-topo">
                    <a class="navbar-brand" href="" id="barra-topo"><i class="fa  fa-medkit"></i>
                       App Farmácia </a>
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
                               <i class="fa  fa-medkit"></i> Sys Farmácia
                            </div>
                            <!-- /input-group -->
                        </li>
                        <li id="link-menu">
                            <a href="../View/painel-home.php" id="link-menu"><i class="fa fa-dashboard fa-fw"></i> Inicio</a>
                        </li>
                         <li  id="link-menu">
                            <a href="../View/frente-caixa.php" target="_blank" id="link-menu"><i class="fa fa-shopping-cart fa-fw"></i> Frente de Caixa</a>
                        </li>
                        <li id="link-menu">
                            <a href="../View/produtos.php"  id="link-menu"><i class="fa fa-barcode fa-fw"></i> Produtos</a>
                           </li>
                             <li  id="link-menu">
                            <a href="../View/clientes.php"  id="link-menu"><i class="fa fa-users fa-fw"></i> Clientes</a>
                             </li>
                            <li id="link-menu">
                            <a href="../View/vendas.php" id="link-menu"><i class="fa fa-shopping-basket fa-fw"></i> Vendas</a>
                            </li>
                             <li id="link-menu">
                            <a href="../View/usuarios.php" id="link-menu"><i class="fa fa-user fa-fw"></i> Usuários</a>
                            </li>
                            <li id="link-menu">
                            <a href="../App/backup.php" id="link-menu"><i class="fa fa-database fa-fw"></i> Backup</a>
                            </li>
                    </ul>
                </div>
            </aside>
      <br> <br> <br>

            <div id="page-wrapper">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-lg-12">
                        </div>
                        <!-- /.col-lg-12 -->
                    </div>
                    <div class="row">
                        <?php
                        include_once '../App/conexao_postgre_db.php';
                                $valor = $_POST['valor'];
                                $pagamento = $_POST['pagamento'];
                                $cliente = $_POST['cliente'];
                                $usuario = $_POST['usuario'];
                                $data_venda = $_POST['data_venda'];

                            $sql = "INSERT INTO tb_vendas(valor, pagamento, cliente, usuario, data_venda)VALUES(:valor, :pagamento, :cliente, :usuario, :data_venda)";
                            $salvar = $conexao->prepare($sql);
                            $salvar->bindParam(":valor", $valor);
                            $salvar->bindParam(":pagamento", $pagamento);
                            $salvar->bindParam(":cliente", $cliente);
                            $salvar->bindParam(":usuario", $usuario);
                            $salvar->bindParam(":data_venda", $data_venda);
                            $salvar->execute();
                        
                            
                            $venda_id = $conexao->lastInsertId();

                            foreach ($_SESSION['venda'] as $id_produto => $quantia) {
                            $sql = "SELECT * FROM tb_produtos WHERE id_produto = '$id_produto'";
                            $busca = $conexao->query($sql);
                            $dado = $busca->fetch(PDO::FETCH_OBJ);
                            $sub_total = $dado->preco_venda * $quantia;
                            $produto = $id_produto;
                            $venda = $venda_id;

                            $sql = "INSERT INTO tb_pedidos_venda(produto, quantia, sub_total, venda)VALUES(:produto, :quantia, :sub_total, :venda)";
                            $salvar_pedidoC = $conexao->prepare($sql);
                            $salvar_pedidoC->bindParam(":produto", $produto);
                            $salvar_pedidoC->bindParam(":quantia", $quantia);
                            $salvar_pedidoC->bindParam(":sub_total", $sub_total);
                            $salvar_pedidoC->bindParam(":venda", $venda);
                            $salvar_pedidoC->execute();
                            
                              $quantidade = $dado->quantidade - $quantia;
                            $dados_atualiza_estoque = [
                              $id_produto => $quantidade,
                          ];
                          $sql = "UPDATE tb_produtos SET quantidade = :quantidade WHERE id_produto = :id_produto";
                          $atualiza = $conexao->prepare($sql);
                          
                          // Loop pelos dados para atualizar um por um
                          foreach ($dados_atualiza_estoque as $id_produto => $quantidade) {
                              $atualiza->execute([
                                  ':quantidade' => $quantidade,
                                  ':id_produto' => $id_produto,
                              ]);
                          }
                             }                         
                            
                            ?>

                                     <!-- Modal -->
                                <div class="modal fade" id="modalAcerto" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                                    <div class="modal-dialog" role="document"  id="modal-fim-venda">
                                        <div class="modal-content">
                                        <div class="modal-header text-center"  id="barra-modal">
                                            <h4 class="modal-title" id="myModalLabel">Concluir Venda</h4>
                                        </div>
                                        <div class="modal-body text-center" >
                                            <h4>Venda concluida com sucsso!</h4><br>
                                            <a href="../View/carrinho.php?success_ok=success_ok">
                                        <button type="button" class="btn btn-danger"  id="btn-modal-delete"> <i class="fa  fa-check-circle" ></i> Ok </button></a>
                                                          
                                            </div>
                                                 </div>
                                            </div>
                                         </div>
                                </div>
                                <!-- /.panel-body -->
                            </div>
                            <!-- /.panel -->
                        </div>
                        <!-- /.col-lg-12 -->
                    </div>
                    
                    </div>
                 
             <!-- JS Bootstrap + jQuery -->
                <script src="../Components/modal1.js"></script>
                <script src="../Components/modal2.js"></script>
                            <?php
                            if(@$salvar_pedidoC == true){?>
                       
                               <script>
                               $(document).ready(function(){
                                    $('#modalAcerto').modal('show');
                                });
                            </script>
                          <?php } ?>

                            <?php
                            if(@$salvar_pedidoS == true){?>
                       
                               <script>
                               $(document).ready(function(){
                                    $('#modalAcerto').modal('show');
                                });
                            </script>
                          <?php } ?>

<?php
include_once __DIR__. '/../Templet/footer.php';
?>           