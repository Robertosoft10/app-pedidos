<?php
include_once __DIR__. '/../Templet/header.php';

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
     if($_GET['acao_venda'] == 'atualizarQuantia'){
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
    window.location.href = "carrinho.php";
   </script>
   <?php
  }
?>

            <div id="page-wrapper">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-lg-12">
                            <h3 class="page-header">PDV<br>
                                <button type="button" class="btn btn-danger"  id="btn-modal-tabela" data-toggle="modal" data-target="#produtosModal"> <i class="fa fa-plus" ></i> Adicionar Produtos</button>
                            </h3>
                            
                        </div>
                    </div>
                    <div class="row">
                    <div class="col-lg-12">
                         <?php if(isset($_SESSION['usuarioLogado'])){?>
                                <div class="alert alert-success" role="alert">
                                 <?= $_SESSION['usuarioLogado'];?>
                                </div>
                                <?php unset($_SESSION['usuarioLogado']); } ?>
                           <div class="panel panel-danger">
                                <div class="panel-heading" id="barra-formulario-e-tabela">
                                  <small id="pdv">  Carrinho <i class="fa fa-shopping-cart" id="icon-caixa"></i></small>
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
                                                <form  action="?acao_venda=atualizarQuantia" method="post">
                                                 <?php
                                                if(count($_SESSION['venda']) == 0){
                                             echo '<div class="alert alert-danger" role="alert" id="alert-pdv-livre">
                                               Pdv vazio adicione os produtos para o pedido!
                                                </div>';
                                               }else{
                                                 include_once __DIR__. '/../App/conexao_postgre_db.php';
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
                                        <tr>
                                            <td class="col-lg-12 text-right" colspan="5"> 
                                               <strong id="total">Total: R$ <?= number_format(@$total_venda, 2, ',', '.');?> </strong>
                                            </td>
                                        </tr>
                                        <?php if(isset($total_venda)){?>
                                         <tr>
                                            <td> 
                                                <button  class="btn btn-danger col-lg-12"  id="btn-modal-tabela"  > <i class="fa fa-refresh" ></i> Atualizar Venda</button>
                                                </form>
                                            </td>
                                            <td> 
                                                <a href="carrinho.php?success_ok=success_ok">
                                                <button type="button" class="btn btn-danger col-lg-12"  id="btn-modal-tabela" > <i class="fa fa-trash" ></i> Carcelar Venda</button></a>
                                            </td>
                                            <td> 
                                              <button type="button" class="btn btn-danger col-lg-12"  id="btn-modal-tabela"  data-toggle="modal" data-target="#concluir-vendaModal"> <i class="fa fa-save" ></i> Finalizar Venda</button> 
                                            </td>
                                        </tr>
                                        <?php } ?>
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
                                                        <button class="btn btn-danger"  data-toggle="modal" data-target="#detalheModal<?= $dados['id_produto'];?>" id="btn-modal-tabela"><i class="fa fa-folder-open" ></i> </button>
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
                                                                        
                                                                        <button type="button" class="btn btn-danger"  id="btn-modal-tabela">Sem estoque</button>';
                                                                    <?php }else{ ?>
                                                                         <a href="carrinho.php?acao_venda=id_produto&id_produto=<?= $dados['id_produto'];?>">
                                                                         <button type="button" class="btn btn-danger"  id="btn-modal-tabela"><i class="fa fa-shopping-cart" ></i> </button></a>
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
                                                                <a href="carrinho.php?acao_venda=id_produto&id_produto=<?= $dados['id_produto'];?>">
                                                                    <button class="btn btn-danger" id="btn-modal-tabela" ><i class="fa fa-shopping-cart"></i></button></a>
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
                                            <!-- Modal -->
                                             <div class="modal fade" id="concluir-vendaModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                                            <div class="modal-dialog" role="document">
                                                 <div class="modal-content">
                                                    <div class="modal-header" id="barra-modal">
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
                                                            <label for="exampleInputEmail1">Cliente:</label>
                                                            <select type="text" class="form-control" name="cliente" required>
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
                                                          <button type="submit" class="btn btn-danger" id="btn-fim-venda"><i class="fa fa-save"></i> Concluir</button>
                                                        </form>
                                                    </div>
                                                 </div>
                                                            <!-- /.modal-content -->
                                            </div>
                                                        <!-- /.modal-dialog -->
                                            </div>
                    <!-- /.row -->
<?php
include_once __DIR__. '/../Templet/footer.php';
?>