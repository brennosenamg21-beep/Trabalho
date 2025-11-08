<?php
require_once __DIR__ . "/../config/conexao.php";

class EstabelecimentosModel {
    public function listar() {
        $conn = Conexao::getConexao();
        $sql = "SELECT * FROM Estabelecimentos AS e JOIN CategoriasEstabelecimentos AS ce ON e.categoria = ce.idCategoriasEstabelecimentos";
        $resultado = $conn->query($sql);
        $estabelecimentos = $resultado->fetch_all(MYSQLI_ASSOC);

        return $estabelecimentos;
    }
}


