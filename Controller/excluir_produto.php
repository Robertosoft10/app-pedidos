<?php
session_start();
$produto = $_GET['id_produto'];
include_once'../App/conexao_postgre_db.php';

 $sql = "DELETE FROM tb_pedidos_venda WHERE produto = :produto";
$delete = $conexao->prepare($sql);
$delete->bindParam("produto", $produto);
$delete->execute();

include_once '../Models/class_produto.php';
if($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET['id_produto'])){
$id_produto = $_GET['id_produto'];
$produto = new Produto();
  if($produto->deletaProduto($id_produto)){
        $_SESSION['deleta_produto_acerto'] = "Registro deletado com sucesso!";
    header('location: ../View/produtos.php');
}else{
    $_SESSION['deleta_produto_erro'] = "Falha! Registro não deletado!";
    header('location: ../View/produtos.php');
}
}
  ?>