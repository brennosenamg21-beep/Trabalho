<?php 
    if(!isset($titulo_pagina) || empty($titulo_pagina)){
        $titulo_pagina = "IF Food";
    }
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title><?= $titulo_pagina; ?></title>
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/estilo.css">
</head>
<body>
    <nav class="mb-4">
        <a href="index.php">Início</a>
        <a href="index.php?page=categorias_estabelecimentos">Categorias de Estabelecimentos</a>
        <a href="index.php?page=categorias_itens_cardapio">Categorias de Itens do Cardápio</a>
        <a href="index.php?page=estabelecimentos">Estabelecimentos</a>
        <a href="index.php?page=usuarios">Usuários</a>
        <a href="index.php?page=formas_pagamento">Formas de Pagamento</a>
        <a href="index.php?page=entregadores">Entregadores</a>
    </nav>


    