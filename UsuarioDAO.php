<?php

require_once "Conexao.php";

class UsuarioDAO{
    // Cria um atributo private da conexao
    private $conexao;

    // No método construtor fazemos a conexao com o banco
    public function __construct(){
        $banco = new conexao();
        $this->conexao = $banco->conectar();
    }

    // Método para listar um item pelo id 
    public function buscarPorEmail($email){
        $sql = "SELECT * FROM usuarios WHERE email = :email";

        $comandoId = $this->conexao->prepare($sql);

        $comandoId->execute([
            "email" => $email
        ]);

        return $comandoId->fetch();
    }

}


?>