<?php

require_once "Conexao.php";

class PedidoDAO{
    // Cria um atributo private da conexao
    private $conexao;

    // No método construtor fazemos a conexao com o banco
    public function __construct(){
        $banco = new conexao();
        $this->conexao = $banco->conectar();
    }

    // Método de Cadastro no BD
    public function cadastrar($idProduto, $quantidade){
        // Cria o comando insert no banco
        $sqlInsert = "INSERT INTO pedidos (produto_id, quantidade)
        VALUES (:idProduto, :quantidade)";

        //Prepara a execução do comando SQL
        $comandoInsert = $this->conexao->prepare($sqlInsert);

        // Execute o comanfo passando os valores
        $comandoInsert->execute([
            "idProduto" => $idProduto,
            "quantidade" => $quantidade
        ]);
    }

  
}

?>