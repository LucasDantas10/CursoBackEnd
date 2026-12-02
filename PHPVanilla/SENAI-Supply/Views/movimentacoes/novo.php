<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2><?= htmlspecialchars($titulo ?? 'Movimentar Estoque') ?></h2>
        <a href="/movimentacoes" class="btn btn-link">Voltar</a>
    </div>
    <?php if(!empty($erro)): ?>
        <div class="alert alert-danger mb-3"><?= htmlspecialchars($erro) ?></div>
    <?php endif; ?>
    <form method="POST" action="/movimentacoes/salvar">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">
        <input type="hidden" name="produto_id" value="<?= htmlspecialchars($produto['id']) ?>">
        <input type="hidden" name="tipo" value="ENTRADA">
        <div class="mb-3">
            <label for="quantidade" class="form-label">Quantidade</label>
            <input type="number" name="quantidade" id="quantidade" class="form-control" min="1" required>
        </div>
        <div class="mb-3">
            <label for="motivo" class="form-label">Motivo</label>
            <textarea name="motivo" id="motivo" class="form-control" rows="3" required></textarea>
        </div>
        <button type="submit" class="btn btn-success">Registrar Movimentação</button>
    </form>
</div>