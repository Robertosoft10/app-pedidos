<?php
class Database{
    private $servidor = "localhost";
    private $usuario = "postgres";
    private $senha = "123";
    private $banco = "db_pedidos";
    private $port = '5433'; // Porta padrão
    private $conexao;

    public function getConnetion(){
        $this->conexao = null;
        try{
/*
            $this->conexao = new PDO("pgsql:host=". $this->servidor .  ";dbname=" .  $this->port , $this->banco, $this->usuario, $this->senha);
            $this->conexao->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

*/
            $dsn = "pgsql:host={$this->servidor};port={$this->port};dbname={$this->banco}";

                $this->conexao = new PDO($dsn, $this->usuario, $this->senha, [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES   => false,
                ]);







        } catch (PDOException $x){
            echo "Erro na conexão";
        }
        return $this->conexao;
    }
}
?>