<?php
require_once __DIR__ . "/../model/CategoriasEstabelecimentosModel.php";

class CategoriasEstabelecimentosController {
    public function index() {
        $model = new CategoriasEstabelecimentosModel();
        $categorias = $model->listar();
        $titulo_pagina = "Categorias de Estabelecimentos";
        include __DIR__ . "/../view/categorias_estabelecimentos/index.php";
    }

    public function criar() {
        $titulo_pagina = "Adicionar Categoria de Estabelecimento";
        include __DIR__ . "/../view/categorias_estabelecimentos/form.php";
    }
    
    public function salvar() {
        if(isset($_POST['titulo']) && !empty($_POST['titulo'])){
            $titulo = $_POST['titulo'];
            $model = new CategoriasEstabelecimentosModel();
            $model->inserir($titulo);
        }
        header("Location: index.php?page=categorias_estabelecimentos");
    }

    public function editar($id) {
        $model = new CategoriasEstabelecimentosModel();
        $categoria = $model->buscarPorId($id);
        include __DIR__ . "/../view/categorias_estabelecimentos/form.php";
    }

    public function atualizar() {
        if (isset($_POST['id']) && !empty($_POST['id']) && isset($_POST['titulo']) && !empty($_POST['titulo'])) {
            $id = $_POST['id'];
            $titulo = $_POST['titulo'];
            $model = new CategoriasEstabelecimentosModel();
            $model->atualizar($id, $titulo);
        }
        header("Location: index.php?page=categorias_estabelecimentos");
    }
    
    public function excluir($id) {
        $model = new CategoriasEstabelecimentosModel();
        $model->excluir($id);

        header("Location: index.php?page=categorias_estabelecimentos");
    }
}

