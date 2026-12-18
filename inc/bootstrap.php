<?php
require_once __DIR__ . '/sessao.php';
require_once __DIR__ . '/../bd/ligacao.php';

// A identidade e o perfil são confirmados na BD a cada pedido.
$utilizador = null;
if (!empty($_SESSION['utilizador_id'])) {
    $stmt = $bd->prepare('SELECT id, nome, email, perfil FROM utilizadores WHERE id = ?');
    $stmt->execute([(int)$_SESSION['utilizador_id']]);
    $utilizador = $stmt->fetch() ?: null;
    if (!$utilizador) {
        unset($_SESSION['utilizador_id'], $_SESSION['admin_verificado']);
    }
}

function eAdmin(?array $u): bool {
    // Registos novos nunca têm acesso de administrador.
    return $u !== null && $u['perfil'] === 'admin' && in_array((int)$u['id'], [1, 2], true);
}
