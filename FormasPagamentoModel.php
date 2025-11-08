<?php
require_once __DIR__ . "/../config/conexao.php";

class FormasPagamentoModel {
    public function listar() {
        $conn = Conexao::getConexao();
        $sql = "SELECT * FROM formaspagamento";
        $resultado = $conn->query($sql);
        $formaspagamento = $resultado->fetch_all(MYSQLI_ASSOC);

        return $formaspagamento;
    }

    public function inserir($descricao) {
        $conn = Conexao::getConexao();
        $sql = "INSERT INTO formaspagamento (descricao) VALUES(?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $descricao);

        return $stmt->execute();
    }

    public function buscarPorId($id) {
        $conn = Conexao::getConexao();
        $sql = "SELECT * FROM formaspagamento WHERE idFormasPagamento = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();

        $formaspagamento = $stmt->get_result()->fetch_assoc();

        return $formaspagamento;
    }

    public function atualizar($id, $descricao) {
        $conn = Conexao::getConexao();
        $sql = "UPDATE formaspagamento SET descricao = ? WHERE idFormasPagamento = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("si", $descricao, $id);
        
        return $stmt->execute();
    }

    public function excluir($id) {
        $conn = Conexao::getConexao();
        $sql = "DELETE FROM formaspagamento WHERE idFormasPagamento = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id);
        
        return $stmt->execute();
    }
}


