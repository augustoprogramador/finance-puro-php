<?php

class Conexao
{
    private $host = 'localhost';
    private $dbname = 'finance_puro';
    private $username = 'root';
    private $password = '';

    public function conectar()
    {
        try {
            $conexao = new PDO(
                "mysql:host={$this->host};dbname={$this->dbname}",
                $this->username,
                $this->password
            );
            $conexao->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            return $conexao;
        } catch (PDOException $e) {
            echo 'Erro de conexão: ' . $e->getMessage();
            exit;
        }
    }
}
