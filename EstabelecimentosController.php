<?php
require_once __DIR__ . "/../model/EstabelecimentosModel.php";

class EstabelecimentosController {
    public function index() {
        $model = new EstabelecimentosModel();
        $estabelecimentos = $model->listar();
        $titulo_pagina = "Estabelecimentos";
        include __DIR__ . "/../view/estabelecimentos/index.php";
    }
}

