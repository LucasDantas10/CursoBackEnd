<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\ConexaoBanco;
use DomainException;

final class Movimentacao {
    private static function pdo(): PDO {
        $cfg = dirname(__DIR__, 2) . "/config/database.ini";
        return ConexaoBanco::obterConexao($cfg);
    }

    public static function registrar(int $produtoId, int $usuarioId, string $tipo, int $quantidade, string $motivo): void {
        if ($tipo !== 'ENTRADA' && $tipo !== 'SAIDA') {
            throw new DomainException("Tipo de movimentação inválido: {$tipo}");
        }

        $sql = "SELECT estoque FROM produtos WHERE id = :produto_id FOR UPDATE";
        $stmt = self::pdo()->prepare($sql);
        $stmt->execute([':produto_id' => $produtoId]);
        $produto = $stmt->fetch();

        if (!$produto) {
            throw new DomainException("Produto não encontrado");
        }

        $estoqueAtual = $produto['estoque'];

        if ($tipo === 'SAIDA' && $quantidade > $estoqueAtual) {
            throw new DomainException("Estoque insuficiente. Estoque atual: {$estoqueAtual}, solicitado: {$quantidade}");
        }

        $novaQuantidade = ($tipo === 'ENTRADA') ? $estoqueAtual + $quantidade : $estoqueAtual - $quantidade;

        $sqlUpdate = "UPDATE produtos SET estoque = :estoque WHERE id = :produto_id";
        $stmtUpdate = self::pdo()->prepare($sqlUpdate);
        $stmtUpdate->execute([':estoque' => $novaQuantidade, ':produto_id' => $produtoId]);

        $sqlInsert = "INSERT INTO movimentacoes (produto_id, usuario_id, tipo, quantidade, motivo) VALUES (:produto_id, :usuario_id, :tipo, :quantidade, :motivo)";
        $stmtInsert = self::pdo()->prepare($sqlInsert);
        $stmtInsert->execute([
            ':produto_id' => $produtoId,
            ':usuario_id' => $usuarioId,
            ':tipo' => $tipo,
            ':quantidade' => $quantidade,
            ':motivo' => $motivo
        ]);
    }

    public static function listarHistorico(int $limite = 50): array {
        $sql = "SELECT m.id, m.tipo, m.quantidade, m.motivo, m.criado_em, u.nome as usuario_nome, p.nome as produto_nome 
                FROM movimentacoes m 
                JOIN usuarios u ON m.usuario_id = u.id 
                JOIN produtos p ON m.produto_id = p.id 
                ORDER BY m.criado_em DESC 
                LIMIT :limite";
        $stmt = self::pdo()->prepare($sql);
        $stmt->execute([':limite' => $limite]);
        return $stmt->fetchAll();
    }
}
?>