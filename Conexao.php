<?php

class Conexao{
    // IP do banco de dados
    private string $servidor = 'localhost';
    // Nome da database
    private string $banco = "aula_pdo";
    // Usuário para fazer login no banco
    private string $usuario = "root";
    // Senha para fazer login no banco 
    private string $senha = "";

    // Método de conexão
    public function conectar(){
        // Configuração padrão de banco MySQL / Maria DB
        $dns = "mysql:host=$this->servidor;dbname=$this->banco;charset=utf8mb4";

        //Criando Objeto da Classe PDO
        $conexao = new PDO($dns, $this->usuario, $this->senha,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]);

        // Retonrnar o Objeto da Conexão
        return $conexao;
    }
}

?>