<?php 
session_start();

if(!isset($_SESSION['venda'])){
    $_SESSION['venda'] = array();
  }
  if(isset($_GET['acao_venda'])){
 
      if($_GET['acao_venda'] == 'id_produto'){
          $id_produto = intval($_GET['id_produto']);
          if(!isset($_SESSION['venda'][$id_produto])){
              $_SESSION['venda'][$id_produto] = 1;
          }else{
            $_SESSION['venda'][$id_produto] += 1;
        }
    }
     
// atualiza quantia
     if($_GET['acao_venda'] == 'atualizarQunatia'){
        if(is_array(@$_POST['atualizar'])){
          foreach($_POST['atualizar'] as $id_produto => $quantia) {
            $id_produto = intval($id_produto);
            $quantia = intval($quantia);
            if(!empty($quantia) || $quantia <> 0){
              $_SESSION['venda'][$id_produto] = $quantia;
          }else{
              unset($_SESSION['venda'][$id_produto]);
          }
      }
  }
  }
  // deleta itens da sessão
if($_GET['acao_venda'] == 'deleteItem'){
    $id_produto = intval($_GET['id_produto']);
    if(isset($_SESSION['venda'][$id_produto])){
      unset($_SESSION['venda'][$id_produto]);
  }
  }
}
if(isset($_GET['success_ok'])){
    $_SESSION['venda'] = null;
   ?>
   <script>
    window.location.href = "frente-caixa.php";
   </script>
   <?php
  }
?>
<!DOCTYPE html>
<html lang="pt-br">

    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="">
        <meta name="author" content="">

        <title>App - Farmácia Frete de Caixa</title>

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


