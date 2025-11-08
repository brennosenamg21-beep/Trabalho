<?php
require_once __DIR__ . "/../config/conexao.php";

class CategoriasItensCardapioModel
{
    public function listar()
    {
        $conn = Conexao::getConexao();
        $sql = "SELECT * FROM CategoriasItensCardapio";
        $resultado = $conn->query($sql);
        $categorias = $resultado->fetch_all(MYSQLI_ASSOC);

        return $categorias;
    }

    public function inserir($descricao)
    {
        $conn = Conexao::getConexao();
        $sql = "INSERT INTO CategoriasItensCardapio (descricao) VALUES(?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $descricao);

        return $stmt->execute();
    }

    public function buscarPorId($id)
    {
        $conn = Conexao::getConexao();
        $sql = "SELECT * FROM CategoriasItensCardapio WHERE idCategoriasItensCardapio = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();

        $categoria = $stmt->get_result()->fetch_assoc();

        return $categoria;
    }

    public function atualizar($id, $descricao)
    {
        $conn = Conexao::getConexao();
        $sql = "UPDATE CategoriasItensCardapio SET descricao = ? WHERE idCategoriasItensCardapio = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("si", $descricao, $id);

        return $stmt->execute();
    }

    public function excluir($id)
    {
        $conn = Conexao::getConexao();
        $sql = "DELETE FROM CategoriasItensCardapio WHERE idCategoriasItensCardapio = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id);

        return $stmt->execute();
    }
}
