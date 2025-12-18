<?php
session_start();
include_once __DIR__. '/../Models/class_cliente.php';

if($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['id_cliente'])){
    $cliente = new Cliente();
    $atualiza = $cliente->atualizaCliente($_POST['id_cliente'], $_POST['nome_cliente'],  $_POST['cpf_cliente'],  $_POST['endereco_cliente'], $_POST['cidade_cliente'], $_POST['fone_cliente']);
    if($atualiza == true){
        $_SESSION['atualiza_cliente_acerto'] = "Dados atualizados com sucesso!";
    header('location: ../View/clientes.php');
}else{
    $_SESSION['atualiza_cliente_erro'] = "Falha! Dados não atuazlizados!";
    header('location: ../View/clientes.php');
}
}
?>