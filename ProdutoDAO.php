<?php

require_once "Conexao.php";

class ProdutoDAO{
    // Cria um atributo private da conexao
    private $conexao;

    // No método construtor fazemos a conexao com o banco
    public function __construct(){
        $banco = new conexao();
        $this->conexao = $banco->conectar();
    }

    // Método de listar todos os dados do banco
    public function listar(){
        // Select no banco de dados
        $sql = "SELECT * FROM produtos";

        //Chamando um método da classe PDO
        $comando = $this->conexao->query($sql);

        // Retorna a listagem completa em formato de array
        return $comando->fetchAll();
    }

    // Método de Cadastro no BD
    public function cadastrar($nome, $preco, $quantidade){
        // Cria o comando insert no banco
        $sqlInsert = "INSERT INTO produtos (nome, preco, quantidade)
        VALUES (:nome, :preco, :quantidade)";

        //Prepara a execução do comando SQL
        $comandoInsert = $this->conexao->prepare($sqlInsert);

        // Execute o comanfo passando os valores
        $comandoInsert->execute([
            "nome" => $nome,
            "preco" => $preco,
            "quantidade" => $quantidade
        ]);
    }

    // Método para listar um item pelo id 
    public function buscarPorId($id){
        $sql = "SELECT * FROM produtos WHERE id = :id";

        $comandoId = $this->conexao->prepare($sql);

        $comandoId->execute([
            "id" => $id
        ]);

        return $comandoId->fetch();
    }

    // Método de atualizar produto
    public function atualizarProduto($id, $nome, $preco, $quantidade){
        $sql = "UPDATE produtos SET nome = :nome, preco = :preco,
        quantidade = :quantidade WHERE id = :id";

        $comando = $this->conexao->prepare($sql);

        $comando->execute([
            "nome" => $nome,
            "preco" => $preco,
            "quantidade" => $quantidade,
            "id" => $id
        ]);
    }

    // Método de excluir produto
    public function excluirPorId($id){
        $sql = "DELETE FROM produtos WHERE id = :id";

        $comando = $this->conexao->prepare($sql);

        $comando->execute([
            "id" => $id
        ]);
    }
}

?>