<?php
require_once __DIR__ . "/../model/UsuariosModel.php";
require_once __DIR__ . "/../model/EnderecosModel.php";

class UsuariosController
{
    public function index()
    {
        $model = new UsuariosModel();
        $usuarios = $model->listar();
        $titulo_pagina = "Usuários";
        include __DIR__ . "/../view/usuarios/index.php";
    }

    public function criar()
    {
        $titulo_pagina = "Adicionar Novo Usuário";
        include __DIR__ . "/../view/usuarios/form.php";
    }

    public function salvar()
    {
        if (
            isset($_POST['cpf']) && !empty($_POST['cpf']) &&
            isset($_POST['nome']) && !empty($_POST['nome']) &&
            isset($_POST['email']) && !empty($_POST['email']) &&
            isset($_POST['ddd']) && !empty($_POST['ddd']) &&
            isset($_POST['numeroTel']) && !empty($_POST['numeroTel']) &&
            isset($_POST['senha']) && !empty($_POST['senha'])
        ) {
            $cpf = $_POST['cpf'];
            $nome = $_POST['nome'];
            $email = $_POST['email'];
            $ddd = $_POST['ddd'];
            $numeroTel = $_POST['numeroTel'];
            $senha = $_POST['senha'];
            $model = new UsuariosModel();
            $idUsuario = $model->inserir($cpf, $nome, $email, $ddd, $numeroTel, $senha);
            
            // Salva o endereço se fornecido
            if ($idUsuario && 
                isset($_POST['cep']) && !empty($_POST['cep']) &&
                isset($_POST['logradouro']) && !empty($_POST['logradouro']) &&
                isset($_POST['numero']) && !empty($_POST['numero']) &&
                isset($_POST['bairro']) && !empty($_POST['bairro']) &&
                isset($_POST['cidade']) && !empty($_POST['cidade']) &&
                isset($_POST['estado']) && !empty($_POST['estado'])) {
                
                $enderecoModel = new EnderecosModel();
                $cep = $_POST['cep'];
                $logradouro = $_POST['logradouro'];
                $numero = $_POST['numero'];
                $complemento = $_POST['complemento'] ?? '';
                $bairro = $_POST['bairro'];
                $cidade = $_POST['cidade'];
                $estado = $_POST['estado'];
                
                $enderecoModel->inserir($idUsuario, $cep, $logradouro, $numero, $complemento, $bairro, $cidade, $estado);
            }
        }
        header("Location: index.php?page=usuarios");
    }

    public function editar($id)
    {
        $model = new UsuariosModel();
        $usuario = $model->buscarPorId($id);
        
        // Busca o endereço do usuário
        $enderecoModel = new EnderecosModel();
        $endereco = $enderecoModel->buscarPorUsuarioId($id);
        
        if ($endereco) {
            $usuario = array_merge($usuario, $endereco);
        }
        
        include __DIR__ . "/../view/usuarios/form.php";
    }

    public function atualizar()
    {
        if (
            isset($_POST['id']) && !empty($_POST['id']) &&
            isset($_POST['cpf']) && !empty($_POST['cpf']) &&
            isset($_POST['nome']) && !empty($_POST['nome']) &&
            isset($_POST['email']) && !empty($_POST['email']) &&
            isset($_POST['ddd']) && !empty($_POST['ddd']) &&
            isset($_POST['numeroTel']) && !empty($_POST['numeroTel']) &&
            isset($_POST['senha']) && !empty($_POST['senha'])
        ) {
            $id = $_POST['id'];
            $cpf = $_POST['cpf'];
            $nome = $_POST['nome'];
            $email = $_POST['email'];
            $ddd = $_POST['ddd'];
            $numeroTel = $_POST['numeroTel'];
            $senha = $_POST['senha'];
            $model = new UsuariosModel();
            $model->atualizar($id, $cpf, $nome, $email, $ddd, $numeroTel, $senha);
            
            // Atualiza o endereço se fornecido
            if (isset($_POST['cep']) && !empty($_POST['cep']) &&
                isset($_POST['logradouro']) && !empty($_POST['logradouro']) &&
                isset($_POST['numero']) && !empty($_POST['numero']) &&
                isset($_POST['bairro']) && !empty($_POST['bairro']) &&
                isset($_POST['cidade']) && !empty($_POST['cidade']) &&
                isset($_POST['estado']) && !empty($_POST['estado'])) {
                
                $enderecoModel = new EnderecosModel();
                $cep = $_POST['cep'];
                $logradouro = $_POST['logradouro'];
                $numero = $_POST['numero'];
                $complemento = $_POST['complemento'] ?? '';
                $bairro = $_POST['bairro'];
                $cidade = $_POST['cidade'];
                $estado = $_POST['estado'];
                
                $enderecoModel->atualizar($id, $cep, $logradouro, $numero, $complemento, $bairro, $cidade, $estado);
            }
        }
        header("Location: index.php?page=usuarios");
    }

    public function excluir($id)
    {
        // Exclui o endereço primeiro (se existir)
        $enderecoModel = new EnderecosModel();
        $enderecoModel->excluir($id);
        
        // Depois exclui o usuário
        $model = new UsuariosModel();
        $model->excluir($id);

        header("Location: index.php?page=usuarios");
    }
}

