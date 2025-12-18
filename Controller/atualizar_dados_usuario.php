<?php
session_start();
include_once __DIR__. '/../Models/class_usuario.php';

if($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['id_usuario'])){
    $usuario = new Usuario();
    $atualiza = $usuario->atualizaUsuario($_POST['id_usuario'], $_POST['nome_usuario'], $_POST['cpf_usuario'], $_POST['email_usuario'], $_POST['nivel_usuario'], $_POST['endereco_usuario'], $_POST['senha_usuario']);
    if($atualiza == true){
        $_SESSION['atualiza_usuario_acerto'] = "Dados atualizados com sucesso!";
    header('location: ../View/usuarios.php');
}else{
    $_SESSION['atualiza_usuario_erro'] = "Falha! Dados não atuazlizados!";
    header('location: ../View/usuarios.php');
}
}
?>