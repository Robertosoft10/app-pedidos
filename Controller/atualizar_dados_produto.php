<?php
session_start();
include_once __DIR__. '/../Models/class_produto.php';

if($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['id_produto'])){
    $produto = new Produto();
    $atualiza = $produto->atualizaProduto($_POST['id_produto'], $_POST['nome_produto'], $_POST['preco_custo'], $_POST['preco_venda'], $_POST['quantidade'], $_POST['descricao']);
    if($atualiza == true){
        $_SESSION['atualiza_produto_acerto'] = "Dados atualizados com sucesso!";
    header('location: ../View/produtos.php');
}else{
    $_SESSION['atualiza_produto_erro'] = "Falha! Dados não atuazlizados!";
    header('location: ../View/produtos.php');
}
}
?>