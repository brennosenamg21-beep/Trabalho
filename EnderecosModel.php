<?php
require_once __DIR__ . "/../config/conexao.php";

class EnderecosModel
{
    public function buscarPorUsuarioId($idUsuario)
    {
        $conn = Conexao::getConexao();
        $sql = "SELECT * FROM enderecos WHERE idUsuarios = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $idUsuario);
        $stmt->execute();
        
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    public function inserir($idUsuario, $cep, $logradouro, $numero, $complemento, $bairro, $cidade, $estado)
    {
        $conn = Conexao::getConexao();
        $sql = "INSERT INTO enderecos (idUsuarios, cep, logradouro, numero, complemento, bairro, cidade, estado) VALUES(?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("isssssss", $idUsuario, $cep, $logradouro, $numero, $complemento, $bairro, $cidade, $estado);

        return $stmt->execute();
    }

    public function atualizar($idUsuario, $cep, $logradouro, $numero, $complemento, $bairro, $cidade, $estado)
    {
        $conn = Conexao::getConexao();
        // Primeiro verifica se já existe um endereço para este usuário
        $endereco = $this->buscarPorUsuarioId($idUsuario);
        
        if ($endereco) {
            // Atualiza o endereço existente
            $sql = "UPDATE enderecos SET cep = ?, logradouro = ?, numero = ?, complemento = ?, bairro = ?, cidade = ?, estado = ? WHERE idUsuarios = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("sssssssi", $cep, $logradouro, $numero, $complemento, $bairro, $cidade, $estado, $idUsuario);
        } else {
            // Insere um novo endereço se não existir
            return $this->inserir($idUsuario, $cep, $logradouro, $numero, $complemento, $bairro, $cidade, $estado);
        }

        return $stmt->execute();
    }

    public function excluir($idUsuario)
    {
        $conn = Conexao::getConexao();
        $sql = "DELETE FROM enderecos WHERE idUsuarios = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $idUsuario);

        return $stmt->execute();
    }
}

