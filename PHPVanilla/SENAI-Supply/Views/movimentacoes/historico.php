<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2><?= htmlspecialchars($titulo ?? 'Histórico de Movimentações') ?></h2>
    </div>
    <div class="table-responsive">
        <table class="table table-striped table-hover">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Produto</th>
                    <th>Tipo</th>
                    <th>Quantidade</th>
                    <th>Motivo</th>
                    <th>Usuário</th>
                    <th>Data</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($movimentacoes as $mov): ?>
                <tr>
                    <td><?= htmlspecialchars($mov['id']) ?></td>
                    <td><?= htmlspecialchars($mov['produto_nome']) ?></td>
                    <td>
                        <span class="badge bg-<?= $mov['tipo'] === 'ENTRADA' ? 'success' : 'danger' ?>">
                            <?= htmlspecialchars($mov['tipo']) ?>
                        </span>
                    </td>
                    <td><?= htmlspecialchars($mov['quantidade']) ?></td>
                    <td><?= htmlspecialchars($mov['motivo']) ?></td>
                    <td><?= htmlspecialchars($mov['usuario_nome']) ?></td>
                    <td><?= htmlspecialchars($mov['criado_em']) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>