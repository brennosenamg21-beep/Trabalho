<?php
require_once __DIR__ . "/../config/conexao.php";

class UsuariosModel
{
    public function listar()
    {
        return $this->listarComEnderecos();
    }

    public function inserir($cpf, $nome, $email, $ddd, $numeroTel, $senha)
    {
        $conn = Conexao::getConexao();
        $sql = "INSERT INTO Usuarios (cpf, nome, email, ddd, numeroTel, senha) VALUES(?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssis", $cpf, $nome, $email, $ddd, $numeroTel, $senha);
        
        if ($stmt->execute()) {
            return $conn->insert_id;
        }
        return false;
    }

    public function buscarPorId($id)
    {
        $conn = Conexao::getConexao();
        $sql = "SELECT * FROM Usuarios WHERE idUsuarios = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();

        $usuario = $stmt->get_result()->fetch_assoc();

        return $usuario;
    }

    public function listarComEnderecos()
    {
        $conn = Conexao::getConexao();
        $sql = "SELECT u.*, e.cep, e.logradouro, e.numero, e.complemento, e.bairro, e.cidade, e.estado 
                FROM Usuarios as u 
                LEFT JOIN enderecos e 
                ON u.idUsuarios = e.usuario";
        $resultado = $conn->query($sql);
        $usuarios = $resultado->fetch_all(MYSQLI_ASSOC);

        return $usuarios;
    }



    public function atualizar($id, $cpf, $nome, $email, $ddd, $numeroTel, $senha)
    {
        $conn = Conexao::getConexao();
        $sql = "UPDATE Usuarios SET cpf = ?, nome = ?, email = ?, ddd = ?, numeroTel = ?, senha = ? WHERE idUsuarios = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssisi", $cpf, $nome, $email, $ddd, $numeroTel, $senha, $id);

        return $stmt->execute();
    }

    public function excluir($id)
    {
        $conn = Conexao::getConexao();
        $sql = "DELETE FROM Usuarios WHERE idUsuarios = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id);

        return $stmt->execute();
    }
}


