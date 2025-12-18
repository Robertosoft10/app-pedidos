<?php
include_once __DIR__. '/../App/class_conexao.php';

class Cliente{
    private $conexao;
    private $cliente_tb = "tb_clientes";

    public function __construct(){
        $database = new Database();
        $this->conexao = $database->getConnetion();
    }
    public function novo_cliente($nome_cliente, $cpf_cliente, $endereco_cliente, $cidade_cliente, $fone_cliente, $data_cliente){
    $sql = "INSERT INTO $this->cliente_tb(nome_cliente,  cpf_cliente,  endereco_cliente,  cidade_cliente,  fone_cliente, data_cliente)VALUES(:nome_cliente, :cpf_cliente, :endereco_cliente, :cidade_cliente, :fone_cliente, :data_cliente)";
    $criar = $this->conexao->prepare($sql);
    $criar->bindParam(":nome_cliente", $nome_cliente);
    $criar->bindParam(":cpf_cliente", $cpf_cliente);
    $criar->bindParam(":endereco_cliente", $endereco_cliente);
    $criar->bindParam(":cidade_cliente", $cidade_cliente);
    $criar->bindParam(":fone_cliente", $fone_cliente);
    $criar->bindParam(":data_cliente", $data_cliente);
     if($criar->execute()){
        return true;
     }
    return false;
}

    public function listaClientes(){
        $sql = "SELECT * FROM $this->cliente_tb";
        $lista = $this->conexao->prepare($sql);
        $lista->execute();
        return $lista->fetchAll(PDO::FETCH_ASSOC);
    }

    public function buscaCliente($id_cliente){
        $sql = "SELECT * FROM $this->cliente_tb WHERE id_cliente = :id_cliente";
        $busca = $this->conexao->prepare($sql);
        $busca->bindParam("id_cliente", $id_cliente);
        $busca->execute();
        return $busca->fetch(PDO::FETCH_ASSOC);
    }

    public function atualizaCliente($id_cliente, $nome_cliente, $cpf_cliente, $endereco_cliente, $cidade_cliente, $fone_cliente){

        $sql = "UPDATE $this->cliente_tb SET nome_cliente=:nome_cliente, cpf_cliente=:cpf_cliente, endereco_cliente=:endereco_cliente, cidade_cliente=:cidade_cliente, fone_cliente=:fone_cliente WHERE id_cliente = :id_cliente";
        $atualiza = $this->conexao->prepare($sql);
        $atualiza->bindParam(":id_cliente", $id_cliente);
        $atualiza->bindParam(":nome_cliente", $nome_cliente);
        $atualiza->bindParam(":cpf_cliente", $cpf_cliente);
        $atualiza->bindParam(":endereco_cliente", $endereco_cliente);
        $atualiza->bindParam(":cidade_cliente", $cidade_cliente);
        $atualiza->bindParam(":fone_cliente", $fone_cliente);

         if($atualiza->execute()){
            return true;
         }
        return false;
        }

        public function deletaCliente($id_cliente){
            $sql = "DELETE FROM $this->cliente_tb  WHERE id_cliente = :id_cliente";
            $delete = $this->conexao->prepare($sql);
            $delete->bindParam(":id_cliente", $id_cliente);
            return $delete->execute();

        }
}
?>