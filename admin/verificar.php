<?php
require __DIR__ . '/inc/sessao.php';
if (!$utilizador) redirecionar('entrar.php');
if (!eAdmin($utilizador)) redirecionar('index.php');
if (($_SESSION['admin_verificado'] ?? null) === (int)$utilizador['id']) redirecionar('index.php');
$pendente = $_SESSION['pendente'] ?? null;
$erro = '';
if (!$pendente || $pendente['id'] !== (int)$utilizador['id'] || time() > $pendente['expira']) {
    unset($_SESSION['pendente']);
    $pendente = null;
    $erro = 'O código expirou. Termina a sessão e volta a entrar.';
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $pendente) {
    verificarCsrf();
    $codigo = trim((string)($_POST['codigo'] ?? ''));
    if (!preg_match('/^\d{6}$/D', $codigo)) {
        $erro = 'O código tem 6 dígitos.';
    } elseif (!hash_equals($pendente['codigo'], $codigo)) {
        $_SESSION['pendente']['tentativas']--;
        $pendente = $_SESSION['pendente'];
        if ($pendente['tentativas'] <= 0) {
            unset($_SESSION['pendente']);
            $pendente = null;
            $erro = 'Esgotaste as tentativas. Termina a sessão e volta a entrar.';
        } else {
            $erro = 'Código incorreto.';
        }
    } else {
        unset($_SESSION['pendente']);
        session_regenerate_id(true);
        $_SESSION['admin_verificado'] = (int)$utilizador['id'];
        redirecionar('index.php');
    }
}
?>
<!DOCTYPE html><html lang="pt-PT"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Verificação · Desalinha Admin</title><link rel="stylesheet" href="css/output.css"><link rel="stylesheet" href="css/tema.css"></head>
<body class="bg-fundo text-texto font-texto min-h-screen">
<header class="bg-escuro text-white px-5 py-5"><span class="font-titulo text-2xl font-bold">Desalinha</span> <span class="text-sm">Administração</span></header>
<main class="admin-auth">
<h1 class="font-titulo text-2xl font-bold">Código de acesso</h1>
<p class="mt-2 text-sm">Olá, <?= e($utilizador['nome']) ?>. Confirma o acesso à administração.</p>
<?php if ($erro): ?><p role="alert" class="admin-error"><?= e($erro) ?></p><?php endif; ?>
<?php if ($pendente): ?>
<div class="admin-success"><strong>SMS simulado (exercício)</strong><p>O teu código é <strong class="font-mono"><?= e($pendente['codigo']) ?></strong>. Válido por 5 minutos.</p></div>
<form method="post" class="admin-form">
<input type="hidden" name="csrf" value="<?= e(csrf()) ?>">
<label for="codigo">Código de 6 dígitos</label><input id="codigo" name="codigo" inputmode="numeric" pattern="[0-9]{6}" maxlength="6" autocomplete="one-time-code" required>
<p class="text-sm mt-2">Tentativas restantes: <?= (int)$pendente['tentativas'] ?></p>
<button type="submit" class="mt-4">Verificar</button>
</form>
<p class="text-xs mt-4">A notificação é simulada, como no projeto web-turma; não envia um SMS real.</p>
<?php endif; ?>
<form action="sair.php" method="post" class="mt-4"><input type="hidden" name="csrf" value="<?= e(csrf()) ?>"><button class="admin-action" type="submit">Terminar sessão</button></form>
</main></body></html>
