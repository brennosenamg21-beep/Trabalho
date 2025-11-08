<?php include __DIR__ . "/../layout/cabecalho.php"; ?>

    <h1 class="mb-4">
        <?= isset($categoria) ? "Editar" : "Nova" ?> Categoria de Estabelecimento
    </h1>

    <form action="index.php?page=<?= isset($categoria) ? "categorias_estabelecimentos_atualizar" : "categorias_estabelecimentos_salvar" ?>" method="post" class="w-50">
        <?php if (isset($categoria)): ?>
            <input type="hidden" name="id" value="<?= $categoria['idCategoriasEstabelecimentos'] ?>">
        <?php endif; ?>

        <div class="mb-3">
            <label for="titulo" class="form-label">Título da Categoria</label>
            <input type="text" name="titulo" id="titulo" value="<?= $categoria['titulo'] ?? '' ?>" class="form-control" required>
        </div>
        
        <button type="submit" class="btn btn-success">Salvar</button>
        <a href="index.php?page=categorias_estabelecimentos" class="btn btn-secondary">Cancelar</a>
    </form>

<?php include __DIR__ . "/../layout/rodape.php"; ?>


