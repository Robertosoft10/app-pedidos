<?php
session_start();

if (empty($_POST['nome_usuario']) || empty($_POST['cpf_usuario']) || empty($_POST['email_usuario']) || empty($_POST['senha_usuario'])) {
     $_SESSION['cadastro_usuario_erro'] = "Erro cadastro não realizado! Preencha todos os campos obrigatórios *";
     header('location: ../View/usuarios.php');
     exit();
}

include_once __DIR__. '/../Models/class_usuario.php';
if($_SERVER["REQUEST_METHOD"] == "POST"){
    $usuario = new Usuario();
    $criar = $usuario->novo_usuario($_POST['nome_usuario'], $_POST['cpf_usuario'], $_POST['email_usuario'], $_POST['nivel_usuario'], $_POST['endereco_usuario'], $_POST['senha_usuario'], $_POST['data_usuario']);
    if($criar == true){
        $_SESSION['cadastro_usuario_acerto'] = "Cadastro realizado com sucesso!";
    header('location: ../View/usuarios.php');
}
}
?>