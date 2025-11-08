<?php
require_once __DIR__ . "/../model/CategoriasItensCardapioModel.php";

class CategoriasItensCardapioController
{
    public function index()
    {
        $model = new CategoriasItensCardapioModel();
        $categorias = $model->listar();
        $titulo_pagina = "Categorias de Itens do Cardápio";
        include __DIR__ . "/../view/categorias_itens_cardapio/index.php";
    }

    public function criar()
    {
        $titulo_pagina = "Adicionar Categoria de Item do Cardápio";
        include __DIR__ . "/../view/categorias_itens_cardapio/form.php";
    }

    public function salvar()
    {
        if (isset($_POST['descricao']) && !empty($_POST['descricao'])) {
            $descricao = $_POST['descricao'];
            $model = new CategoriasItensCardapioModel();
            $model->inserir($descricao);
        }
        //Redireciona de volta para a listagem
        header("Location: index.php?page=categorias_itens_cardapio");
    }

    public function editar($id)
    {
        $model = new CategoriasItensCardapioModel();
        $categoria = $model->buscarPorId($id);
        include __DIR__ . "/../view/categorias_itens_cardapio/form.php";
    }

    public function atualizar()
    {
        if (isset($_POST['id']) && !empty($_POST['id']) && isset($_POST['descricao']) && !empty($_POST['descricao'])) {
            $id = $_POST['id'];
            $descricao = $_POST['descricao'];
            $model = new CategoriasItensCardapioModel();
            $model->atualizar($id, $descricao);
        }
        header("Location: index.php?page=categorias_itens_cardapio");
    }

    public function excluir($id)
    {
        $model = new CategoriasItensCardapioModel();
        $model->excluir($id);

        header("Location: index.php?page=categorias_itens_cardapio");
    }
}