<br><br>
      
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-lg-9">
                            <h3 class="page-header">Frente de Caixa</h3>
                        </div>
                        <br>  <br>
                          <div class="col-lg-3 text-right">
                         <button type="button" class="btn btn-primary col-lg-12"  id="btn-modal-tabela" data-toggle="modal" data-target="#produtosModal"> <i class="fa fa-plus" ></i> Adicionar Produtos</button>
                        </div>
                        <!-- /.col-lg-12 -->
                    </div>
                    <div class="row">
                        <div class="col-lg-9">
                           <div class="panel panel-success">
                                <div class="panel-heading" id="barra-formulario-e-tabela">
                                  <small id="pdv">  Caixa <i class="fa fa-shopping-cart" id="icon-caixa"></i></small>
                                </div>
                                <div class="panel-body">
                                    <table class="table table-striped  table-hover">
                                            <thead>
                                                <tr>
                                                    <th>Produto</th>
                                                    <th>Preço</th>
                                                    <th>Quant.</th>
                                                    <th>Sub-Total</th>
                                                    <th></th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <form  action="?acao_venda=atualizarQunatia" method="post">
                                                 <?php
                                                if(count($_SESSION['venda']) == 0){
                                             echo '<div class="alert alert-danger" role="alert" id="alert-pdv-livre">
                                                Caixa vazio adicione os produtos!
                                                </div>';
                                               }else{
                                                 include_once __DIR__. '/../App/conexao_pdo_db.php';
                                                $total_venda = 0;
                                                foreach ($_SESSION['venda'] as $id_produto => $quantia) {
                                                 $sql = "SELECT * FROM tb_produtos WHERE id_produto = '$id_produto'";
                                                 $busca = $conexao->query($sql);
                                                 $dado = $busca->fetch(PDO::FETCH_OBJ);
                                                 $sub_total = $dado->preco_venda * $quantia;
                                                 $total_venda += $dado->preco_venda * $quantia;
                                                echo '<tr class="odd gradeX">
                                                    <td>'.$dado->nome_produto.'</td>
                                                    <td>R$ '.$dado->preco_venda.'</td>
                                                    <td><input class="form-control" type="number" name="atualizar['.$id_produto.']" value="'.$quantia.'" id="quantia"</td>
                                                    <td>R$ '.number_format($sub_total, 2, ',', '.').'</td>
                                                    <td  class="text-right">
                                                    <a href="?acao_venda=deleteItem&id_produto='.$id_produto.'">
                                                         <button type="button" class="btn btn-danger"  id="btn-modal-tabela"> <i class="fa fa-minus" ></i></button></a>
                                                    </td>
                                                </tr>';
                                            }
                                         }
                                        ?>
                                            </tbody>
                                        </table>
                                         
                                  
                                        <!-- Modal -->
                                                    <div class="modal fade" id="produtosModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                                                        <div class="modal-dialog " role="document" id="modal-produto-caixa">
                                                            <div class="modal-content ">
                                                                <div class="modal-header" id="barra-modal">
                                                            
                                                                    <h4 class="modal-title" id="myModalLabel">Lista de Produtos</h4>
                                                                </div>
                                                                <div class="modal-body">
                                                                   <div class="table-responsive">
                                                                    <table class="table table-striped table-hover" id="dataTables-example">
                                            <thead>
                                                <tr>
                                                    <th>ID</th>
                                                    <th>Produto</th>
                                                    <th>Preço</th>
                                                    <th>Estoque</th>
                                                    <th></th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                include_once __DIR__. '/../Models/class_produto.php';
                                                $produto = new Produto();
                                                $produtos = $produto->listaProdutos();
                                                foreach($produtos as $dados):
                                                    ?>
                                                <tr class="odd gradeX">
                                                    <td><?= $dados['id_produto'];?></td>
                                                    <td><?= $dados['nome_produto'];?></td>
                                                    <td>R$ <?= number_format($dados['preco_venda'], 2, ',', '.');?></td>
                                                    <td><?= $dados['quantidade'];?></td>
                                                    <td  id="btn-tabela">
                                                        <button class="btn btn-info"  data-toggle="modal" data-target="#detalheModal<?= $dados['id_produto'];?>" id="btn-modal-tabela"><i class="fa fa-folder-open" ></i> </button>
                                                        <!-- Modal -->
                                                    <div class="modal fade" id="detalheModal<?= $dados['id_produto'];?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                                                        <div class="modal-dialog" role="document">
                                                            <div class="modal-content">
                                                                <div class="modal-header text-left" id="barra-modal">
                                                                    <h4 class="modal-title" id="myModalLabel">Dados do Produto</h4>
                                                                </div>
                                                                <div class="modal-body text-left">
                                                                    <?php
                                                                    echo '<strong>ID:</strong> '.$dados['id_produto'].'<br>
                                                                        <strong>Produto: </strong> '.$dados['nome_produto'].'<br>
                                                                        <strong>Cód. de Barra:</strong>  '.$dados['codigo_barra'].'<br>
                                                                       <strong> Aquisição: </strong> R$ '.number_format($dados['preco_custo'], 2, ',', '.').'<br>
                                                                        <strong>Preço de Venda: R$ '.number_format($dados['preco_venda'], 2, ',', '.').'<br>
                                                                        <strong>Estoque: </strong> '.$dados['quantidade'].'<br>
                                                                       <strong> Unidade: </strong> '.$dados['unidade'].'<br>
                                                                       <strong> Descrição:</strong>  '.$dados['descricao'].'<br>
                                                                       <strong> Cadastro:</strong>  '.$dados['data_produto'].'<br>
                                                                    ';
                                                                    ?><br>
                                                                    <?php 
                                                                    if($dados['quantidade'] < 1){?>
                                                                        
                                                                        <button type="button" class="btn btn-warning"  id="btn-modal-tabela">Sem estoque</button>';
                                                                    <?php }else{ ?>
                                                                         <a href="frente-caixa.php?acao_venda=id_produto&id_produto=<?= $dados['id_produto'];?>">
                                                                         <button type="button" class="btn btn-success"  id="btn-modal-tabela"><i class="fa fa-shopping-cart" ></i> </button></a>
                                                                       <?php } ?>
                                                                    
                                                                    <button type="button" class="btn btn-danger" data-dismiss="modal" id="btn-modal-tabela"><i class="fa fa-remove" ></i> </button>
                                                                        </div>
                                                                    </div>
                                                                    <!-- /.modal-content -->
                                                                </div>
                                                                <!-- /.modal-dialog -->
                                                            </div>
                                                            <!-- /.modal -->
                                                                <?php
                                                                if($dados['quantidade'] < 1 ){?>
                                                                     <button class="btn btn-warning" id="btn-modal-tabela" id="btn-modal-tabela">Sem Estoque</button>
                                                            <?php }else{ ?>
                                                                <a href="frente-caixa.php?acao_venda=id_produto&id_produto=<?= $dados['id_produto'];?>">
                                                                    <button class="btn btn-success" id="btn-modal-tabela" ><i class="fa fa-shopping-cart"></i></button></a>
                                                            <?php } ?>
                                                                </td>
                                                                </tr>
                                                                <?php endforeach; ?>
                                                            </tbody>
                                                        </table>
                                                                </div>
                                                                    <button type="button" class="btn btn-danger" data-dismiss="modal" id="btn-modal-tabela"><i class="fa fa-remove" ></i> Fechar</button>
                                                                </div>
                                                            </div>
                                                            <!-- /.modal-content -->
                                                        </div>
                                                        <!-- /.modal-dialog -->
                                                    </div>
                                                    <!-- /.modal -->
                                                </div>
                                                
                                                </div>
                                            </div>
                                            <!-- /.col-lg-4 -->
                                            <div class="col-lg-3">
                                                <div class="panel panel-success">
                                                    <div class="panel-heading"  id="barra-formulario-e-tabela">
                                                       Ações
                                                    </div>
                                                    <div class="panel-body">
                                                       <div id="total-barra">
                                                        <strong id="total">Total: R$ <?= number_format(@$total_venda, 2, ',', '.');?> </strong>
                                                         <?php if(isset($total_venda)){?>
                                                            </div>
                                                            <br>
                                                        <button  class="btn btn-warning col-lg-12"  id="btn-modal-tabela"  > <i class="fa fa-refresh" ></i> Atualizar Venda</button>
                                                         </form>
                                                          <br> <br><br>
                                                        <button type="button" class="btn btn-danger col-lg-12"  id="btn-modal-tabela" > <i class="fa fa-trash" ></i> Carcelar Venda</button>
                                                        <br> <br><br>
                                                        <button type="button" class="btn btn-success col-lg-12"  id="btn-modal-tabela"  data-toggle="modal" data-target="#concluir-vendaModal"> <i class="fa fa-save" ></i> Finalizar Venda</button>        
                                                        <?php } ?>
                                                    </div>
                                                </div>
                                            </div>
                                            <!-- Modal -->
                                             <div class="modal fade" id="concluir-vendaModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                                            <div class="modal-dialog" role="document">
                                                 <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h4 class="modal-title" id="myModalLabel">Concluir Venda</h4>
                                                    </div>
                                                    <div class="modal-body">
                                                       <form action="../Controller/criar_nova_venda.php" method="post">
                                                          <div class="form-group">
                                                      <label for="exampleInputEmail1" id="total-label">Total: R$ <?= number_format($total_venda, 2, ',','.');?></label>
                                                            <input  type="hidden"  value="<?= $total_venda;?>" name="valor">
                                                          </div>
                                                          <div class="form-group">
                                                            <label for="exampleInputEmail1">Forma de Pagamento: *</label>
                                                            <select type="text" class="form-control" name="pagamento" required>
                                                                <option></option>
                                                                <option>Dinheiro</option>
                                                                <option>Cartão</option>
                                                                <option>Pix</option>
                                                                <option>Outro</option>
                                                            </select>
                                                          </div>
                                                          <div class="form-group">
                                                            <label for="exampleInputEmail1">Desconto:</label>
                                                            <input type="text" class="form-control"  pattern="^\d+(\.\d{1,2})?$" placeholder="Ex: 2.30" name="desconto" required>
                                                          </div>
                                                           <div class="form-group">
                                                            <label for="exampleInputEmail1">Cliente:</label>
                                                            <select type="text" class="form-control" name="cliente">
                                                                <option></option>
                                                                <?php
                                                                include_once __DIR__. '/../Models/class_cliente.php';
                                                                $cliente = new Cliente();
                                                                $clientes = $cliente->listaClientes();
                                                                foreach($clientes as $dados):
                                                                ?>
                                                                <option value="<?= $dados['id_cliente']?>"><?= $dados['nome_cliente']?></option>
                                                                <?php endforeach; ?>
                                                            </select>
                                                          </div>
                                                           <input  type="hidden"  value="<?= $_SESSION['nome_usuario'];?>" name="usuario">
                                                           <?php
                                                           date_default_timezone_set('America/Sao_Paulo');
                                                            $data_venda = date('Y-m-d H:i:s');
                                                            ?>
                                                                <input type="hidden" class="form-control" name="data_venda" value="<?= $data_venda;?>">
                                                          <button type="submit" class="btn btn-primary" id="btn-fim-venda"><i class="fa fa-save"></i> Concluir</button>
                                                        </form>
                                                    </div>
                                                 </div>
                                                            <!-- /.modal-content -->
                                            </div>
                                                        <!-- /.modal-dialog -->
                                         </div>
                                                    <!-- /.modal -->
<?php
include_once __DIR__. '/../Templet/footer.php';
?>