<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2><?= htmlspecialchars($titulo ?? 'Produtos') ?></h2>
        <a href="/produtos/novo" class="btn btn-primary">Novo Produto</a>
    </div>
    <div class="table-responsive">
        <table class="table table-striped table-hover">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nome</th>
                    <th>Categoria</th>
                    <th>Preço</th>
                    <th>Estoque</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($produtos as $produto): ?>
                <tr>
                    <td><?= htmlspecialchars($produto['id']) ?></td>
                    <td><?= htmlspecialchars($produto['nome']) ?></td>
                    <td><?= htmlspecialchars($produto['categoria']) ?></td>
                    <td>R$ <?= number_format($produto['preco'], 2, ',', '.') ?></td>
                    <td><?= htmlspecialchars($produto['estoque']) ?></td>
                    <td>
                        <a href="/produtos/novo?editar=<?= $produto['id'] ?>" class="btn btn-sm btn-outline-secondary">Editar</a>
                        <form method="POST" action="/produtos/excluir" style="display:inline;" onsubmit="return confirm('Tem certeza?')">
                            <button type="submit" class="btn btn-sm btn-outline-danger">Excluir</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>