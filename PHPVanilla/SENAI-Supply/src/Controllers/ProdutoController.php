<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Produto;
use App\Core\AuthGuard;

final class ProdutoController extends Controller {

    public function listar(): void {
        $produtos = Produto::listarTodos();
        $this->renderizar('produtos/listar', [
            'titulo' => 'Lista de Produtos/Insumos',
            'produtos' => $produtos
        ]);
    }

    public function formulario(): void {
        AuthGuard::proteger(['admin', 'gestor', 'almoxarife']);
        $this->renderizar('produtos/formulario', [
            'titulo' => 'Novo Produto/Insumo',
            'csrfToken' => $this->obterCsrfToken()
        ]);
    }

    public function salvar(): void {
        if (!$this->validarCsrfToken($_POST['csrf_token'] ?? null)) {
            $this->redirecionar('/produtos');
        }
        $nome = trim($_POST['nome'] ?? '');
        $cat = trim($_POST['categoria'] ?? '');
        $preco = (float)$_POST['preco'] ?? 0;
        $est = (int)$_POST['estoque'] ?? 0;

        if (empty($nome) || empty($cat)) {
            $this->renderizar('produtos/formulario', [
                'titulo' => 'Novo Produto/Insumo',
                'erro' => 'Nome e categoria são obrigatórios.',
                'csrfToken' => $this->obterCsrfToken()
            ]);
            return;
        }

        Produto::salvar($nome, $cat, $preco, $est);
        $this->redirecionar('/produtos');
    }
}
?>