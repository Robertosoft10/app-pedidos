<?php
session_start();

if (empty($_POST['nome_produto']) || empty($_POST['preco_custo']) || empty($_POST['preco_venda']) || empty($_POST['quantidade']) || empty($_POST['descricao'])) {
     $_SESSION['cadastro_produto_erro'] = "Erro cadastro não realizado! Preencha todos os campos obrigatórios *";
     header('location: ../View/produtos.php');
     exit();
}

include_once __DIR__. '/../Models/class_produto.php';
if($_SERVER["REQUEST_METHOD"] == "POST"){
    $produto = new Produto();
    $criar = $produto->novo_produto($_POST['nome_produto'], $_POST['preco_custo'], $_POST['preco_venda'], $_POST['quantidade'], $_POST['descricao'], $_POST['data_produto']);
    if($criar == true){
        $_SESSION['cadastro_produto_acerto'] = "Cadastro realizado com sucesso!";
    header('location: ../View/produtos.php');
}
}
?>