<?php
session_start();

if (empty($_POST['nome_cliente']) || empty($_POST['cpf_cliente']) || empty($_POST['endereco_cliente'])) {
     $_SESSION['cadastro_cliente_erro'] = "Erro cadastro não realizado! Preencha todos os campos obrigatórios *";
     header('location: ../View/clientes.php');
     exit();
}

include_once __DIR__. '/../Models/class_cliente.php';
if($_SERVER["REQUEST_METHOD"] == "POST"){
    $cliente = new Cliente();
    $criar = $cliente->novo_cliente($_POST['nome_cliente'],  $_POST['cpf_cliente'],  $_POST['endereco_cliente'], $_POST['cidade_cliente'], $_POST['fone_cliente'], $_POST['data_cliente']);
    if($criar == true){
        $_SESSION['cadastro_cliente_acerto'] = "Cadastro realizado com sucesso!";
    header('location: ../View/clientes.php');
}
}
?>