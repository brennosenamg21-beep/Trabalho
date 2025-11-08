<?php include __DIR__ . "/../layout/cabecalho.php"; ?>

    <h1 class="mb-4">Categorias de Estabelecimentos</h1>
    <a href="index.php?page=categorias_estabelecimentos_criar" class="btn btn-primary mb-3">Nova Categoria</a>
    <?php if (!empty($categorias)) : ?>
        <table class="table">
            <tr>
                <th>ID</th>
                <th>Título</th>
                <th>Ações</th>
            </tr>
            <?php foreach ($categorias as $cat) : ?>
                <tr>
                    <td><?= $cat['idCategoriasEstabelecimentos'] ?></td>
                    <td><?= $cat['titulo'] ?></td>
                    <td>
                        <a href="index.php?page=categorias_estabelecimentos_editar&id=<?= $cat['idCategoriasEstabelecimentos'] ?>" 
                       class="btn btn-sm btn-warning">Editar</a>

                       <a href="index.php?page=categorias_estabelecimentos_excluir&id=<?= $cat['idCategoriasEstabelecimentos'] ?>" 
                       class="btn btn-sm btn-danger"
                       onclick="return confirm('Tem certeza que deseja excluir esta categoria?');">Excluir</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php else : ?>
        <p>Nenhuma categoria encontrada.</p>
    <?php endif; ?>

<?php include __DIR__ . "/../layout/rodape.php"; ?>


