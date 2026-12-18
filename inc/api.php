<?php
// Funções comuns para os endpoints PHP consumidos pelas páginas HTML.
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
header('X-Content-Type-Options: nosniff');

function responder(array $dados, int $status = 200): void {
    http_response_code($status);
    echo json_encode($dados, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
    exit;
}

function apenasPost(): void {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        responder(['ok' => false, 'erro' => 'Método não permitido.'], 405);
    }
    if (!is_string($_POST['csrf'] ?? null) || !hash_equals(csrf(), $_POST['csrf'])) {
        responder(['ok' => false, 'erro' => 'Sessão inválida. Atualiza a página e tenta novamente.'], 403);
    }
}

function campo(string $nome): string {
    return is_string($_POST[$nome] ?? null) ? $_POST[$nome] : '';
}
