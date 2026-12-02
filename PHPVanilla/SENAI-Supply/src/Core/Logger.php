<?php
declare(strict_types=1);

namespace App\Core;

final class Logger {
    public static function info(string $mensagem, array $contexto = []): void {
        error_log("[INFO] {$mensagem} " . json_encode($contexto));
    }

    public static function aviso(string $mensagem, array $contexto = []): void {
        error_log("[AVISO] {$mensagem} " . json_encode($contexto));
    }
}
?>