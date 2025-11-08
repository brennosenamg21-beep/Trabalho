<?php
class HomeController {
    public function index() {
        $mensagem = "Bem-vindo ao IFFood!";
        include __DIR__ . "/../view/home/index.php";
    }
}

