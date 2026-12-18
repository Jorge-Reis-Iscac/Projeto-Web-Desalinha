<?php
require_once __DIR__ . '/sessao.php';
if (!$utilizador) redirecionar('entrar.php');
if (!eAdmin($utilizador)) {
    http_response_code(403);
    ?>
    <!DOCTYPE html><html lang="pt-PT"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Acesso reservado</title><link rel="stylesheet" href="css/output.css"><link rel="stylesheet" href="css/tema.css"></head>
    <body class="bg-fundo text-texto"><main class="admin-auth"><h1 class="font-titulo text-2xl font-bold">Acesso reservado</h1><p class="mt-2">Apenas os administradores têm acesso a esta área.</p><a class="admin-btn mt-4" href="../index.html">Voltar ao website</a></main></body></html>
    <?php
    exit;
}
if (($_SESSION['admin_verificado'] ?? null) !== (int)$utilizador['id']) {
    redirecionar('verificar.php');
}
