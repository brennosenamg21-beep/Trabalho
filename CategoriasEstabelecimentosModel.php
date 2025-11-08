<?php
require_once __DIR__ . "/../config/conexao.php";

class CategoriasEstabelecimentosModel {
    public function listar() {
        $conn = Conexao::getConexao();
        $sql = "SELECT * FROM CategoriasEstabelecimentos";
        $resultado = $conn->query($sql);
        $categorias = $resultado->fetch_all(MYSQLI_ASSOC);

        return $categorias;
    }

    public function inserir($titulo) {
        $conn = Conexao::getConexao();
        $sql = "INSERT INTO CategoriasEstabelecimentos (titulo) VALUES(?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $titulo);

        return $stmt->execute();
    }

    public function buscarPorId($id) {
        $conn = Conexao::getConexao();
        $sql = "SELECT * FROM CategoriasEstabelecimentos WHERE idCategoriasEstabelecimentos = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();

        $categoria = $stmt->get_result()->fetch_assoc();

        return $categoria;
    }

    public function atualizar($id, $titulo) {
        $conn = Conexao::getConexao();
        $sql = "UPDATE CategoriasEstabelecimentos SET titulo = ? WHERE idCategoriasEstabelecimentos = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("si", $titulo, $id);
        
        return $stmt->execute();
    }

    public function excluir($id) {
        $conn = Conexao::getConexao();
        $sql = "DELETE FROM CategoriasEstabelecimentos WHERE idCategoriasEstabelecimentos = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id);
        
        return $stmt->execute();
    }
}


