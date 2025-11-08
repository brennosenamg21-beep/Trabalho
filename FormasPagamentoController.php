<?php
require_once __DIR__ . "/../model/FormasPagamentoModel.php";

class FormasPagamentoController {
    public function index() {
        $model = new FormasPagamentoModel();
        $formaspagamento = $model->listar();
        $titulo_pagina = "Formas de Pagamento";
        include __DIR__ . "/../view/formas_pagamento/index.php";
    }

    public function criar() {
        $titulo_pagina = "Adicionar Forma de Pagamento";
        include __DIR__ . "/../view/formas_pagamento/form.php";
    }
    
    public function salvar() {
        if(isset($_POST['descricao']) && !empty($_POST['descricao'])){
            $descricao = $_POST['descricao'];
            $model = new FormasPagamentoModel();
            $model->inserir($descricao);
        }
        //Redireciona de volta para a listagem
        header("Location: index.php?page=formas_pagamento");
    }

    public function editar($id) {
        $model = new FormasPagamentoModel();
        $formaspagamento = $model->buscarPorId($id);
        include __DIR__ . "/../view/formas_pagamento/form.php";
    }

    public function atualizar() {
        if (isset($_POST['id']) && !empty($_POST['id']) && isset($_POST['descricao']) && !empty($_POST['descricao'])) {
            $id = $_POST['id'];
            $descricao = $_POST['descricao'];
            $model = new FormasPagamentoModel();
            $model->atualizar($id, $descricao);
        }
        header("Location: index.php?page=formas_pagamento");
    }
    
    public function excluir($id) {
        $model = new FormasPagamentoModel();
        $model->excluir($id);

        header("Location: index.php?page=formas_pagamento");
    }
}

