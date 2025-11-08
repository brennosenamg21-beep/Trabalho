<?php
require_once __DIR__ . "/../model/EntregadoresModel.php";

class EntregadoresController
{
    public function index()
    {
        $model = new EntregadoresModel();
        $entregadores = $model->listar();
        $titulo_pagina = "Entregadores";
        include __DIR__ . "/../view/entregadores/index.php";
    }

    public function criar()
    {
        $titulo_pagina = "Adicionar Novo Entregador";
        include __DIR__ . "/../view/entregadores/form.php";
    }

    public function salvar()
    {
        if (
            isset($_POST['cpf']) && !empty($_POST['cpf']) &&
            isset($_POST['nome']) && !empty($_POST['nome']) &&
            isset($_POST['email']) && !empty($_POST['email']) &&
            isset($_POST['ddd']) && !empty($_POST['ddd']) &&
            isset($_POST['numeroTel']) && !empty($_POST['numeroTel']) &&
            isset($_POST['cnh']) && !empty($_POST['cnh']) &&
            isset($_POST['dataCadastro']) && !empty($_POST['dataCadastro'])
        ) {
            $cpf = $_POST['cpf'];
            $nome = $_POST['nome'];
            $email = $_POST['email'];
            $ddd = $_POST['ddd'];
            $numeroTel = $_POST['numeroTel'];
            $cnh = $_POST['cnh'];
            $dataCadastro = $_POST['dataCadastro'];
            $model = new EntregadoresModel();
            $model->inserir($cpf, $nome, $email, $ddd, $numeroTel, $cnh, $dataCadastro);
        }
        //Redireciona de volta para a listagem
        header("Location: index.php?page=entregadores");
    }

    public function editar($id)
    {
        $model = new EntregadoresModel();
        $entregador = $model->buscarPorId($id);
        include __DIR__ . "/../view/entregadores/form.php";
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
            isset($_POST['cnh']) && !empty($_POST['cnh']) &&
            isset($_POST['dataCadastro']) && !empty($_POST['dataCadastro'])
        ) {
            $id = $_POST['id'];
            $cpf = $_POST['cpf'];
            $nome = $_POST['nome'];
            $email = $_POST['email'];
            $ddd = $_POST['ddd'];
            $numeroTel = $_POST['numeroTel'];
            $cnh = $_POST['cnh'];
            $dataCadastro = $_POST['dataCadastro'];
            $model = new EntregadoresModel();
            $model->atualizar($id, $cpf, $nome, $email, $ddd, $numeroTel, $cnh, $dataCadastro);
        }
        header("Location: index.php?page=entregadores");
    }

    public function excluir($id)
    {
        $model = new EntregadoresModel();
        $model->excluir($id);

        header("Location: index.php?page=entregadores");
    }
}
