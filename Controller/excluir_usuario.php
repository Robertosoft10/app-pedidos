<?php
session_start();
include_once __DIR__. '/../Models/class_usuario.php';
  $id_usuario = $_GET['id_usuario'];
  $usuario = new Usuario();
  if($usuario->deletaUsuario($id_usuario)){
     $_SESSION['deleta_usuario_acerto'] = "Registro deletado com sucesso!";
    header('location: ../View/usuarios.php');
}else{
    $_SESSION['deleta_usuario_erro'] = "Falha! Registro não deletado!";
    header('location: ../View/usuarios.php');
}
?>