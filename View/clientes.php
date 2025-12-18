<?php
include_once __DIR__. '/../Templet/header.php';
 
 include_once __DIR__. '/../Models/class_cliente.php';
@$id_cliente = $_GET['id_cliente'];
$cliente = new Cliente();
$dado = $cliente->buscaCliente($id_cliente);
?>

            <div id="page-wrapper">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-lg-12">
                            <h3 class="page-header">Clientes</h3>
                        </div>
                        <!-- /.col-lg-12 -->
                    </div>
                    <div class="row">

                        <div class="col-lg-12">
                             <?php if(isset($_SESSION['cadastro_cliente_acerto'])){?>
                                <div class="alert alert-success" role="alert">
                                 <?= $_SESSION['cadastro_cliente_acerto'];?>
                                </div>
                                <?php unset($_SESSION['cadastro_cliente_acerto']); } ?>

                                 <?php if(isset($_SESSION['cadastro_cliente_erro'])){?>
                                <div class="alert alert-danger" role="alert">
                                 <?= $_SESSION['cadastro_cliente_erro'];?>
                                </div>
                                <?php unset($_SESSION['cadastro_cliente_erro']); } ?>

                                <?php if(isset($_SESSION['atualiza_cliente_acerto'])){?>
                                <div class="alert alert-success" role="alert">
                                 <?= $_SESSION['atualiza_cliente_acerto'];?>
                                </div>
                                <?php unset($_SESSION['atualiza_cliente_acerto']); } ?>

                                 <?php if(isset($_SESSION['atualiza_cliente_erro'])){?>
                                <div class="alert alert-danger" role="alert">
                                 <?= $_SESSION['atualiza_cliente_erro'];?>
                                </div>
                                <?php unset($_SESSION['atualiza_cliente_erro']); } ?>

                                 <?php if(isset($_SESSION['deleta_cliente_acerto'])){?>
                                <div class="alert alert-success" role="alert">
                                 <?= $_SESSION['deleta_cliente_acerto'];?>
                                </div>
                                <?php unset($_SESSION['deleta_cliente_acerto']); } ?>

                                <?php if(isset($_SESSION['deleta_cliente_erro'])){?>
                                <div class="alert alert-danger" role="alert">
                                 <?= $_SESSION['deleta_cliente_erro'];?>
                                </div>
                                <?php unset($_SESSION['deleta_cliente_erro']); } ?>


                                <?php if(isset($_GET['id_cliente'])){?>
                            <div class="panel panel-success">
                                <div class="panel-heading" id="barra-formulario-e-tabela">
                                    Formulário para alterar dados do cliente
                                </div>
                                <!-- /.panel-heading -->
                                <div class="panel-body">
                                     <form action="../Controller/atualizar_dados_cliente.php" method="post">
                                         <input type="hidden" class="form-control" name="id_cliente" value="<?= $dado['id_cliente'];?>">
                                      <div class="form-row">
                                        <div class="form-group col-md-8">
                                          <label>Nome: </label>
                                          <input type="text" class="form-control" name="nome_cliente" value="<?= $dado['nome_cliente'];?>">
                                        </div>
                                        <div class="form-group col-md-4">
                                         <label>Cpf: </label>
                                          <input type="text" class="form-control" maxlength="11" name="cpf_cliente" value="<?= $dado['cpf_cliente'];?>">
                                        </div>
                                      </div>
                                      <div class="form-group col-md-12">
                                         <label>Endereço / Bairro: </label>
                                          <input type="text" class="form-control" name="endereco_cliente" value="<?= $dado['endereco_cliente'];?>">
                                        </div>
                                         <div class="form-group col-md-8">
                                         <label>Cidade: </label>
                                          <input type="text" class="form-control" name="cidade_cliente" value="<?= $dado['cidade_cliente'];?>">
                                        </div>
                                        <div class="form-group col-md-4">
                                         <label>Telefone: </label>
                                          <input type="text" class="form-control" maxlength="11" name="fone_cliente" value="<?= $dado['fone_cliente'];?>">
                                        </div>
                                        <div class="form-group col-md-4">
                                         <button class="btn btn-danger"><i class="fa fa-save"></i> Salvar Alterações</button>
                                        </div>
                                    </form>
                                <!-- /.panel-body -->
                            </div>
                            <!-- /.panel -->
                        </div>
                    <?php } else { ?>
                        <div class="panel panel-danger">
                                <div class="panel-heading" id="barra-formulario-e-tabela">
                                    Formulário para cadastro de clientes
                                </div>
                                <!-- /.panel-heading -->
                                <div class="panel-body">
                                    <form action="../Controller/criar_novo_cliente.php" method="post">
                                      <div class="form-row">
                                        <div class="form-group col-md-8">
                                          <label>Nome: *</label>
                                          <input type="text" class="form-control" name="nome_cliente">
                                        </div>
                                        <div class="form-group col-md-4">
                                         <label>Cpf: *</label>
                                          <input type="text" class="form-control" maxlength="11" name="cpf_cliente">
                                        </div>
                                      </div>
                                      <div class="form-group col-md-12">
                                         <label>Endereço / Bairro: *</label>
                                          <input type="text" class="form-control" name="endereco_cliente">
                                        </div>
                                         <div class="form-group col-md-8">
                                         <label>Cidade: </label>
                                          <input type="text" class="form-control" name="cidade_cliente">
                                        </div>
                                        <div class="form-group col-md-4">
                                         <label>Telefone: </label>
                                          <input type="text" class="form-control" maxlength="11" name="fone_cliente">
                                        </div>
                                         <?php
                                       date_default_timezone_set('America/Sao_Paulo');
                                        $data_cliente = date('d-m-Y H:i:s');
                                        ?>
                                         <input type="hidden" class="form-control" name="data_cliente" value="<?= $data_cliente;?>">
                                        <div class="form-group col-md-4">
                                         <button class="btn btn-danger"><i class="fa fa-save"></i> Salvar Cadastro</button>
                                        </div>
                                    </form>
                                <!-- /.panel-body -->
                            </div>
                            <!-- /.panel -->
                        </div>
                        <!-- /.col-lg-12 -->
                    <?php } ?>
                    </div>
                    
                    </div>
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="panel panel-danger">
                                <div class="panel-heading" id="barra-formulario-e-tabela">
                                    Lista de Clientes

                                </div>
                                <!-- /.panel-heading -->
                                <div class="panel-body">
                                    <div class="table-responsive">
                                        <table class="table table-striped table-hover" id="dataTables-example">
                                            <thead>
                                                <tr>
                                                    <th>ID</th>
                                                    <th>Cliente</th>
                                                    <th>Cpf</th>
                                                    <th>Telefone</th>
                                                    <th></th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                               <?php
                                                include_once __DIR__. '/../Models/class_cliente.php';
                                                $cliente = new Cliente();
                                                $clientes = $cliente->listaClientes();
                                                foreach($clientes as $dados):
                                                ?>
                                                <tr class="odd gradeX">
                                                     <td><?= $dados['id_cliente']?></td>
                                                    <td><?= $dados['nome_cliente']?></td>
                                                    <td><?= $dados['cpf_cliente']?></td>
                                                    <td><?= $dados['fone_cliente']?></td>
                                                    <td id="btn-tabela">
                                                        <button class="btn btn-danger"  data-toggle="modal" data-target="#detalheModal<?= $dados['id_cliente']?>" id="btn-modal-tabela"><i class="fa fa-folder-open" ></i> </button>
                                                        <!-- Modal -->
                                                    <div class="modal fade" id="detalheModal<?= $dados['id_cliente']?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                                                        <div class="modal-dialog" role="document">
                                                            <div class="modal-content">
                                                                <div class="modal-header text-left" id="barra-modal">
                                                                    <h4 class="modal-title" id="myModalLabel">Dados do Cliente</h4>
                                                                </div>
                                                                <div class="modal-body text-left">
                                                                   <?php
                                                                   $cpf = $dados['cpf_cliente'];
                                                                    $um     = substr($cpf, 0, 3);
                                                                    $dois   = substr($cpf, 3, 3);
                                                                    $tres   = substr($cpf, 6, 3);
                                                                    $quatro = substr($cpf, 9, 2);

                                                                    $listar_cpf = "$um.$dois.$tres-$quatro";
                                                                   
                                                                    $telefone = $dados['fone_cliente'];
                                                                    $fone_um     = substr($telefone, 0, 2);
                                                                    $fone_dois   = substr($telefone, 2, 1);
                                                                    $fone_tres   = substr($telefone, 3, 4);
                                                                    $fone_quatro = substr($telefone, 7, 4);

                                                                    $listar_fone = "$fone_um $fone_dois $fone_tres-$fone_quatro";

                                                                    echo 'ID: '.$dados['id_cliente'].'<br>
                                                                        Cliente: '.$dados['nome_cliente'].'<br>

                                                                        Cpf: '.$listar_cpf.'<br>
                                                                        Endereço:  '.$dados['endereco_cliente'].'<br>
                                                                        Cidade:  '.$dados['cidade_cliente'].'<br>
                                                                        Telefone: '.$listar_fone.'<br>
                                                                        Cadastro: '.$dados['data_cliente'].'<br>
                                                                    ';
                                                                    ?><br>
                                                               <a href="clientes.php?id_cliente=<?= $dados['id_cliente'];?>">
                                                        <button class="btn btn-danger" id="btn-detalhe"><i class="fa fa-edit"></i></button></a>
                                                                    <button type="button" class="btn btn-danger" data-dismiss="modal" id="btn-detalhe"><i class="fa fa-remove" ></i> </button>
                                                                </div>
                                                            </div>
                                                            <!-- /.modal-content -->
                                                        </div>
                                                        <!-- /.modal-dialog -->
                                                    </div>
                                                    <!-- /.modal -->
                                                  
                                                         <a href="clientes.php?id_cliente=<?= $dados['id_cliente'];?>">
                                                        <button class="btn btn-danger" id="btn-modal-tabela"><i class="fa fa-edit"></i></button></a>
                                                        <button class="btn btn-danger"  data-toggle="modal" data-target="#deleteModal<?= $dados['id_cliente'];?>" id="btn-modal-tabela"><i class="fa fa-trash"></i></button>
                                                        <!-- Modal -->
                                                    <div class="modal fade" id="deleteModal<?= $dados['id_cliente'];?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                                                        <div class="modal-dialog" role="document">
                                                            <div class="modal-content">
                                                                <div class="modal-body" id="texto-modal">
                                                                   <p>Ao excluir este registro ele não fará mais parte
                                                                    dos registro anteriores tais como: Vendas e pedidos.</p>
                                                                   <h4>Deseja realmente excluir este registro ?</h4><br>
                                                                    <a href="../Controller/excluir_cliente.php?id_cliente=<?= $dados['id_cliente'];?>">
                                                                    <button  class="btn btn-danger"  id="btn-modal-delete"> <i class="fa  fa-thumbs-up" ></i> Sim</button></a>
                                                                </form>
                                                                    <button type="button" class="btn btn-danger" data-dismiss="modal" id="btn-modal-delete"><i class="fa fa-remove" ></i> Não</button>
                                                                </div>
                                                            </div>
                                                            <!-- /.modal-content -->
                                                        </div>
                                                        <!-- /.modal-dialog -->
                                                    </div>
                                                    <!-- /.modal -->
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