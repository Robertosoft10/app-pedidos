<?php
session_start();
$cliente = $_GET['id_cliente'];
include_once'../App/conexao_postgre_db.php';

$sql = "SELECT * FROM tb_vendas WHERE cliente = '$cliente'";
$busca = $conexao->query($sql);
while($dado = $busca->fetch(PDO::FETCH_ASSOC)){
  $id_venda = $dado['id_venda'];
 $cliente = null;

 $sql = "UPDATE tb_vendas SET cliente=:cliente WHERE id_venda = :id_venda";
$atualiza = $conexao->prepare($sql);
$atualiza->bindParam("id_venda", $id_venda);
$atualiza->bindParam("cliente", $cliente);
$atualiza->execute();
}
include_once '../Models/class_cliente.php';
if($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET['id_cliente'])){
$id_cliente = $_GET['id_cliente'];
$cliente = new Cliente();
  if($cliente->deletaCliente($id_cliente)){
        $_SESSION['deleta_cliente_acerto'] = "Registro deletado com sucesso!";
    header('location: ../View/clientes.php');
}else{
    $_SESSION['deleta_cliente_erro'] = "Falha! Registro não deletado!";
    header('location: ../View/clientes.php');
}
}
  ?>