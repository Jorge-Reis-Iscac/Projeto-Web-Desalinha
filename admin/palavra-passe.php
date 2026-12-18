<?php
require __DIR__ . '/inc/so-admin.php';
$titulo = 'Alterar palavra-passe';
$erro = '';
$ok = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verificarCsrf();
    $atual = (string)($_POST['atual'] ?? '');
    $nova = (string)($_POST['nova'] ?? '');
    $stmt = $bd->prepare('SELECT palavra_passe FROM utilizadores WHERE id = ?');
    $stmt->execute([$utilizador['id']]);
    if (!password_verify($atual, $stmt->fetchColumn())) {
        $erro = 'A palavra-passe atual está incorreta.';
    } elseif (strlen($nova) < 12 || strlen($nova) > 72) {
        $erro = 'Escolhe uma palavra-passe entre 12 e 72 bytes.';
    } elseif ($nova !== (string)($_POST['confirmar'] ?? '')) {
        $erro = 'As palavras-passe não coincidem.';
    } else {
        $stmt = $bd->prepare('UPDATE utilizadores SET palavra_passe = ? WHERE id = ?');
        $stmt->execute([password_hash($nova, PASSWORD_DEFAULT), $utilizador['id']]);
        session_regenerate_id(true);
        $ok = true;
    }
}
require __DIR__ . '/inc/cabecalho.php';
?>
<?php if ($erro): ?><p class="admin-error" role="alert"><?= e($erro) ?></p><?php endif; ?>
<?php if ($ok): ?><p class="admin-success" role="status">Palavra-passe alterada.</p><?php endif; ?>
<form class="admin-card admin-form" method="post"><input type="hidden" name="csrf" value="<?= e(csrf()) ?>">
<label for="atual">Palavra-passe atual</label><input id="atual" name="atual" type="password" autocomplete="current-password" required>
<label for="nova">Nova palavra-passe</label><input id="nova" name="nova" type="password" minlength="12" maxlength="72" autocomplete="new-password" required>
<label for="confirmar">Confirmar nova palavra-passe</label><input id="confirmar" name="confirmar" type="password" minlength="12" maxlength="72" autocomplete="new-password" required>
<button class="mt-4" type="submit">Guardar</button>
</form>
<?php require __DIR__ . '/inc/rodape.php'; ?>
