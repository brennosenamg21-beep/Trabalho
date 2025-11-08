<?php
require_once __DIR__ . "/../config/conexao.php";

class EntregadoresModel
{
    public function listar()
    {
        $conn = Conexao::getConexao();
        $sql = "SELECT * FROM entregadores";
        $resultado = $conn->query($sql);
        $entregadores = $resultado->fetch_all(MYSQLI_ASSOC);

        return $entregadores;
    }

    public function inserir($cpf, $nome, $email, $ddd, $numeroTel, $cnh, $dataCadastro)
    {
        $conn = Conexao::getConexao();
        $sql = "INSERT INTO entregadores (cpf, nome, email, ddd, numeroTel, cnh, dataCadastro) VALUES(?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssiiss", $cpf, $nome, $email, $ddd, $numeroTel, $cnh, $dataCadastro);

        return $stmt->execute();
    }

    public function buscarPorId($id)
    {
        $conn = Conexao::getConexao();
        $sql = "SELECT * FROM entregadores WHERE idEntregadores = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();

        $entregador = $stmt->get_result()->fetch_assoc();

        return $entregador;
    }

    public function atualizar($id, $cpf, $nome, $email, $ddd, $numeroTel, $cnh, $dataCadastro)
    {
        $conn = Conexao::getConexao();
        $sql = "UPDATE entregadores SET cpf = ?, nome = ?, email = ?, ddd = ?, numeroTel = ?, cnh = ?, dataCadastro = ? WHERE idEntregadores = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssiissi", $cpf, $nome, $email, $ddd, $numeroTel, $cnh, $dataCadastro, $id);

        return $stmt->execute();
    }

    public function excluir($id)
    {
        $conn = Conexao::getConexao();
        $sql = "DELETE FROM entregadores WHERE idEntregadores = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id);

        return $stmt->execute();
    }
}
