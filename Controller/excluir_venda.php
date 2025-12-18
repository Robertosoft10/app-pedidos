<?php
session_start();
  if(isset($_GET['id_venda'])){

    include_once '../App/conexao_postgre_db.php';

    $venda = $_GET['id_venda'];
    $sql = "DELETE FROM tb_pedidos_venda WHERE venda = '$venda'";
    $delete = $conexao->prepare($sql);
    $delete->execute();

    if($delete == true){
        
    $id_venda = $_GET['id_venda'];
    $sql = "DELETE FROM tb_vendas WHERE id_venda = '$id_venda'";
    $delete_venda = $conexao->prepare($sql);
    $delete_venda->execute();

      $_SESSION['delete_venda_acerto'] = "Registro deletado com sucesso!";
    header('location: ../View/vendas.php');
    }else{
      $_SESSION['delete_venda_erro'] = "Falha! Registro não deletado!";
    header('location: ../View/vendas.php');
    }
  }
  ?>