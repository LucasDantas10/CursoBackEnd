<div class="container mt-5">
    <div class="row">
        <div class="col-md-4 col-lg-3 mb-3">
            <div class="card text-white bg-primary mb-3 shadow-sm">
                <div class="card-header">Total de Insumos</div>
                <div class="card-body">
                    <h5 class="card-title"><?= htmlspecialchars($totalInsumos) ?></h5>
                    <p class="card-text">Itens cadastrados</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 col-lg-3 mb-3">
            <div class="card text-white bg-success mb-3 shadow-sm">
                <div class="card-header">Total em Estoque</div>
                <div class="card-body">
                    <h5 class="card-title"><?= htmlspecialchars($totalEstoque) ?></h5>
                    <p class="card-text">Quantidade total</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 col-lg-3 mb-3">
            <div class="card text-white bg-info mb-3 shadow-sm">
                <div class="card-header">Ultimas Movimentações</div>
                <div class="card-body">
                    <h5 class="card-title">Ultimos 5 registros</h5>
                    <p class="card-text"><?= count($ultimasMovimentacoes) ?> registro(s)</p>
                </div>
            </div>
        </div>
    </div>
</div>