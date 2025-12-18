<?php
session_start();
include_once __DIR__. '/../Models/class_usuario.php';

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $usuario = new Usuario();
    $criar = $usuario->novo_usuario($_POST['nome_usuario'], $_POST['cpf_usuario'], $_POST['email_usuario'], $_POST['nivel_usuario'], $_POST['endereco_usuario'], $_POST['senha_usuario'], $_POST['data_usuario']);
    if($criar == true){
        $_SESSION['usuario_inicial_ok'] = "Cadastro realizado com sucesso!";
    header('location: /../app-pedidos/index.php');
}else{
    $_SESSION['usuario_inicial_erro'] = "Erro cadastro não realizado!";
     header('location: ../View/usuario-inicial.php');
}
}
?>