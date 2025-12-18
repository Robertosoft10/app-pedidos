<?php
include_once __DIR__. '/../App/class_conexao.php';

class Produto{
    private $conexao;
    private $produto_tb = "tb_produtos";

    public function __construct(){
        $database = new Database();
        $this->conexao = $database->getConnetion();
    }
    public function novo_produto($nome_produto, $preco_custo, $preco_venda, $quantidade, $descricao, $data_produto){
    $sql = "INSERT INTO $this->produto_tb(nome_produto,   preco_custo,  preco_venda,  quantidade,  descricao, data_produto)VALUES(:nome_produto,  :preco_custo, :preco_venda, :quantidade, :descricao, :data_produto)";
    $criar = $this->conexao->prepare($sql);
    $criar->bindParam(":nome_produto", $nome_produto);
    $criar->bindParam(":preco_custo", $preco_custo);
    $criar->bindParam(":preco_venda", $preco_venda);
    $criar->bindParam(":quantidade", $quantidade);
    $criar->bindParam(":descricao", $descricao);
    $criar->bindParam(":data_produto", $data_produto);
     if($criar->execute()){
        return true;
     }
    return false;
}

    public function listaProdutos(){
        $sql = "SELECT * FROM $this->produto_tb";
        $lista = $this->conexao->prepare($sql);
        $lista->execute();
        return $lista->fetchAll(PDO::FETCH_ASSOC);
    }

    public function buscaProduto($id_produto){
        $sql = "SELECT * FROM $this->produto_tb WHERE id_produto = :id_produto";
        $busca = $this->conexao->prepare($sql);
        $busca->bindParam("id_produto", $id_produto);
        $busca->execute();
        return $busca->fetch(PDO::FETCH_ASSOC);
    }

    public function atualizaProduto($id_produto, $nome_produto, $preco_custo, $preco_venda, $quantidade, $descricao){

        $sql = "UPDATE $this->produto_tb SET nome_produto=:nome_produto, preco_custo=:preco_custo, preco_venda=:preco_venda, quantidade=:quantidade,  descricao=:descricao WHERE id_produto = :id_produto";
        $atualiza = $this->conexao->prepare($sql);
        $atualiza->bindParam(":id_produto", $id_produto);
        $atualiza->bindParam(":nome_produto", $nome_produto);
        $atualiza->bindParam(":preco_custo", $preco_custo);
        $atualiza->bindParam(":preco_venda", $preco_venda);
        $atualiza->bindParam(":quantidade", $quantidade);
         $atualiza->bindParam(":descricao", $descricao);

         if($atualiza->execute()){
            return true;
         }
        return false;
        }

         public function atualizaEstoque($id_produto, $quantidade){

        $sql = "UPDATE $this->produto_tb SET quantidade=:quantidade WHERE id_produto = :id_produto";
        $atualiza = $this->conexao->prepare($sql);
        $atualiza->bindParam(":id_produto", $id_produto);
        $atualiza->bindParam(":quantidade", $quantidade);

         if($atualiza->execute()){
            return true;
         }
        return false;
        }
            
        public function deletaProduto($id_produto){
            $sql = "DELETE FROM $this->produto_tb  WHERE id_produto = :id_produto";
            $delete = $this->conexao->prepare($sql);
            $delete->bindParam(":id_produto", $id_produto);
            return $delete->execute();

        }
        
}
?>