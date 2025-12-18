<?php
session_start();
include_once __DIR__. '/../Models/class_produto.php';

if($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['id_produto'])){
    $produto = new Produto();
    $atualiza = $produto->atualizaEstoque($_POST['id_produto'], $_POST['quantidade']);
    if($atualiza == true){
        $_SESSION['atualiza_produto_estoque_acerto'] = "Estoque atualizado com sucesso!";
    header('location: ../View/produtos.php');
}else{
    $_SESSION['atualiza_produto_estoque_erro'] = "Falha! Estoque não atuazlizados!";
    header('location: ../View/produtos.php');
}
}
?>