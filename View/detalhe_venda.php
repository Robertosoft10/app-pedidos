<?php
include_once __DIR__. '/../Templet/header.php';
?>

            <div id="page-wrapper">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-lg-12">
                            <h3 class="page-header">Vendas</h3>
                        </div>
                        <!-- /.col-lg-12 -->
                    </div>
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="panel panel-success">
                                <div class="panel-heading" id="barra-formulario-e-tabela">
                                    Dados da Venda
                                </div>
                                <!-- /.panel-heading -->
                                <div class="panel-body">
                                    <div class="table-responsive">
                                         <?php
                                         include_once '../App/conexao_postgre_db.php';
                                         $id_venda = $_GET['id_venda'];
                                         $sql = "SELECT * FROM tb_vendas V INNER JOIN tb_clientes C ON V.cliente = C.id_cliente WHERE id_venda = '$id_venda'";
                                         $lista = $conexao->query($sql);
                                        $dado = $lista->fetch(PDO::FETCH_ASSOC);
                                         if(isset($dado['cliente'])){
                                            echo '<strong>Nº:</strong> '.$dado['id_venda'].'<br>
                                          <strong>Data: </strong> '.$dataBrasileira = date('d/m/Y H:i:s', strtotime($dado['data_venda'])).'<br>
                                            <strong>Valor:</strong>  R$ '.number_format($dado['valor'], 2, ',', '.').'<br>
                                            <strong> Cliente: </strong> '.$dado['nome_cliente'].'<br>';
                                           }else{
                                        $sql = "SELECT * FROM tb_vendas  WHERE id_venda = '$id_venda'";
                                         $lista = $conexao->query($sql);
                                        $dado = $lista->fetch(PDO::FETCH_ASSOC);
                                         echo '<strong>Nº:</strong> '.$dado['id_venda'].'<br>
                                            <strong>Data: </strong> '.$dataBrasileira = date('d/m/Y H:i:s', strtotime($dado['data_venda'])).'<br>
                                            <strong>Valor:</strong>  R$ '.number_format($dado['valor'], 2, ',', '.').'<br>
                                            <strong> Cliente: </strong> Cliente <br>';

                                            }
                                              ?><br>
                                            
                                        <table class="table table-striped  table-hover">
                                            <thead>
                                                <tr>
                                                    <th>Produto</th>
                                                    <th>Preço</th>
                                                    <th>Quant.</th>
                                                    <th>Sub-Total</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                include_once '../App/conexao_postgre_db.php';
                                                $sql = "SELECT * FROM tb_pedidos_venda PD INNER JOIN tb_vendas V ON PD.venda = V.id_venda INNER JOIN tb_produtos P ON PD.produto = P.id_produto  WHERE id_venda = '$id_venda'";
                                                $lista = $conexao->query($sql);
                                                while($dados = $lista->fetch(PDO::FETCH_ASSOC)):
                                                    ?>
                                                <tr class="odd gradeX">
                                                    <td><?= $dados['nome_produto'];?></td>
                                                    <td>R$ <?= number_format($dados['preco_venda'], 2, ',', '.');?></td>
                                                    <td><?= $dados['quantia'];?></td>
                                                     <td>R$ <?= number_format($dados['sub_total'], 2, ',', '.');?></td>
                                                </tr>
                                            <?php endwhile; ?>
                                            </tbody>
                                        </table>
                                         <div class="col-lg-10 text-right">
                                        <strong id="total-detalhe">Total: R$ <?= number_format($dado['valor'], 2, ',', '.');?> </strong><br>
                                    </div>
                                        <div class="col-lg-12">
                                        <a href="nota.php?id_venda=<?= $dado['id_venda'];?>"  target="_blank">
                                      <button class="btn btn-danger" id="btn-detalhe"><i class="fa fa-print"></i>  </button></a>
                                      <button class="btn btn-danger" id="btn-detalhe"  data-toggle="modal" data-target="#deleteModal<?= $dado['id_venda'];?>"><i class="fa fa-trash"></i>  </button>
                                      <!-- Modal -->
                                                    <div class="modal fade" id="deleteModal<?= $dado['id_venda'];?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                                                        <div class="modal-dialog" role="document">
                                                            <div class="modal-content">
                                                                <div class="modal-body" id="texto-modal">
                                                                   <h4>Deseja realmente excluir este registro ?</h4><br>
                                                                   <a href="../Controller/excluir_venda.php?id_venda=<?= $dado['id_venda'];?>">
                                                                    <button type="button" class="btn btn-danger"  id="btn-modal-delete"> <i class="fa  fa-thumbs-up" ></i> Sim</button></a>
                                                                    <button type="button" class="btn btn-danger" data-dismiss="modal" id="btn-modal-delete"><i class="fa fa-remove" ></i> Não</button>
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