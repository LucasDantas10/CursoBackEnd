<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2><?= htmlspecialchars($titulo ?? 'Novo Produto') ?></h2>
        <a href="/produtos" class="btn btn-link">Voltar</a>
    </div>
    <form method="POST" action="/produtos/salvar">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">
        <div class="row mb-3">
            <div class="col-md-6">
                <label for="nome" class="form-label">Nome</label>
                <input type="text" name="nome" id="nome" class="form-control" required value="<?= isset($produto['nome']) ? htmlspecialchars($produto['nome']) : '' ?>">
            </div>
            <div class="col-md-6">
                <label for="categoria" class="form-label">Categoria</label>
                <input type="text" name="categoria" id="categoria" class="form-control" required value="<?= isset($produto['categoria']) ? htmlspecialchars($produto['categoria']) : '' ?>">
            </div>
        </div>
        <div class="row mb-3">
            <div class="col-md-4">
                <label for="preco" class="form-label">Preço</label>
                <input type="number" step="0.01" name="preco" id="preco" class="form-control" required value="<?= isset($produto['preco']) ? number_format($produto['preco'], 2, ',', '.') : '0,00' ?>">
            </div>
            <div class="col-md-4">
                <label for="estoque" class="form-label">Estoque</label>
                <input type="number" name="estoque" id="estoque" class="form-control" required value="<?= isset($produto['estoque']) ? (int)$produto['estoque'] : 0 ?>">
            </div>
            <div class="col-md-4">
                <label>&nbsp;</label>
            </div>
        </div>
        <button type="submit" class="btn btn-success">Salvar</button>
    </form>
</div>