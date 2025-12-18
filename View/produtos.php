<?php
include_once __DIR__. '/../Templet/header.php';
 
 include_once __DIR__. '/../Models/class_produto.php';
@$id_produto = $_GET['id_produto'];
$produto = new Produto();
$dado = $produto->buscaProduto($id_produto);
?>

            <div id="page-wrapper">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-lg-12">
                            <h3 class="page-header">Produtos</h3>
                        </div>
                        <!-- /.col-lg-12 -->
                    </div>
                    <div class="row">

                        <div class="col-lg-12">
                             <?php if(isset($_SESSION['cadastro_produto_acerto'])){?>
                                <div class="alert alert-success" role="alert">
                                 <?= $_SESSION['cadastro_produto_acerto'];?>
                                 </div>
                                <?php unset($_SESSION['cadastro_produto_acerto']); } ?>

                                <?php if(isset($_SESSION['cadastro_produto_erro'])){?>
                                <div class="alert alert-danger" role="alert">
                                 <?= $_SESSION['cadastro_produto_erro'];?>
                                 </div>
                                <?php unset($_SESSION['cadastro_produto_erro']); } ?>

                                 <?php if(isset($_SESSION['atualiza_produto_acerto'])){?>
                                <div class="alert alert-success" role="alert">
                                 <?= $_SESSION['atualiza_produto_acerto'];?>
                                 </div>
                                <?php unset($_SESSION['atualiza_produto_acerto']); } ?>

                                <?php if(isset($_SESSION['atualiza_produto_erro'])){?>
                                <div class="alert alert-danger" role="alert">
                                 <?= $_SESSION['atualiza_produto_erro'];?>
                                 </div>
                                <?php unset($_SESSION['atualiza_produto_erro']); } ?>

                                <?php if(isset($_SESSION['atualiza_produto_estoque_acerto'])){?>
                                <div class="alert alert-success" role="alert">
                                 <?= $_SESSION['atualiza_produto_estoque_acerto'];?>
                                 </div>
                                <?php unset($_SESSION['atualiza_produto_estoque_acerto']); } ?>

                                <?php if(isset($_SESSION['atualiza_produto_estoque_erro'])){?>
                                <div class="alert alert-danger" role="alert">
                                 <?= $_SESSION['atualiza_produto_estoque_erro'];?>
                                 </div>
                                <?php unset($_SESSION['atualiza_produto_estoque_erro']); } ?>

                                 <?php if(isset($_SESSION['deleta_produto_acerto'])){?>
                                <div class="alert alert-success" role="alert">
                                 <?= $_SESSION['deleta_produto_acerto'];?>
                                 </div>
                                <?php unset($_SESSION['deleta_produto_acerto']); } ?>

                                  <?php if(isset($_SESSION['deleta_produto_erro'])){?>
                                <div class="alert alert-danger" role="alert">
                                 <?= $_SESSION['deleta_produto_erro'];?>
                                 </div>
                                <?php unset($_SESSION['deleta_produto_erro']); } ?>


                             <?php if(isset($_GET['id_produto'])){?>
                            <div class="panel panel-success">
                                <div class="panel-heading" id="barra-formulario-e-tabela">
                                    Formulário para alterar dados  do produto
                                </div>
                                <!-- /.panel-heading -->
                                <div class="panel-body">
                                   <form action="../Controller/atualizar_dados_produto.php" method="post">
                                     <input type="hidden" class="form-control" name="id_produto" value="<?= $dado['id_produto'];?>">
                                      <div class="form-row">
                                        <div class="form-group col-md-8">
                                          <label>Produto: </label>
                                          <input type="text" class="form-control" name="nome_produto" value="<?= $dado['nome_produto'];?>">
                                        </div>
                                        <div class="form-group col-md-4">
                                         <label>Aquisição: </label>
                                          <input type="text" class="form-control" name="preco_custo" value="<?= $dado['preco_custo'];?>"   pattern="^\d+(\.\d{1,2})?$">
                                        </div>
                                      </div>
                                      <div class="form-group col-md-6">
                                         <label>Preço de Venda: </label>
                                          <input type="text" class="form-control" name="preco_venda" value="<?= $dado['preco_venda'];?>"   pattern="^\d+(\.\d{1,2})?$">
                                        </div>
                                         <div class="form-group col-md-6">
                                         <label>Quantidade: </label>
                                          <input type="number" class="form-control" name="quantidade" value="<?= $dado['quantidade'];?>">
                                        </div>
                                        <div class="form-group col-md-12">
                                            <label>Descrição: </label>
                                          <textarea type="text" rows="5" class="form-control" name="descricao"><?= $dado['descricao'];?></textarea>
                                        </div>
                                        <div class="form-group col-md-4">
                                         <button class="btn btn-danger"><i class="fa fa-save"></i> Salvar Alterações</button>
                                        </div>
                                    </form>
                                <!-- /.panel-body -->
                            </div>
                            <!-- /.panel -->
                        </div>
                        <!-- /.col-lg-12 -->
                    <?php }else {?>
                        <div class="panel panel-danger">
                                <div class="panel-heading" id="barra-formulario-e-tabela">
                                    Formulário para cadastro de produtos
                                </div>
                                <!-- /.panel-heading -->
                                <div class="panel-body">
                                   <form action="../Controller/criar_novo_produto.php" method="post">
                                      <div class="form-row">
                                        <div class="form-group col-md-8">
                                          <label>Produto: *</label>
                                          <input type="text" class="form-control" name="nome_produto">
                                        </div>
                                        <div class="form-group col-md-4">
                                         <label>Aquisição: *</label>
                                          <input type="text" class="form-control" name="preco_custo"  pattern="^\d+(\.\d{1,2})?$" placeholder="Ex: 2.30">
                                        </div>
                                      </div>
                                      <div class="form-group col-md-6">
                                         <label>Preço de Venda: *</label>
                                          <input type="text" class="form-control" name="preco_venda" pattern="^\d+(\.\d{1,2})?$" placeholder="Ex: 2.30">
                                        </div>
                                         <div class="form-group col-md-6">
                                         <label>Quantidade: *</label>
                                          <input type="number" class="form-control" name="quantidade">
                                        </div>
                                        <div class="form-group col-md-12">
                                            <label>Descrição: *</label>
                                          <textarea type="text" rows="5" class="form-control" name="descricao"></textarea>
                                        </div>
                                         <?php
                                       date_default_timezone_set('America/Sao_Paulo');
                                        $data_produto = date('d-m-Y H:i:s');
                                        ?>
                                         <input type="hidden" class="form-control" name="data_produto" value="<?= $data_produto;?>">
                                        <div class="form-group col-md-4">
                                         <button class="btn btn-danger"><i class="fa fa-save"></i> Salvar Cadastro</button>
                                        </div>
                                    </form>
                                <!-- /.panel-body -->
                            </div>
                            <!-- /.panel -->
                        <?php }?>
                        </div>
                        <!-- /.col-lg-12 -->
                    </div>
                    
                    </div>
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="panel panel-danger">
                                <div class="panel-heading" id="barra-formulario-e-tabela">
                                    Lista de produtos
                                </div>
                                <!-- /.panel-heading -->
                                <div class="panel-body">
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
                                                                       <strong> Aquisição: </strong> R$ '.number_format($dados['preco_custo'], 2, ',', '.').'<br>
                                                                        <strong>Preço de Venda: R$ '.number_format($dados['preco_venda'], 2, ',', '.').'<br>
                                                                        <strong>Estoque: </strong> '.$dados['quantidade'].'<br
                                                                       <strong> Descrição:</strong>  '.$dados['descricao'].'<br>
                                                                       <strong> Cadastro:</strong>  '.$dados['data_produto'].'<br>
                                                                    ';
                                                                    ?><br>
                                                                    <?php 
                                                                    if($dados['quantidade'] < 1){?>
                                                                        <button type="button" class="btn btn-danger" data-dismiss="modal" id="btn-modal-tabela">Sem estoque</button>
                                                                    <?php }else{ ?>
                                                                        <a href="produtos.php?id_produto=<?= $dados['id_produto'];?>">
                                                                        <button class="btn btn-danger" id="btn-detalhe"><i class="fa fa-edit"></i></button></a>
                                                                       <?php } ?>
                                                                    
                                                                    <button type="button" class="btn btn-danger" data-dismiss="modal" id="btn-detalhe"><i class="fa fa-remove" ></i> </button>
                                                                </div>
                                                            </div>
                                                            <!-- /.modal-content -->
                                                        </div>
                                                        <!-- /.modal-dialog -->
                                                    </div>
                                                    <!-- /.modal -->
                                                    <?php
                                                    if($dados['quantidade'] < 1 ){?>
                                                         <button class="btn btn-warning" id="btn-modal-tabela"  data-toggle="modal" data-target="#estoqueModal<?= $dados['id_produto'];?>" id="btn-modal-tabela"><i class="fa fa-refresh"></i> Sem Estoque</button>
                                                              <!-- Modal -->
                                                             <div class="modal fade" id="estoqueModal<?= $dados['id_produto'];?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                                                            <div class="modal-dialog" role="document">
                                                                 <div class="modal-content">
                                                                    <div class="modal-header text-left"  id="barra-modal">
                                                                        <h4 class="modal-title" id="myModalLabel">Atualizar Estoque</h4>
                                                                    </div>
                                                                    <div class="modal-body text-left">
                                                                       <form action="../Controller/atualizar_estoque.php" method="post">
                                                                         <input type="hidden" class="form-control" name="id_produto" value="<?= $dados['id_produto'];?>">
                                                                      <div class="form-group ">
                                                                        <label for="exampleInputEmail1">Quantidade: *</label>
                                                                        <input type="number" class="form-control" name="quantidade" required>
                                                                      </div>
                                                                      <button type="submit" class="btn btn-danger"><i class="fa fa-save"></i> Salvar Quantidade</button>
                                                                    </form>
                                                                    </div>
                                                                 </div>
                                                                            <!-- /.modal-content -->
                                                            </div>
                                                        <!-- /.modal-dialog -->
                                                <?php }else{ ?>
                                                     
                                                        <a href="produtos.php?id_produto=<?= $dados['id_produto'];?>">
                                                        <button class="btn btn-danger" id="btn-modal-tabela"><i class="fa fa-edit"></i></button></a>
                                                        <button class="btn btn-danger"  data-toggle="modal" data-target="#deleteModal" id="btn-modal-tabela"><i class="fa fa-trash"></i></button>
                                                        <!-- Modal -->
                                                    <div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                                                        <div class="modal-dialog" role="document">
                                                            <div class="modal-content">
                                                                <div class="modal-body" id="texto-modal">
                                                                    <p>Ao excluir este registro ele não fará mais parte
                                                                    dos registro anteriores tais como: Vendas e pedidos.</p>
                                                                   <h4>Deseja realmente excluir este registro ?</h4><br>
                                                                   <a href="../Controller/excluir_produto.php?id_produto=<?= $dados['id_produto'];?>">
                                                                    <button type="button" class="btn btn-danger"  id="btn-modal-delete"> <i class="fa  fa-thumbs-up" ></i> Sim</button></a>
                                                                    <button type="button" class="btn btn-danger" data-dismiss="modal" id="btn-modal-delete"><i class="fa fa-remove" ></i> Não</button>
                                                                </div>
                                                            </div>
                                                            <!-- /.modal-content -->
                                                        </div>
                                                        <!-- /.modal-dialog -->
                                                    </div>
                                                    <!-- /.modal -->
                                                <?php } ?>
                                                    </td>
                                                </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <!-- /.panel-body -->
                            </div>
                            <!-- /.panel -->
                        </div>
                        <!-- /.col-lg-12 -->
                    </div>
                    
                    </div>
                    <!-- /.row -->
<?php
include_once __DIR__. '/../Templet/footer.php';
?>