<?php
class Conexao {
    public static function getConexao() {
        $servidor = "localhost";
        $usuario  = "root";
        $senha    = "root";
        $banco    = "iffood";

        $conn = new mysqli($servidor, $usuario, $senha, $banco);

        if ($conn->connect_error) {
            die("Falha na conexão: " . $conn->connect_error);
        }
        return $conn;
    }
}

