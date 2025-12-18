<?php
include_once __DIR__. '/../App/class_conexao.php';

class Usuario{
    private $conexao;
    private $usuario_tb = "tb_usuarios";

    public function __construct(){
        $database = new Database();
        $this->conexao = $database->getConnetion();
    }
    public function novo_usuario($nome_usuario, $cpf_usuario, $email_usuario, $nivel_usuario, $endereco_usuario, $senha_usuario, $data_usuario){
      
    $senha_usuario = password_hash($senha_usuario, PASSWORD_DEFAULT);
    $sql = "INSERT INTO $this->usuario_tb(nome_usuario,  cpf_usuario,  email_usuario,  nivel_usuario,  endereco_usuario, senha_usuario, data_usuario)VALUES(:nome_usuario, :cpf_usuario, :email_usuario, :nivel_usuario, :endereco_usuario, :senha_usuario, :data_usuario)";
    $criar = $this->conexao->prepare($sql);
    $criar->bindParam(":nome_usuario", $nome_usuario);
    $criar->bindParam(":cpf_usuario", $cpf_usuario);
    $criar->bindParam(":email_usuario", $email_usuario);
    $criar->bindParam(":nivel_usuario", $nivel_usuario);
    $criar->bindParam(":endereco_usuario", $endereco_usuario);
    $criar->bindParam(":senha_usuario", $senha_usuario);
     $criar->bindParam(":data_usuario", $data_usuario);
     if($criar->execute()){
        return true;
     }
    return false;
}
     public function login($nome_usuario, $senha_usuario){
        $sql = "SELECT * FROM $this->usuario_tb WHERE nome_usuario = :nome_usuario";
        $busca = $this->conexao->prepare($sql);
        $busca->bindParam(":nome_usuario", $nome_usuario);
        $busca->execute();

        $usuario = $busca->fetch(PDO::FETCH_ASSOC);
        if($usuario && password_verify($senha_usuario, $usuario['senha_usuario'])){
            session_start();
            $_SESSION['id_usuario'] = $usuario['id_usuario'];
            $_SESSION['nome_usuario'] = $usuario['nome_usuario'];
            $_SESSION['cpf_usuario'] = $usuario['cpf_usuario'];
             $_SESSION['email_usuario'] = $usuario['email_usuario'];
            $_SESSION['nivel_usuario'] = $usuario['nivel_usuario'];
             $_SESSION['endereco_usuario'] = $usuario['endereco_usuario'];
            $_SESSION['senha_usuario'] = $usuario['senha_usuario'];
            return true;
        }
        return false;
    }
    public function listaUsuarios(){
        $sql = "SELECT * FROM $this->usuario_tb";
        $lista = $this->conexao->prepare($sql);
        $lista->execute();
        return $lista->fetchAll(PDO::FETCH_ASSOC);
    }

    public function buscaUsuario($id_usuario){
        $sql = "SELECT * FROM $this->usuario_tb WHERE id_usuario = :id_usuario";
        $busca = $this->conexao->prepare($sql);
        $busca->bindParam("id_usuario", $id_usuario);
        $busca->execute();
        return $busca->fetch(PDO::FETCH_ASSOC);
    }

    public function atualizaUsuario($id_usuario, $nome_usuario, $cpf_usuario, $email_usuario, $nivel_usuario, $endereco_usuario, $senha_usuario){
         $senha_usuario = password_hash($senha_usuario, PASSWORD_DEFAULT);
        $sql = "UPDATE $this->usuario_tb SET nome_usuario=:nome_usuario, cpf_usuario=:cpf_usuario, email_usuario=:email_usuario, nivel_usuario=:nivel_usuario, endereco_usuario=:endereco_usuario, senha_usuario=:senha_usuario WHERE id_usuario = :id_usuario";
        $atualiza = $this->conexao->prepare($sql);
        $atualiza->bindParam(":id_usuario", $id_usuario);
        $atualiza->bindParam(":nome_usuario", $nome_usuario);
        $atualiza->bindParam(":cpf_usuario", $cpf_usuario);
        $atualiza->bindParam(":email_usuario", $email_usuario);
        $atualiza->bindParam(":nivel_usuario", $nivel_usuario);
        $atualiza->bindParam(":endereco_usuario", $endereco_usuario);
         $atualiza->bindParam(":senha_usuario", $senha_usuario);

         if($atualiza->execute()){
            return true;
         }
        return false;
        }
       
        public function deletaUsuario($id_usuario){
            $sql = "DELETE FROM $this->usuario_tb  WHERE id_usuario = :id_usuario";
            $delete = $this->conexao->prepare($sql);
            $delete->bindParam(":id_usuario", $id_usuario);
            return $delete->execute();

        }
}
?>