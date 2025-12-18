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
                            

                            <?php if(isset($_SESSION['delete_venda_acerto'])){?>
                                <div class="alert alert-success" role="alert">
                                 <?= $_SESSION['delete_venda_acerto'];?>
                                 </div>
                                <?php unset($_SESSION['delete_venda_acerto']); } ?>

                                  <?php if(isset($_SESSION['delete_venda_erro'])){?>
                                <div class="alert alert-danger" role="alert">
                                 <?= $_SESSION['delete_venda_erro'];?>
                                 </div>
                                <?php unset($_SESSION['delete_venda_erro']); } ?>
                            <div class="panel panel-danger">
                                <div class="panel-heading" id="barra-formulario-e-tabela">
                                    Lista de Vendas
                                </div>
                                <!-- /.panel-heading -->
                                <div class="panel-body">
                                    <div class="table-responsive">
                                        <table class="table table-striped  table-hover" id="dataTables-example">
                                            <thead>
                                                <tr>
                                                    <th>Nº</th>
                                                    <th>Data</th>
                                                    <th>Valor</th>
                                                    <th></th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                include_once '../App/conexao_postgre_db.php';
                                                $sql = "SELECT * FROM tb_vendas";
                                                $lista = $conexao->query($sql);
                                                while($dados = $lista->fetch(PDO::FETCH_ASSOC)):
                                                    ?>
                                                <tr class="odd gradeX">
                                                    <td><?= $dados['id_venda'];?></td>
                                                    <?php $dataBrasileira = date('d/m/Y H:i:s', strtotime($dados['data_venda']));?>
                                                    <td><?= $dataBrasileira;?></td>
                                                    <td>R$ <?= number_format($dados['valor'], 2, ',', '.');?></td>
                                                    <td  class="col-lg-1">
                                                        <a href="detalhe_venda.php?id_venda=<?= $dados['id_venda'];?>">
                                                        <button class="btn btn-danger" id="btn-modal-tabela"><i class="fa fa-folder-open" ></i></button></a>
                                                    </td>
                                                </tr>
                                            <?php endwhile; ?>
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